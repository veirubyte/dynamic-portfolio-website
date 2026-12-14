<?php
declare(strict_types=1);
require __DIR__.'/includes/public.php';
require_once __DIR__.'/includes/itec311.php';
$projects = rows('projects');
$itecPayload = itec311CoursePayload();
$saved = $account ? query('SELECT project_id FROM saved_projects WHERE user_id=?', [$account['id']])->fetchAll(PDO::FETCH_COLUMN) : [];
publicHeader('projects');
?>
<section id="projects" aria-label="Projects" tabindex="-1">
    <div class="row">
        <div class="filters">
            <button class="filter selected" data-filter="all" aria-pressed="true">All projects</button>
            <?php if ($account): ?>
                <button class="filter" data-filter="saved" aria-pressed="false">Saved (<span id="saved-count"><?= count($saved) ?></span>)</button>
            <?php else: ?>
                <a class="muted" href="admin/login.php?from=projects">Sign in to save projects ↗</a>
            <?php endif ?>
        </div>
        <div class="controls">
            <button class="filter view-mode" aria-pressed="false">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" aria-hidden="true">
                    <path d="M1 1h5v5H1zM10 1h5v5h-5zM1 10h5v5H1zM10 10h5v5h-5z"/>
                </svg>Grid view
            </button>
            <button class="round" data-step="-1" aria-label="Previous project">←</button>
            <button class="round pause" data-pause="projects" aria-label="Pause projects">Ⅱ</button>
            <button class="round" data-step="1" aria-label="Next project">→</button>
        </div>
    </div>
    <div class="reel" tabindex="0" role="region" aria-label="Project carousel">
        <?php foreach ($projects as $project):
            $bookmarked = in_array($project['id'], $saved, true); ?>
            <article class="project" data-saved="<?= (int)$bookmarked ?>">
                <a href="<?= e($project['url']) ?>" rel="noopener noreferrer" target="_blank">
                    <div class="screen">
                        <?php if ($project['preview']): ?>
                            <img src="<?= e($project['preview']) ?>" alt="" loading="lazy">
                            <?php
                            // A locally hosted preview may have a matching silent movie.
                            $movie = preg_replace('/\.(png|jpe?g|webp)$/i','.mp4',$project['preview']);
                            if (str_starts_with($movie,'assets/projects/') && str_ends_with($movie,'.mp4') && is_file(__DIR__.'/'.$movie)): ?>
                                <video preload="none" muted loop playsinline aria-hidden="true" data-src="<?= e($movie) ?>"></video>
                            <?php endif ?>
                        <?php else: ?><span class="still art1"></span><?php endif ?>
                    </div>
                    <div class="project-body">
                        <small><?= e($project['category']) ?></small>
                        <h2><?= e($project['name']) ?> ↗</h2>
                        <p><?= e($project['description']) ?></p>
                    </div>
                </a>
                <?php if ($account): ?>
                    <form method="post" action="save.php" class="save">
                        <?= token() ?>
                        <input type="hidden" name="id" value="<?= $project['id'] ?>">
                        <button aria-label="Save <?= e($project['name']) ?>" title="Save project" class="round" aria-pressed="<?= $bookmarked?'true':'false' ?>">
                            <svg width="16" height="18" viewBox="0 0 16 18" stroke="currentColor" stroke-width="1.4" fill="none"><path d="M2 2h12v14L8 12l-6 4z"/></svg>
                        </button>
                    </form>
                <?php endif ?>
            </article>
        <?php endforeach ?>
    </div>
    <p id="empty" hidden>No saved projects yet. Use the bookmark on a project to save it here.</p>
    <p id="save-status" role="status"></p>
</section>
<script id="itec311-data" type="application/json"><?= json_encode($itecPayload, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR) ?></script>
<?php publicFooter('projects'); ?>
