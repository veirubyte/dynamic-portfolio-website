<?php
declare(strict_types=1);
require __DIR__.'/includes/public.php';
$skills = rows('skills');
publicHeader('skills');
?>
<?php if (!$skills): ?><p>No skills published yet.</p><?php else: ?>
<?php require __DIR__.'/includes/technology.php' ?>
<div id="skill-list">
    <?php foreach ($catalog['skills']['fields']['category'][2] as $i=>$category):
        $group = array_filter($skills,fn($skill)=>$skill['category']===$category);
        if (!$group) continue; ?>
        <section class="skill-group">
            <h2><small aria-hidden="true"><?= sprintf('%02d', $i+1) ?></small><?= e($category) ?></h2>
            <ul>
                <?php foreach ($group as $skill): ?>
                    <li>
                        <?php if ($skill['logo']): ?><img src="<?= e($skill['logo']) ?>" alt="" width="24" height="24">
                        <?php else: ?><span aria-hidden="true" class="skill-symbol"></span><?php endif ?>
                        <?= e($skill['name']) ?>
                        <?php if ($skill['proficiency']): ?><b><?= (int)$skill['proficiency'] ?>%</b><?php endif ?>
                    </li>
                <?php endforeach ?>
            </ul>
        </section>
    <?php endforeach ?>
</div>
<?php endif ?>
<?php publicFooter('skills'); ?>
