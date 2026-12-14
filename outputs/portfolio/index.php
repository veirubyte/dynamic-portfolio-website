<?php
declare(strict_types=1);
require __DIR__.'/includes/public.php';
$site = [
    'owner_name' => $profile['name'],
    'hero_title' => $profile['welcome'],
    'scroll_cue' => 'Scroll to explore',
    'assets' => [
        'bg' => 'assets/bg-mayon-city.jpg',
        'subject' => 'assets/subject.png',
        'fg_left' => 'assets/fg-left.png',
        'fg_right' => 'assets/fg-right.png',
    ],
];

// Keep the editable heading as plain text. Emphasize its final word.
$titleWords = explode(' ', trim($site['hero_title']));
$lastWord = array_pop($titleWords);
publicHeader('home');
?>
    <header id="top" class="track">
        <div class="stage">
            <div class="scene" role="img" aria-label="<?= e($site['owner_name']) ?> looking across the city lights toward Mayon Volcano at night">
                <div class="distance">
                    <img class="city" src="<?= e($site['assets']['bg']) ?>" alt="" fetchpriority="high">
                    <canvas aria-hidden="true"></canvas>
                </div>
                <img class="subject" src="<?= e($site['assets']['subject']) ?>" alt="">
                <img class="roof left" src="<?= e($site['assets']['fg_left']) ?>" alt="">
                <img class="roof right" src="<?= e($site['assets']['fg_right']) ?>" alt="">
                <div class="grade"></div>
                <div class="grain"></div>
            </div>

            <div class="intro">
                <span class="intro-glow" aria-hidden="true"></span>
                <div class="ornament" aria-hidden="true">
                    <svg viewBox="0 0 50 26">
                        <path d="M25 0C26.2 10 27.6 11.6 36 13 27.6 14.4 26.2 16 25 26 23.8 16 22.4 14.4 14 13 22.4 11.6 23.8 10 25 0Z"/>
                        <path d="M4 9 5 12 8 13 5 14 4 17 3 14 0 13 3 12ZM46 9 47 12 50 13 47 14 46 17 45 14 42 13 45 12Z"/>
                    </svg>
                </div>
                <p class="intro-kicker"><?= e($site['owner_name']) ?></p>
                <h1><?= e(implode(' ', $titleWords)) ?> <em><?= e($lastWord) ?></em></h1>
                <div class="intro-rule" aria-hidden="true">
                    <svg viewBox="0 0 14 14">
                        <path d="M7 0C7.7 5.2 8.8 6.3 14 7 8.8 7.7 7.7 8.8 7 14 6.3 8.8 5.2 7.7 0 7 5.2 6.3 6.3 5.2 7 0Z"/>
                    </svg>
                </div>
            </div>
            <a href="#home" class="cue">
                <?= e($site['scroll_cue']) ?>
                <svg viewBox="0 0 18 38" fill="none" stroke="currentColor" stroke-width="1.2">
                    <path d="M9 0v36m-7-8 7 8 7-8"/>
                </svg>
            </a>
            <a href="#home" class="enter" hidden>Explore portfolio <span>↓</span></a>
        </div>
    </header>

    <?php require __DIR__.'/includes/home.php'; ?>
    <script src="assets/scene.js"></script>
</body>
</html>
