<?php
declare(strict_types=1);
require_once __DIR__.'/gallery.php';

define('UPLOAD_LIMIT', (getenv('VERCEL') !== false ? 4 : 12) * 1024 * 1024);
const IMAGE_TYPES = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/gif'=>'gif'];

function ensureUploadsTable(): void {
    static $ready = false;
    if ($ready) return;
    global $db;
    $db->exec(
        'CREATE TABLE IF NOT EXISTS `uploaded_assets` (
            `name` varchar(80) NOT NULL,
            `mime` varchar(80) NOT NULL,
            `data` longblob NOT NULL,
            `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`name`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
    );
    $ready = true;
}

function dbUploadedAssetExists(string $relative): bool {
    if (!useDbStorage()) return false;
    if (!preg_match('~^assets/uploads/([a-f0-9]{32}\.(?:jpg|jpeg|png|webp|gif|pdf))$~D', $relative, $m)) {
        return false;
    }
    ensureUploadsTable();
    return (bool)query('SELECT 1 FROM `uploaded_assets` WHERE `name`=?', [$m[1]])->fetchColumn();
}

function persistUpload(string $temporary, string $relative, string $failureMessage = 'Unable to store your upload.'): string {
    if (useDbStorage()) {
        $bytes = file_get_contents($temporary);
        if ($bytes === false) throw new DomainException($failureMessage);
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($temporary) ?: 'application/octet-stream';
        $name = basename($relative);
        ensureUploadsTable();
        query(
            'INSERT INTO `uploaded_assets` (`name`, `mime`, `data`) VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE `mime`=VALUES(`mime`), `data`=VALUES(`data`)',
            [$name, $mime, $bytes]
        );
        return "db:{$name}";
    }
    $path = dirname(__DIR__).'/'.$relative;
    $directory = dirname($path);
    if (!is_dir($directory) && !@mkdir($directory, 0755, true) && !is_dir($directory)) {
        throw new DomainException('The upload folder is unavailable.');
    }
    if (!move_uploaded_file($temporary, $path)) throw new DomainException($failureMessage);
    return $path;
}

function rollbackStoredUploads(array $tokens): void {
    foreach ($tokens as $token) {
        if (str_starts_with($token, 'db:')) {
            try {
                query('DELETE FROM `uploaded_assets` WHERE `name`=?', [substr($token, 3)]);
            } catch (Throwable $ignored) {}
        } else {
            @unlink($token);
        }
    }
}

function uploadControl(string $field,string $caption,string $type,string $value,bool $optional,int $limit): void {
    $document = $type==='document';
    $accept = implode(',',array_keys(IMAGE_TYPES)).($document?',application/pdf':'');
    $picture = $value!=='' && (!$document || preg_match('/\.(?:jpe?g|webp|png|gif|svg)$/i',parse_url($value,PHP_URL_PATH) ?: ''));
    ?>
    <fieldset class="full asset-field" data-upload data-limit="<?= UPLOAD_LIMIT ?>">
        <legend><?= e($caption) ?><?= $optional?' <small>Optional</small>':'' ?></legend>
        <div class="drop-area">
            <img data-preview alt="" <?= $picture?'src="'.e(assetHref($value)).'"':'hidden' ?>>
            <svg data-placeholder aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" stroke-linecap="round" <?= $picture?'hidden':'' ?>>
                <path d="M12 16V3m-5 5 5-5 5 5M3 15v4a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-4"/>
            </svg>
            <div>
                <strong data-file-status aria-live="polite"><?= $value ? ($picture?'Current image':'Current document') : 'Drag and drop a file here' ?></strong>
                <small>JPG, PNG, WebP, GIF<?= $document?' or PDF':'' ?> · Up to <?= UPLOAD_LIMIT / 1048576 ?> MB</small>
            </div>
            <label class="btn picker">
                <input type="file" name="upload_<?= e($field) ?>" accept="<?= $accept ?>" aria-label="Choose <?= e($caption) ?>">
                <?= $document?'Choose file':'Choose image' ?>
            </label>
        </div>
        <div class="asset-actions">
            <details>
                <summary>Use a link or existing file</summary>
                <input type="text" name="<?= e($field) ?>" value="<?= e($value) ?>" maxlength="<?= $limit ?>" aria-label="<?= e($caption) ?> link or path" placeholder="https://… or assets/…">
            </details>
            <?php if ($value !== ''): ?><a class="quiet" href="<?= e(assetHref($value)) ?>" target="_blank" rel="noopener">Open current ↗</a><?php endif ?>
            <button type="button" class="quiet" data-undo hidden>Undo</button>
            <?php if ($optional): ?><button type="button" class="quiet" data-remove hidden>Remove</button><?php endif ?>
        </div>
    </fieldset>
    <?php
}

// Inspect the uploaded bytes and assign our own filename. Do not trust the client's type or extension.
function uploadedAsset(string $field,string $type,string $caption): ?array {
    $upload = $_FILES['upload_'.$field] ?? null;
    if (!$upload || $upload['error']===UPLOAD_ERR_NO_FILE) return null;
    if ($upload['error']!==UPLOAD_ERR_OK || !is_uploaded_file($upload['tmp_name'])) {
        throw new DomainException("Upload failed for $caption. Check the file size and try again.");
    }
    $temp = $upload['tmp_name'];
    $limitMb = UPLOAD_LIMIT / 1048576;
    if (filesize($temp)>UPLOAD_LIMIT) throw new DomainException("{$caption} exceeds the {$limitMb} MB limit.");
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($temp);
    if ($type==='document' && $mime==='application/pdf' && file_get_contents($temp,false,null,0,5)==='%PDF-') {
        $extension = 'pdf';
    } else {
        $size = @getimagesize($temp);
        if (!$size || !isset(IMAGE_TYPES[$mime]) || $size['mime']!==$mime || $size[0]*$size[1]>40000000) {
            throw new DomainException("Choose a supported file for $caption. Images must be under 40 megapixels.");
        }
        $extension = IMAGE_TYPES[$mime];
    }
    return [$temp,'assets/uploads/'.bin2hex(random_bytes(16)).'.'.$extension];
}

function validAsset(string $value, string $type): bool {
    if (filter_var($value,FILTER_VALIDATE_URL) && str_starts_with($value,'https://')) return true;
    if (!preg_match('~^assets/(?:[a-zA-Z0-9_-]+/)*[a-zA-Z0-9_.-]+$~D',$value)) return false;
    $extensions = ['jpg','jpeg','png','webp','gif','svg'];
    if ($type==='document') $extensions[] = 'pdf';
    if (!in_array(strtolower(pathinfo($value,PATHINFO_EXTENSION)),$extensions,true)) return false;
    return is_file(dirname(__DIR__).'/'.$value) || dbUploadedAssetExists($value);
}
