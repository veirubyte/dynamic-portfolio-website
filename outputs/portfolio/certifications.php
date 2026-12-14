<?php
declare(strict_types=1);
require __DIR__.'/includes/public.php';
$certifications = rows('certifications');
$certificates = rows('certificates');
publicHeader('certifications');
?>
<?php foreach ($certifications as $record): ?>
    <article class="credential">
        <?php if ($record['preview']): ?>
            <a href="<?= e($record['document']) ?>" target="_blank" rel="noopener noreferrer">
                <img src="<?= e($record['preview']) ?>" alt="<?= e($record['name']) ?> credential">
            </a>
        <?php endif ?>
        <div>
            <small><?= e($record['issuer']) ?></small>
            <h2><?= e($record['name']) ?></h2>
            <p>Issued <?= date('j M Y', strtotime($record['issued'])) ?>
                <?php if ($record['expires']): ?> · Expires <?= date('j M Y', strtotime($record['expires'])) ?><?php endif ?>
            </p>
            <a class="pill primary" target="_blank" rel="noopener noreferrer" href="<?= e($record['document']) ?>">View credential ↗</a>
        </div>
    </article>
<?php endforeach ?>
<section id="certificates" class="cert-archive" aria-labelledby="gallery-heading">
    <header class="cert-archive-head">
        <h2 id="gallery-heading">Certificates &amp; recognition</h2>
        <p class="results" role="status"><?= count($certificates) ?> certificates</p>
    </header>
    <div class="archive-tools">
        <div class="certificate-filters" role="group" aria-label="Certificate category" hidden>
            <button type="button" data-category="" aria-pressed="true">All</button>
            <?php foreach (array_unique(array_column($certificates,'category')) as $category): ?>
                <button type="button" data-category="<?= e($category) ?>" aria-pressed="false"><?= e($category) ?></button>
            <?php endforeach ?>
        </div>
        <input type="search" placeholder="Search by title, issuer or year" aria-label="Search certificates" aria-controls="records">
    </div>
    <div class="records" id="records">
        <?php foreach ($certificates as $record): ?>
            <a class="record" data-category="<?= e($record['category']) ?>" target="_blank" rel="noopener noreferrer" href="<?= e($record['document']) ?>">
                <?php if ($record['preview']): ?>
                    <img src="<?= e($record['preview']) ?>" alt="" loading="lazy">
                <?php endif ?>
                <small><?= e($record['category']) ?> · <?= (int)$record['year'] ?></small>
                <h3><?= e($record['name']) ?> <span aria-hidden="true">↗</span></h3>
                <p><?= e($record['issuer']) ?></p>
            </a>
        <?php endforeach ?>
    </div>
    <?php if (!$certificates): ?><p>No certificates published yet.</p><?php endif ?>
</section>
<?php publicFooter('certifications'); ?>
