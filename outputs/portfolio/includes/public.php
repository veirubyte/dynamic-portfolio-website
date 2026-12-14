<?php
declare(strict_types=1);
require __DIR__.'/app.php';

// The 7 public pages share the same order and artwork across the navbar, home tiles and next-page links.
const PAGES = [
    'about' => ['About', 0],
    'services' => ['Services', 2],
    'experience' => ['Experiences', 3],
    'skills' => ['Skills', 4],
    'projects' => ['Projects', 1],
    'certifications' => ['Certifications', 5],
    'resume' => ['Resume', 6],
];
$profile = rows('personal_info')[0];

function isAdmin(): bool {
    global $account;
    return ($account['role'] ?? '') === 'admin';
}

function navModules(): array {
    $modules = [];
    foreach (PAGES as $slug => [$label, $art]) {
        $modules[$slug] = [$label, $art, $slug.'.php'];
    }
    if (isAdmin()) {
        $modules['dashboard'] = ['Dashboard', 7, 'admin/dashboard.php'];
    }
    return $modules;
}

function publicHeader(string $key): void {
    global $profile, $account;
    $home = $key === 'home';
    $modules = navModules();
    $pageTitle = $home ? $profile['name'].' — Portfolio' : (PAGES[$key][0] ?? ucfirst($key)).' — '.$profile['name'];
    ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#0a1019">
    <title><?= e($pageTitle) ?></title>
    <style><?php readfile(dirname(__DIR__).'/assets/transitions.css') ?></style>
    <?= favicon() ?>
    <?php if ($home): ?><link rel="preload" as="image" href="assets/bg-mayon-city.jpg" fetchpriority="high"><?php endif ?>
    <link rel="stylesheet" href="assets/fonts.css">
    <link rel="stylesheet" href="assets/site.css">
    <?php if ($home): ?><link rel="stylesheet" href="assets/scene.css"><?php endif ?>
    <script defer src="assets/site.js"></script>
    <?php if ($key==='projects'): ?>
    <link rel="stylesheet" href="assets/itec311/course.css">
    <script defer src="assets/itec311/midterms.js"></script>
    <script defer src="assets/itec311/finals.js"></script>
    <script defer src="assets/itec311/course.js"></script>
    <?php endif ?>
    <noscript>
        <style>
            @media (max-width:1120px) {
                .glass .menu-toggle { display:none }
                .glass .main-links { display:flex; overflow-x:auto; justify-content:start }
            }
            .controls,.filters button,.archive-tools input,.pause { display:none }
            .roof { display:none }
            .intro { --reveal:1; opacity:1; transform:translate3d(0,-50%,0) }
            .intro-glow,.intro .ornament,.intro .intro-kicker,.intro h1,.intro .intro-rule { opacity:1; filter:none; transform:none }
        </style>
    </noscript>
</head>
<body class="page-<?= $key ?>"<?= $home ? '' : ' id="top"' ?>>
    <a class="skip" href="<?= $home?'#home':'#content' ?>">Skip to content</a>
    <nav class="glass" aria-label="Main navigation">
        <a class="brand" href="<?= $home?'#top':'index.php#top' ?>" title="<?= $home?'Back to intro':'Open portfolio' ?>" aria-label="Home"><?= mark() ?></a>
        <button type="button" class="menu-toggle" aria-controls="main-links" aria-expanded="false" aria-label="Open navigation">
            <i aria-hidden="true"></i><span>Menu</span>
        </button>
        <div class="main-links" id="main-links">
            <?php foreach ($modules as $slug=>[$label,$art,$href]): ?>
                <a href="<?= e($href) ?>" <?= $key===$slug?'aria-current="page"':'' ?>><?= e($label) ?></a>
            <?php endforeach ?>
        </div>
        <?php if (!$account): ?>
            <a class="signin" href="admin/login.php<?= $key==='projects'?'?from=projects':'' ?>">Sign in <span aria-hidden="true">→</span></a>
        <?php else: ?>
            <details class="account">
                <summary aria-label="Account for <?= e($account['display_name']) ?>"><?= e(mb_strtoupper(mb_substr($account['display_name'],0,1))) ?></summary>
                <div>
                    <strong><?= e($account['display_name']) ?></strong>
                    <a href="admin/account.php">My account</a>
                    <?php if (isAdmin()): ?><a href="admin/dashboard.php">Dashboard ↗</a><?php endif ?>
                    <a href="projects.php#saved">Saved projects</a>
                    <?= logoutForm('admin/') ?>
                </div>
            </details>
        <?php endif ?>
    </nav>
    <?php
    if ($home) return;
    ?>
    <main id="content" class="inside" tabindex="-1">
        <div class="wrap">
        <?php flash() ?>
        <?php if (in_array($key, ['projects','resume','experience','skills','certifications'], true)): ?>
            <h1><?= e(PAGES[$key][0]) ?></h1>
        <?php else: ?>
            <div class="spread">
                <header class="cover">
                    <?php if ($key === 'about'): ?>
                        <img class="cover-portrait" src="assets/about-portrait.png" alt="<?= e($profile['name']) ?>">
                    <?php elseif ($key === 'services'): ?>
                        <span class="design-study cover-design" aria-hidden="true"></span>
                    <?php else: ?>
                        <span class="still art<?= PAGES[$key][1] ?>"></span>
                    <?php endif ?>
                    <h1><?= e(PAGES[$key][0]) ?></h1>
                </header>
                <section class="panel" aria-label="<?= e(PAGES[$key][0]) ?>">
        <?php endif ?>
<?php
}

function siteFooter(string $key = 'home'): void {
    global $profile;
    $home = $key === 'home';
    $contactHref = $key === 'about' ? '#contact' : 'about.php#contact';
    ?>
        <footer class="home-footer">
            <a class="footer-logo" href="<?= $home ? '#top' : 'index.php#top' ?>" title="<?= $home ? 'Back to intro' : 'Open portfolio' ?>" aria-label="<?= $home ? 'Back to intro' : 'Home' ?>"><?= mark() ?></a>
            <nav aria-label="Social profiles">
                <?php if (!empty($profile['github'])): ?>
                <a href="<?= e($profile['github']) ?>" aria-label="GitHub" title="GitHub" target="_blank" rel="noopener noreferrer"><svg aria-hidden="true" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M9 22v-3c0-1 .2-1.6.8-2.2C6.3 16.4 3 15 3 10a5.6 5.6 0 0 1 1.5-4C4 4.8 4 3.4 4.6 2c1.6 0 3 .8 4.1 1.5a14 14 0 0 1 6.6 0C16.4 2.8 17.8 2 19.4 2c.6 1.4.6 2.8.1 4a5.6 5.6 0 0 1 1.5 4c0 5-3.3 6.4-6.8 6.8.6.6.8 1.2.8 2.2v3M9 20c-5 1.5-4-3-7-3"/></svg></a>
                <?php endif ?>
                <?php if (!empty($profile['linkedin'])): ?>
                <a href="<?= e($profile['linkedin']) ?>" aria-label="LinkedIn" title="LinkedIn" target="_blank" rel="noopener noreferrer"><svg aria-hidden="true" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="7.5" cy="8" r=".6"/><path d="M7.5 11v6m4-6v6m0-3.4a2.6 2.6 0 0 1 5.2 0V17"/></svg></a>
                <?php endif ?>
                <?php if (!empty($profile['facebook'])): ?>
                <a href="<?= e($profile['facebook']) ?>" aria-label="Facebook" title="Facebook" target="_blank" rel="noopener noreferrer"><svg aria-hidden="true" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M14 21v-8h3l.5-3H14V8q0-2 2-2h2V3h-3q-5 0-5 5v2H7v3h3v8"/><path d="M10 21h4"/></svg></a>
                <?php endif ?>
            </nav>
            <a class="footer-contact" href="<?= $contactHref ?>">Get in touch ↗</a>
            <div class="footer-base">
                <span>© <?= date('Y') ?> <?= e($profile['name']) ?></span>
                <a href="#top" aria-label="Back to top" title="Back to top"><svg aria-hidden="true" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20V4m-7 7 7-7 7 7"/></svg></a>
            </div>
        </footer>
    <?php
}

function publicFooter(string $key): void {
    if (!in_array($key, ['projects','resume','experience','skills','certifications'], true)): ?>
                </section>
            </div>
    <?php endif ?>
            <?php siteFooter($key) ?>
        </div>
    </main>
</body>
</html>
<?php
}
