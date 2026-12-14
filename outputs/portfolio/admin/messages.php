<?php
declare(strict_types=1);
require __DIR__.'/layout.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verifyPost();
    $id = (int)input('id');
    if (input('action')==='delete') {
        query('DELETE FROM messages WHERE id=?',[$id]);
        notice('Message deleted.');
    } elseif (input('action')==='read') {
        query('UPDATE messages SET seen=1 WHERE id=?',[$id]);
        notice('Marked as read.');
    }
    redirect('messages.php');
}
startPage('Inbox','messages');
$messages = query('SELECT * FROM messages ORDER BY id DESC')->fetchAll();
if (!$messages) echo '<p>New messages from your contact form will appear here.</p>';
foreach ($messages as $message): ?>
    <article class="message">
        <small><?= $message['seen']?'Read':'New' ?> · <?= e($message['created_at']) ?></small>
        <h2><?= e($message['name']) ?></h2>
        <a href="mailto:<?= e($message['email']) ?>"><?= e($message['email']) ?> ↗</a>
        <p><?= nl2br(e($message['body'])) ?></p>
        <div class="buttons">
            <?php if (!$message['seen']): ?>
                <form method="post"><?= token() ?><input type="hidden" name="id" value="<?= $message['id'] ?>"><button class="btn" name="action" value="read">Mark as read</button></form>
            <?php endif ?>
            <form method="post"
                data-confirm="This will permanently remove this message from your Inbox."
                data-confirm-title="Delete message?"
                data-confirm-item="From <?= e($message['name']) ?>"
                data-confirm-action="Delete message"><?= token() ?><input type="hidden" name="id" value="<?= $message['id'] ?>"><button class="btn danger" name="action" value="delete">Delete</button></form>
        </div>
    </article>
<?php endforeach;
endPage();

