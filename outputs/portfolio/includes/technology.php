<?php
if (!isset($skills)) exit;
$logos = array_values(array_filter($skills, fn($skill) => !empty($skill['logo'])));
$languages = array_values(array_filter($logos, fn($skill) => ($skill['category'] ?? '') === 'Languages'));
$tools = array_values(array_filter($logos, fn($skill) => ($skill['category'] ?? '') !== 'Languages'));
$lanes = [];
if ($languages) {
    $lanes[] = ['title' => 'Languages', 'dir' => 'left', 'items' => $languages];
}
if ($tools) {
    $lanes[] = ['title' => 'Tools and frameworks', 'dir' => 'right', 'items' => $tools];
}
?>
<?php if ($lanes): ?>
<section class="tech" aria-label="Stack and toolkit">
    <div class="tech-head">
        <span class="tech-eyebrow"><small>Stack &amp; Toolkit</small></span>
    </div>
    <div class="tech-lanes">
        <?php foreach ($lanes as $lane):
            $count = count($lane['items']);
            $copies = 1 + max(1, (int)ceil(14 / $count));
            $duration = max(16, round($count * 3.8, 1)).'s';
        ?>
            <div class="tech-card lane-<?= $lane['dir'] ?>" style="--dur:<?= $duration ?>">
                <div class="belt" role="region" aria-label="<?= e($lane['title']) ?>">
                    <?php for ($i = 0; $i < $copies; $i++): ?>
                        <div class="sequence" <?= $i ? 'aria-hidden="true"' : '' ?>>
                            <?php foreach ($lane['items'] as $skill): ?>
                                <span class="tech-tile" data-tip="<?= e($skill['name']) ?>" <?= $i ? '' : 'tabindex="0" role="img" aria-label="'.e($skill['name']).'"' ?>>
                                    <img src="<?= e($skill['logo']) ?>" alt="" width="28" height="28" decoding="async">
                                </span>
                            <?php endforeach ?>
                        </div>
                    <?php endfor ?>
                </div>
            </div>
        <?php endforeach ?>
    </div>
</section>
<?php endif ?>
