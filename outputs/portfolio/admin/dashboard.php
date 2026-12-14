<?php
declare(strict_types=1);
require __DIR__.'/layout.php';
require_once dirname(__DIR__).'/includes/gallery.php';
startPage('Dashboard','dashboard');
$images = galleryPreviews();
$covers = [
    'personal_info'=>'assets/about-portrait.png',
    'services'=>$images['services'][0] ?? 'assets/service-design.svg',
    'experience'=>'assets/experience-talk.png',
    'skills'=>'assets/skill-code.svg',
    'projects'=>$images['projects'][0] ?? null,
    'certifications'=>$images['credentials'][0] ?? null,
    'certificates'=>$images['certificates'][0] ?? null,
    'resume'=>$images['resume'][0] ?? null,
];
$unread = (int)query('SELECT COUNT(*) FROM messages WHERE seen=0')->fetchColumn();
$userCount = (int)query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn();
?>
<div class="intro-row">
    <p>Changes you save appear on the public portfolio.</p>
    <div class="buttons">
        <a class="btn" href="users.php">Users · <?= $userCount ?></a>
        <a class="btn" href="messages.php">Inbox · <?= $unread ?> unread</a>
    </div>
</div>
<div class="cards">
    <?php foreach ($catalog as $key=>$section):
        $count = query("SELECT COUNT(*) FROM `$key`")->fetchColumn();
        $extraCount = $key === 'projects' ? (int)query('SELECT COUNT(*) FROM itec311_entries')->fetchColumn() : 0; ?>
        <a class="card" href="<?= adminLink($key) ?>">
            <span class="pic pic-<?= e($key) ?>" aria-hidden="true">
                <?php if ($covers[$key]): ?>
                    <img src="<?= e(assetHref($covers[$key])) ?>" alt="">
                <?php else: ?>
                    <?= mark() ?>
                <?php endif ?>
            </span>
            <span class="description">
                <strong><?= $key==='personal_info'?'Personal info':e($section['label']) ?></strong>
                <span><?= e($section['hint']) ?></span>
                <b><?= isset($section['single'])?'Edit':'Manage '.($extraCount ? "$count + $extraCount ITEC 311" : $count) ?> →</b>
            </span>
        </a>
    <?php endforeach ?>
</div>
<?php endPage() ?>

