<?php
declare(strict_types=1);
require __DIR__.'/includes/public.php';
$resume = rows('resume')[0];
publicHeader('resume');
?>
<div class="resume-row"><strong><?= e($resume['name']) ?></strong><a href="<?= e($resume['document']) ?>" target="_blank" rel="noopener" class="pill primary">Open résumé ↗</a></div>
<?php if ($resume['preview']): ?><img src="<?= e($resume['preview']) ?>" alt="Résumé preview" class="paper" loading="lazy"><?php endif ?>
<?php publicFooter('resume'); ?>
