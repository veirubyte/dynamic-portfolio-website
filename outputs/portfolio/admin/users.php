<?php
declare(strict_types=1);
require __DIR__.'/layout.php';

$post = $_SERVER['REQUEST_METHOD'] === 'POST';
if ($post) verifyPost();
$action = $post ? input('action') : input('action', $_GET);
$id = (int)input('id', $post ? $_POST : $_GET);
$member = null;
if ($post || $action !== '') {
    if (!in_array($action, ['edit','delete'], true)) {
        notice('Choose an account action.', true);
        redirect('users.php');
    }
    if ($post) $db->beginTransaction();
    $member = query(
        "SELECT id, username, COALESCE(display_name, username) AS display_name, email,
                google_sub IS NOT NULL AS linked
         FROM users WHERE id=? AND role='user'".($post ? ' FOR UPDATE' : ''), [$id]
    )->fetch();
    if (!$member) {
        if ($post) $db->rollBack();
        notice('That user is no longer available.', true);
        redirect('users.php');
    }
}

if ($post) {
    try {
        if ($action === 'delete') {
            // A new signup may reuse an email. Remove pending registrations for this address too.
            query('DELETE FROM auth_codes WHERE user_id=? OR target_email=?', [$id, $member['email']]);
            query("DELETE FROM users WHERE id=? AND role='user'", [$id]);
            $message = 'Deleted @'.$member['username'].' and their saved projects.';
        } else {
            $display = input('display_name');
            $username = input('username');
            $email = $member['linked'] ? $member['email'] : mb_strtolower(input('email'));
            if ($email === '') $email = null;
            $emailChanged = $email !== $member['email'];
            $member['display_name'] = $display;
            $member['username'] = $username;
            if ($display === '' || mb_strlen($display) > 80 || preg_match('/[[:cntrl:]]/u', $display)) {
                throw new DomainException('Enter a display name of up to 80 characters.');
            }
            if (!preg_match('/^[a-zA-Z0-9_.-]{3,40}$/D', $username)) {
                throw new DomainException('Use 3–40 letters, numbers, dots, underscores or hyphens for the username.');
            }
            if ($emailChanged && (!$email || mb_strlen($email) > 255 || !filter_var($email, FILTER_VALIDATE_EMAIL))) {
                throw new DomainException('Enter a valid email address.');
            }
            if ($emailChanged) {
                query('DELETE FROM auth_codes WHERE user_id=? OR target_email IN (?,?)', [$id, $member['email'], $email]);
                query("UPDATE users SET email=?, email_verified_at=NULL, auth_version=auth_version+1
                       WHERE id=? AND role='user' AND google_sub IS NULL", [$email, $id]);
            }
            query("UPDATE users SET display_name=?, username=? WHERE id=? AND role='user'", [$display, $username, $id]);
            $message = 'Saved changes to @'.$username.'.';
        }
        $db->commit();
        notice($message);
        redirect('users.php');
    } catch (DomainException | PDOException $error) {
        $db->rollBack();
        if ($error instanceof PDOException && ($error->errorInfo[1] ?? null) !== 1062) throw $error;
        notice($error instanceof DomainException ? $error->getMessage() : 'That username or email already belongs to another account.', true);
        if (isset($email) && !$member['linked']) $member['email'] = $email;
    }
}

if ($member) {
    $delete = $action === 'delete';
    startPage($delete ? 'Delete user' : 'Edit user', 'users');
    ?>
    <form class="editor user-editor" action="users.php" method="post">
        <?= token() ?>
        <input type="hidden" name="id" value="<?= $id ?>">
        <input type="hidden" name="action" value="<?= e($action) ?>">
        <?php if ($delete): ?>
            <div class="full">
                <h2><?= e($member['display_name']) ?></h2>
                <small>@<?= e($member['username']) ?><?= $member['email'] ? ' · '.e($member['email']) : '' ?></small>
                <p>This permanently deletes the portfolio account and its bookmarks. The original projects remain available.</p>
                <?php if ($member['linked']): ?>
                    <p>Their Google account stays intact. They can sign up again with Google.</p>
                <?php endif ?>
            </div>
        <?php else: ?>
            <label>Display name
                <input name="display_name" value="<?= e($member['display_name']) ?>" required maxlength="80">
            </label>
            <label>Username
                <input name="username" value="<?= e($member['username']) ?>" required minlength="3" maxlength="40" pattern="[a-zA-Z0-9_.\-]{3,40}">
            </label>
            <label class="full">Email address
                <input type="email" name="email" value="<?= e($member['email'] ?? '') ?>" maxlength="255"
                       <?= $member['linked'] ? 'readonly' : ($member['email'] ? 'required' : '') ?>>
                <small><?= $member['linked'] ? 'This address is linked to Google.' : 'Changing the email signs this user out and clears pending verification codes.' ?></small>
            </label>
        <?php endif ?>
        <div class="buttons full">
            <a class="btn" href="users.php">Cancel</a>
            <button class="btn <?= $delete ? 'danger danger-solid' : 'primary' ?>" type="submit"><?= $delete ? 'Delete permanently' : 'Save changes' ?></button>
        </div>
    </form>
    <?php
    endPage();
    exit;
}

$users = query("SELECT id, username, COALESCE(display_name,username) AS display_name, email,
                       google_sub IS NOT NULL AS linked, password IS NOT NULL AS has_password, created_at
                FROM users WHERE role='user' ORDER BY created_at DESC, id DESC")->fetchAll();
startPage('Users','users');
?>
<div class="intro-row">
    <p><?= count($users) ?> <?= count($users) === 1 ? 'user' : 'users' ?> · Newest first</p>
    <input type="search" data-search placeholder="Search by name, username or email" aria-label="Search users">
</div>
<table class="user-directory" aria-label="Portfolio users">
    <thead><tr><th>User</th><th>Sign-in method</th><th>Joined</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($users as $user): ?>
        <tr>
            <td><div class="user-line">
                <span class="user-initial" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($user['display_name'],0,1))) ?></span>
                <div>
                    <strong><?= e($user['display_name']) ?></strong> <small>@<?= e($user['username']) ?></small>
                    <div><?= e($user['email'] ?: 'No email address') ?></div>
                </div>
            </div></td>
            <td><?= $user['linked'] ? ($user['has_password'] ? 'Google &amp; password' : 'Google') : 'Password' ?></td>
            <td><span class="joined-label">Joined </span><?= date('M j, Y', strtotime($user['created_at'])) ?></td>
            <td><div class="buttons">
                <a class="btn" href="users.php?action=edit&amp;id=<?= (int)$user['id'] ?>" aria-label="Edit @<?= e($user['username']) ?>">Edit</a>
                <a class="btn danger" href="users.php?action=delete&amp;id=<?= (int)$user['id'] ?>" aria-label="Delete @<?= e($user['username']) ?>">Delete</a>
            </div></td>
        </tr>
    <?php endforeach ?>
    </tbody>
</table>
<p id="no-results" <?= $users ? 'hidden' : '' ?>><?= $users ? 'No users match your search.' : 'No users have signed up yet.' ?></p>
<?php endPage() ?>
