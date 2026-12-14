<?php
declare(strict_types=1);
require __DIR__.'/includes/public.php';
$experience = rows('experience');
publicHeader('experience');
?>
<?php if (!$experience): ?><p>No experience published yet.</p><?php else: ?>
<nav class="journey-filters" aria-label="Filter experiences" hidden>
    <?php foreach (array_merge(['All'], array_unique(array_column($experience,'kind'))) as $kind): ?>
        <button type="button" data-kind="<?= e($kind) ?>" aria-pressed="<?= $kind==='All'?'true':'false' ?>"><?= e($kind) ?></button>
    <?php endforeach ?>
</nav>
<ol class="journey" aria-label="Experience timeline">
    <?php foreach ($experience as $entry):
        $format = $entry['kind']==='Education' ? 'Y' : 'M Y';
        $end = $entry['end_date'];
        $endFormat = $end && substr($end,8)!=='01' ? 'M j, Y' : $format; ?>
        <li data-kind="<?= e($entry['kind']) ?>">
            <div class="journey-date">
                <time datetime="<?= e($entry['start_date']) ?>"><?= date($format,strtotime($entry['start_date'])) ?></time> –
                <?php if ($end): ?><time datetime="<?= e($end) ?>"><?= date($endFormat,strtotime($end)) ?></time><?php else: ?><span>Present</span><?php endif ?>
            </div>
            <div class="journey-stop" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.55" stroke-linecap="round" stroke-linejoin="round">
                    <?php if ($entry['kind']==='Leadership'): ?>
                        <path d="m12 2 8 18-8-4-8 4zM12 2v14"/>
                    <?php elseif ($entry['kind']==='Education'): ?>
                        <path d="m2 9 10-5 10 5-10 5zM6 11v6q6 5 12 0v-6M22 9v7"/>
                    <?php else: ?>
                        <path d="m7 7-5 5 5 5m10-10 5 5-5 5M14 4l-4 16"/>
                    <?php endif ?>
                </svg>
            </div>
            <article>
                <small><?= e($entry['kind']) ?></small>
                <h2><?= e($entry['name']) ?></h2>
                <strong><?= e($entry['organization']) ?></strong>
                <p><?= e($entry['description']) ?></p>
            </article>
        </li>
    <?php endforeach ?>
</ol>
<?php endif ?>
<?php publicFooter('experience'); ?>
