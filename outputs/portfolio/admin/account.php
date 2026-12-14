<?php
declare(strict_types=1);
require dirname(__DIR__).'/includes/app.php';
if (!$account) redirect('login.php');

$display = $account['display_name'];
$username = $account['username'];
$email = (string)($account['email'] ?? '');
$hasPassword = (bool)$account['has_password'];
$googleLinked = !empty($account['google_sub']);

if ($_SERVER['REQUEST_METHOD']==='POST') {
    verifyPost();
    $action = input('action');
    $changeProfile = $action === 'profile';
    if ($changeProfile) {
        $display = input('display_name');
        $username = input('username');
        $email = mb_strtolower(input('email'));
    }
    $current = is_string($_POST['current'] ?? null) ? $_POST['current'] : '';
    $next = is_string($_POST['new_password'] ?? null) ? $_POST['new_password'] : '';
    $id = $account['id'];
    $version = (int)$account['auth_version'];
    $stored = query('SELECT password FROM users WHERE id=? AND auth_version=?', [$id, $version])->fetchColumn();
    try {
        if ($stored && (strlen($current)>72 || str_contains($current, chr(0)) || !password_verify($current, $stored))) {
            throw new DomainException('Enter your correct current password.');
        }
        if ($changeProfile) {
            if ($display==='' || mb_strlen($display)>80 || preg_match('/[[:cntrl:]]/u', $display)) {
                throw new DomainException('Enter a display name of up to 80 characters.');
            }
            if (!preg_match('/^[a-zA-Z0-9_.-]{3,40}$/D', $username)) {
                throw new DomainException('Use 3–40 letters, numbers, dots, underscores or hyphens for your username.');
            }
            if ($email !== '' && (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 255)) {
                throw new DomainException('Enter a valid email address or leave it blank.');
            }
            $emailVal = $email !== '' ? $email : null;
            $verifiedSql = ($emailVal === ($account['email'] ?? null)) ? 'email_verified_at' : ($emailVal ? 'NOW()' : 'NULL');
            query(
                "UPDATE users SET display_name=?, username=?, email=?, email_verified_at=$verifiedSql WHERE id=? AND auth_version=?",
                [$display, $username, $emailVal, $id, $version]
            );
            notice('Profile saved.');
        } elseif ($action === 'password') {
            if (strlen($next)<8 || strlen($next)>72 || str_contains($next, chr(0))) {
                throw new DomainException('Choose a new password between 8 and 72 bytes.');
            }
            if ($next!==($_POST['confirm'] ?? '')) throw new DomainException('The new passwords do not match.');
            if ($stored && password_verify($next, $stored)) throw new DomainException('Choose a different new password.');
            $updated = query(
                'UPDATE users SET password=?, auth_version=auth_version+1 WHERE id=? AND auth_version=?',
                [password_hash($next, PASSWORD_DEFAULT), $id, $version]
            );
            if (!$updated->rowCount()) throw new DomainException('Please sign in again.');
            session_regenerate_id(true);
            $_SESSION = ['uid'=>$id, 'auth_version'=>$version+1];
            notice($stored ? 'Password changed. Your other sessions have been signed out.' : 'Password set. You can now sign in with either Google or your password.');
        } else {
            throw new DomainException('Select a profile or password change.');
        }
        redirect('account.php');
    } catch (DomainException $error) {
        notice($error->getMessage(), true);
    } catch (PDOException $error) {
        if (($error->errorInfo[1] ?? null)!==1062) throw $error;
        notice('That username or email is already in use.', true);
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>My account · Portfolio</title>
    <style><?php readfile(dirname(__DIR__).'/assets/transitions.css') ?></style>
    <?= favicon() ?>
    <link rel="stylesheet" href="../assets/fonts.css">
    <link rel="stylesheet" href="admin_style.css">
    <link rel="stylesheet" href="account.css">
</head>
<body class="account-page">
    <header>
        <a class="brand" href="../index.php#top"><?= mark() ?> Portfolio</a>
        <?php if ($account['role']==='admin'): ?><a class="btn" href="dashboard.php">Dashboard</a><?php endif ?>
        <?= logoutForm() ?>
    </header>
    <main>
        <div class="account-heading">
            <div>
                <h1>My account</h1>
                <a href="../projects.php#saved">Saved projects ↗</a>
            </div>
            <div class="account-badge">
                <span aria-hidden="true"><?= e(mb_strtoupper(mb_substr($account['display_name'], 0, 1))) ?></span>
                <div>
                    <strong><?= e($account['display_name']) ?></strong>
                    <small>@<?= e($account['username']) ?><?= $email !== '' ? ' · '.e($email) : '' ?><?= $googleLinked ? ' · Google linked' : '' ?></small>
                </div>
            </div>
        </div>
        <?php flash() ?>
        <div class="settings">
            <form method="post" id="profile">
                <?= token() ?>
                <input type="hidden" name="action" value="profile">
                <h2>Profile</h2>
                <p>Your username and email are used for sign-in and password recovery.</p>
                <label>Display name<input name="display_name" required maxlength="80" autocomplete="nickname" value="<?= e($display) ?>"></label>
                <label>Username<input name="username" required minlength="3" maxlength="40" autocomplete="username" value="<?= e($username) ?>"></label>
                <label>Recovery email<input type="email" name="email" maxlength="255" autocomplete="email" placeholder="you@example.com" value="<?= e($email) ?>"></label>
                <?php if ($hasPassword): ?>
                    <label>Current password<input type="password" name="current" required maxlength="72" autocomplete="current-password"></label>
                <?php endif ?>
                <button class="btn primary">Save profile</button>
            </form>
            <form method="post" id="password">
                <?= token() ?>
                <input type="hidden" name="action" value="password">
                <input type="hidden" name="username" autocomplete="username" value="<?= e($account['username']) ?>">
                <h2><?= $hasPassword ? 'Password' : 'Set a password' ?></h2>
                <p><?= $hasPassword ? 'Changing your password signs you out on other devices.' : 'Signed in with Google. Add a local password if you also want username sign-in.' ?></p>
                <?php if ($hasPassword): ?>
                    <label>Current password<input type="password" name="current" maxlength="72" required autocomplete="current-password"></label>
                <?php endif ?>
                <label>New password<input type="password" name="new_password" minlength="8" maxlength="72" placeholder="At least 8 characters" required autocomplete="new-password"></label>
                <label>Confirm new password<input type="password" name="confirm" minlength="8" maxlength="72" required autocomplete="new-password"></label>
                <button class="btn primary"><?= $hasPassword ? 'Change password' : 'Set password' ?></button>
            </form>
        </div>
    </main>
</body>
</html>
