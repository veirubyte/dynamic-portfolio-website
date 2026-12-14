<?php
declare(strict_types=1);
require_once dirname(__DIR__).'/includes/app.php';
requireAdmin();

function startPage(string $title, string $active): void {
    global $catalog, $account;
    $unread = query('SELECT COUNT(*) FROM messages WHERE seen=0')->fetchColumn();
    $nav = ['dashboard'=>['Dashboard','dashboard.php']];
    foreach ($catalog as $key=>$section) {
        $nav[$key] = [$key==='personal_info'?'Personal info':$section['label'],adminLink($key)];
    }
    $nav['users'] = ['Users','users.php'];
    $nav['messages'] = ['Inbox'.($unread?" ($unread)":''),'messages.php'];
    ?>
    <!doctype html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= e($title) ?> · Portfolio admin</title>
        <style><?php readfile(dirname(__DIR__).'/assets/transitions.css') ?></style>
    <?= favicon() ?>
        <link rel="stylesheet" href="../assets/fonts.css">
        <link rel="stylesheet" href="admin_style.css">
        <script src="admin.js" defer></script>
    </head>
    <body class="studio">
    <aside>
        <a class="brand" href="dashboard.php"><?= mark() ?> Portfolio</a>
        <button type="button" class="menu btn" aria-controls="navigation" aria-expanded="false">Menu ☰</button>
        <nav id="navigation">
            <?php foreach ($nav as $key=>[$text,$link]): ?>
                <a href="<?= e($link) ?>" <?= $key===$active?'aria-current="page"':'' ?>><?= e($text) ?></a>
            <?php endforeach ?>
            <a href="account.php">My account</a>
            <?= logoutForm() ?>
        </nav>
    </aside>
    <main>
        <div class="topbar">
            <span>Admin · <?= e($account['display_name']) ?></span>
            <a href="../index.php#top" target="_blank" rel="noopener">View portfolio ↗</a>
        </div>
        <h1><?= e($title) ?></h1>
        <?php flash() ?>
    <?php
}
function endPage(): void {
    echo '</main></body></html>';
}

