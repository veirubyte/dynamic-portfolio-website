<?php
if (!isset($profile)) exit;
require_once __DIR__.'/qr.php';
$skills = rows('skills');
require_once __DIR__.'/gallery.php';
$tileImages = galleryPreviews();
$nameParts = explode(' ', $profile['name']);
$surname = array_pop($nameParts);
$star = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 0c.6 7.2 3.5 10.8 12 12-8.5 1.2-11.4 4.8-12 12-.6-7.2-3.5-10.8-12-12C8.5 10.8 11.4 7.2 12 0Z"/></svg>';
?>
<main id="home" tabindex="-1">
    <div class="wrap">
        <?php flash() ?>
        <section class="identity-stage" aria-label="Profile identification">
            <div class="lanyard-rig">
                <svg class="lanyard-strap" viewBox="0 0 360 160" preserveAspectRatio="none" aria-hidden="true">
                    <defs>
                        <linearGradient id="strap-fade" gradientUnits="userSpaceOnUse" x1="0" y1="-4" x2="0" y2="40"><stop offset="0" stop-color="#1b2b44" stop-opacity="0"/><stop offset="1" stop-color="#1b2b44"/></linearGradient>
                        <linearGradient id="stitch-fade" gradientUnits="userSpaceOnUse" x1="0" y1="-4" x2="0" y2="40"><stop offset="0" stop-color="#e7cda4" stop-opacity="0"/><stop offset="1" stop-color="#e7cda4" stop-opacity=".72"/></linearGradient>
                    </defs>
                    <path class="strap-band" d="M180 -4 Q180 73 180 150"/>
                    <path class="strap-stitch" d="M180 -4 Q180 73 180 150"/>
                </svg>
                <div class="id-card" tabindex="0" role="group" aria-roledescription="draggable card" aria-label="Interactive ID card for <?= e($profile['name']) ?>. Drag to swing it, or press Enter or click to flip it over.">
                    <span class="badge-clip" aria-hidden="true"><i></i></span>
                    <div class="id-card-inner">
                        <div class="id-face id-front">
                            <span class="id-slot" aria-hidden="true"></span>
                            <div class="id-top">
                                <span class="id-brand"><?= mark() ?><span class="id-tag">Identity Pass</span></span>
                                <span class="id-star"><?= $star ?></span>
                            </div>
                            <div class="id-photo-frame">
                                <img src="assets/id-portrait.jpg" width="819" height="1024" alt="Portrait of <?= e($profile['name']) ?>" draggable="false" decoding="async">
                            </div>
                            <div class="id-caption"><span><?= e($profile['name']) ?></span><small>BS in Information Technology</small></div>
                            <span class="id-glare" aria-hidden="true"></span>
                        </div>
                        <div class="id-face id-back" aria-hidden="true">
                            <span class="id-slot" aria-hidden="true"></span>
                            <div class="id-top">
                                <span class="id-brand"><?= mark() ?><span class="id-tag">Verified Credentials</span></span>
                                <span class="id-cue-mini">Flip <i aria-hidden="true">↺</i></span>
                            </div>
                            <dl class="id-details">
                                <div><dt>Program</dt><dd>BS in Information Technology</dd></div>
                                <div><dt>Currently studying</dt><dd>Camarines Sur Polytechnic Colleges</dd></div>
                                <div><dt>Location</dt><dd><?= e($profile['location']) ?></dd></div>
                            </dl>
                            <p class="id-scan">Scan to connect</p>
                            <div class="id-qrs">
                                <?php foreach (['linkedin'=>'LinkedIn','facebook'=>'Facebook'] as $network=>$name): if (!empty($profile[$network])): ?>
                                    <div class="qr-box">
                                        <?= qrSvg($profile[$network], 'Scan to open '.$name.' profile') ?>
                                        <a class="qr-link" href="<?= e($profile[$network]) ?>" target="_blank" rel="noopener noreferrer" tabindex="-1"><?= $name ?> <span aria-hidden="true">↗</span></a>
                                    </div>
                                <?php endif; endforeach ?>
                            </div>
                            <span class="id-glare" aria-hidden="true"></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="identity-copy">
                <span class="eyebrow"><?= $star ?><small>Developer &amp; Designer Pass</small></span>
                <h2><?= e(implode(' ', $nameParts)) ?> <em><?= e($surname) ?></em></h2>
                <p class="identity-role"><?= e($profile['headline']) ?></p>
                <p class="identity-location"><?= e($profile['location']) ?></p>
                <div class="identity-actions">
                    <button type="button" class="pill primary" data-flip-id aria-pressed="false">Flip ID card <span aria-hidden="true">↻</span></button>
                    <a class="pill" href="#explore">Explore sections <span aria-hidden="true">↓</span></a>
                </div>
                <p class="identity-hint">Pull and drag the badge to make it swing, or click it to flip for my program, school and scannable social QR codes.</p>
            </div>
        </section>
        <?php require __DIR__.'/technology.php' ?>
        <nav id="explore" class="tiles" tabindex="-1" aria-label="Explore the portfolio">
            <?php foreach (navModules() as $slug=>[$title,$art,$href]): ?>
                <a class="tile" href="<?= e($href) ?>">
                    <?php if ($slug === 'about' || $slug === 'experience'): ?>
                        <img class="tile-art tile-photo photo-<?= e($slug) ?>" src="assets/<?= $slug === 'about' ? 'about-portrait' : 'experience-talk' ?>.png" loading="lazy" alt="">
                    <?php elseif ($slug === 'services'): ?>
                        <span class="tile-art design-study" aria-hidden="true"></span>
                    <?php elseif ($slug === 'skills'): ?>
                        <span class="tile-art code-study" aria-hidden="true"></span>
                    <?php elseif (isset($tileImages[$slug])): ?>
                        <?php $images = $tileImages[$slug]; ?>
                        <span class="tile-art showcase showcase-<?= e($slug) ?>" aria-hidden="true">
                            <?php if ($images): ?>
                                <span class="sample"<?php if ($slug !== 'resume' && count($images) > 1): ?> data-flips="<?= e(json_encode($images, JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR)) ?>"<?php endif ?>>
                                    <img src="<?= e($images[0]) ?>" alt="" loading="lazy" decoding="async">
                                </span>
                            <?php else: ?>
                                <?= mark() ?>
                            <?php endif ?>
                        </span>
                    <?php else: ?>
                        <span class="still art<?= $art ?>"></span>
                    <?php endif ?>
                    <span class="caption"><?= e($title) ?><span aria-hidden="true">↗</span></span>
                </a>
            <?php endforeach ?>
        </nav>
        <?php siteFooter('home') ?>
    </div>
</main>
