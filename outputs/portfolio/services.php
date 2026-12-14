<?php
declare(strict_types=1);
require __DIR__.'/includes/public.php';
$services = rows('services');
$webProjects = array_filter(rows('projects'), fn($p) => in_array($p['name'], ['Project HANAP','CSPC Pawssion'], true));
$slides = ['SABAY sign-up screen','Ride costs and fuel sharing','Search for campus rides','Driver and route details','Group chat for riders'];
publicHeader('services');
?>
<?php if (!$services): ?><p>No services published yet.</p><?php endif ?>
<?php foreach ($services as $service): ?>
    <details open>
        <summary><?= e($service['name']) ?></summary>
        <p><?= e($service['description']) ?></p>
        <?php if (!empty($service['preview'])): ?>
            <figure class="service-picture">
                <a href="<?= e($service['preview']) ?>" target="_blank" rel="noopener">
                    <img src="<?= e($service['preview']) ?>" alt="<?= e($service['name']) ?>" loading="lazy">
                </a>
            </figure>
        <?php endif ?>
        <?php if ($service['id']==1): ?>
            <div class="service-sites">
                <?php foreach ($webProjects as $project): ?>
                    <a href="<?= e($project['url']) ?>" target="_blank" rel="noopener noreferrer">
                        <?php if ($project['preview']): ?><img src="<?= e($project['preview']) ?>" alt=""><?php endif ?>
                        <?= e($project['name']) ?> ↗
                    </a>
                <?php endforeach ?>
            </div>
            <a class="service-link" href="projects.php">All projects ↗</a>
        <?php elseif ($service['id']==2): ?>
            <h3>SABAY</h3>
            <p>Our team is building a campus carpooling app for students and faculty. Riders can find a route, split fuel costs and agree on a pickup point in the ride chat.</p>
            <div class="sabay-gallery">
                <?php foreach ($slides as $index=>$label): ?>
                    <a href="assets/sabay-<?= $index ?>.jpg" target="_blank" rel="noopener">
                        <img src="assets/sabay-<?= $index ?>.jpg" loading="lazy" alt="<?= e($label) ?>">
                    </a>
                <?php endforeach ?>
            </div>
            <a class="service-link" href="https://www.facebook.com/share/p/1CaVfRyPNX/" target="_blank" rel="noopener noreferrer">See SABAY on Facebook ↗</a>
        <?php elseif ($service['id']==3): ?>
            <h3>Agri-Link</h3>
            <p>I designed the onboarding, home and shop screens for a local marketplace. The home page puts featured products and shops in Bula, Camarines Sur, within easy reach.</p>
            <a class="service-link figma-link" href="https://www.figma.com/design/BifwCA84uN7JDBDVmo0wxv/Agri-Link?node-id=62-2&amp;t=yVwcyGKHRmL7rp3u-1" target="_blank" rel="noopener noreferrer">Open Agri-Link in Figma ↗</a>
        <?php elseif ($service['id']==4): ?>
            <figure class="brand-study">
                <img src="assets/esadi.png" alt="eSADi — Your Digital Pasalubong Center" loading="lazy">
                <figcaption>The eSADi logo pairs a woven shopping bag with a cursor, bringing the local pasalubong shop online.</figcaption>
            </figure>
        <?php endif ?>
    </details>
<?php endforeach ?>
<a class="pill primary" href="about.php#contact">Get in touch ↗</a>
<?php publicFooter('services'); ?>
