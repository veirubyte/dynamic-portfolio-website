<?php
declare(strict_types=1);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__.'/about.php';
    exit;
}
require __DIR__.'/includes/app.php';
redirect('about.php#contact');
