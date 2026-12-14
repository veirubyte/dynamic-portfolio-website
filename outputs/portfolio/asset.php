<?php
declare(strict_types=1);
require __DIR__.'/includes/app.php';

$name = input('f', $_GET);
if (!preg_match('/^[a-f0-9]{32}\.(?:jpg|jpeg|png|webp|gif|pdf)$/D', $name)) {
    http_response_code(404);
    exit;
}

$disk = __DIR__."/assets/uploads/{$name}";
if (is_file($disk)) {
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($disk) ?: 'application/octet-stream';
    header("Content-Type: {$mime}");
    header('Cache-Control: public, max-age=31536000, immutable');
    readfile($disk);
    exit;
}

$row = null;
try {
    $row = query('SELECT `mime`, `data` FROM `uploaded_assets` WHERE `name`=?', [$name])->fetch();
} catch (PDOException $ignored) {}

if (!$row) {
    http_response_code(404);
    exit;
}

header('Content-Type: '.$row['mime']);
header('Cache-Control: public, max-age=31536000, immutable');
echo $row['data'];
