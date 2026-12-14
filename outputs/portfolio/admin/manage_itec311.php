<?php
declare(strict_types=1);
require __DIR__.'/layout.php';
require_once dirname(__DIR__).'/includes/uploads.php';
require_once dirname(__DIR__).'/includes/itec311.php';

function normalizeAssetInput(string $value, string $type, string $label): ?string {
    $value = trim($value);
    if ($value === '') return null;
    if (!validAsset($value, $type)) {
        throw new DomainException("Check the file path or HTTPS link for $label.");
    }
    return $value;
}

function storeSingleExtraImage(int $index): ?string {
    $files = $_FILES['extra_file'] ?? null;
    if (!$files || ($files['error'][$index] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
    $err = $files['error'][$index] ?? UPLOAD_ERR_NO_FILE;
    $tmp = $files['tmp_name'][$index] ?? '';
    if ($err !== UPLOAD_ERR_OK || !is_uploaded_file($tmp)) {
        throw new DomainException('Screenshot upload failed. Check file size and try again.');
    }
    if (filesize($tmp) > UPLOAD_LIMIT) throw new DomainException('Screenshot exceeds the 12 MB limit.');
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);
    $size = @getimagesize($tmp);
    if (!$size || !isset(IMAGE_TYPES[$mime]) || $size['mime'] !== $mime || $size[0] * $size[1] > 40000000) {
        throw new DomainException('Additional screenshots must be JPG, PNG, WebP, or GIF under 40 MP.');
    }
    $rel = 'assets/uploads/'.bin2hex(random_bytes(16)).'.'.IMAGE_TYPES[$mime];
    $dest = dirname(__DIR__).'/'.$rel;
    $dir = dirname($dest);
    if (!is_dir($dir) && !@mkdir($dir, 0755, true) && !is_dir($dir)) {
        throw new DomainException('The upload folder is unavailable.');
    }
    if (!move_uploaded_file($tmp, $dest)) throw new DomainException('Unable to store uploaded screenshot.');
    return $rel;
}

$entryId = (int)input('entry', $_GET);
$editEntryId = (int)input('edit', $_GET);
$addEntry = isset($_GET['add']);
$addItem = isset($_GET['add_item']);
$editItemId = (int)input('edit_item', $_GET);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyPost();
    $action = input('action');
    $written = [];
    try {
        if ($action === 'save_entry') {
            $id = (int)input('id');
            $term = input('term');
            $title = input('title');
            $slug = strtolower(input('slug'));
            $posted = input('posted');
            $due = input('due');
            $kind = input('kind');
            $itemKind = input('item_kind') ?: 'Problem';
            $itemUnit = input('item_unit') ?: 'problems';
            $sortRaw = input('sort_order');
            $cssCode = is_string($_POST['css_code'] ?? null) ? trim($_POST['css_code']) : '';

            if (!in_array($term, ['Finals', 'Midterms'], true)) throw new DomainException('Choose Finals or Midterms.');
            if ($title === '' || mb_strlen($title) > 160) throw new DomainException('Enter a title (up to 160 characters).');
            if ($slug === '') {
                $slug = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($title)), '-');
            }
            if (!preg_match('/^[a-z0-9-]{2,80}$/', $slug)) {
                throw new DomainException('Slug may contain only lowercase letters, numbers, and hyphens (2–80 characters).');
            }
            if ($posted === '' || mb_strlen($posted) > 40) throw new DomainException('Enter a posted date label (e.g. Dec 14).');
            if (mb_strlen($due) > 80) throw new DomainException('Due label must be 80 characters or fewer.');
            if ($kind === '' || mb_strlen($kind) > 40) throw new DomainException('Enter an entry kind (e.g. Activity).');
            if (mb_strlen($itemKind) > 24 || mb_strlen($itemUnit) > 24) throw new DomainException('Item labels are too long.');
            $sortOrder = ($sortRaw !== '' && filter_var($sortRaw, FILTER_VALIDATE_INT) !== false)
                ? (int)$sortRaw
                : ((int)query('SELECT COALESCE(MAX(sort_order),0) + 10 FROM itec311_entries WHERE term=?', [$term])->fetchColumn());

            $upload = uploadedAsset('pdf', 'document', 'Brief PDF');
            if ($upload) {
                [$tmp, $rel] = $upload;
                $dest = dirname(__DIR__).'/'.$rel;
                if (!is_dir(dirname($dest))) @mkdir(dirname($dest), 0755, true);
                if (!move_uploaded_file($tmp, $dest)) throw new DomainException('Unable to save uploaded PDF.');
                $written[] = $dest;
                $pdfVal = $rel;
            } else {
                $pdfVal = normalizeAssetInput(input('pdf'), 'document', 'Brief PDF');
            }

            if ($id > 0) {
                query(
                    'UPDATE itec311_entries SET term=?, slug=?, title=?, posted=?, due=?, kind=?, pdf=?, css_code=?, item_kind=?, item_unit=?, sort_order=? WHERE id=?',
                    [$term, $slug, $title, $posted, $due !== '' ? $due : null, $kind, $pdfVal, $cssCode !== '' ? $cssCode : null, $itemKind, $itemUnit, $sortOrder, $id]
                );
                notice('ITEC 311 entry saved.');
                redirect(input('return_entry') ? 'manage_itec311.php?entry='.$id : 'manage_itec311.php');
            } else {
                query(
                    'INSERT INTO itec311_entries (term, slug, title, posted, due, kind, pdf, css_code, item_kind, item_unit, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                    [$term, $slug, $title, $posted, $due !== '' ? $due : null, $kind, $pdfVal, $cssCode !== '' ? $cssCode : null, $itemKind, $itemUnit, $sortOrder]
                );
                $newEntryId = (int)$db->lastInsertId();
                notice('Added ITEC 311 entry. Now add its problems or deliverables below.');
                redirect('manage_itec311.php?entry='.$newEntryId);
            }
        } elseif ($action === 'delete_entry') {
            $id = (int)input('id');
            $removed = query('DELETE FROM itec311_entries WHERE id=?', [$id])->rowCount();
            notice($removed ? 'ITEC 311 entry deleted.' : 'Entry was already removed.', !$removed);
            redirect('manage_itec311.php');
        } elseif ($action === 'save_item') {
            $eId = (int)input('entry_id');
            $itemId = (int)input('item_id');
            if (!$eId || !itec311EntryById($eId)) throw new DomainException('Selected ITEC 311 entry does not exist.');

            $label = input('label');
            $numRaw = input('item_number');
            $sortRaw = input('sort_order');
            $problem = is_string($_POST['problem'] ?? null) ? trim($_POST['problem']) : '';
            $sourceCode = is_string($_POST['source_code'] ?? null) ? trim($_POST['source_code']) : '';
            $outputText = is_string($_POST['output_text'] ?? null) ? trim($_POST['output_text']) : '';
            $note = is_string($_POST['note'] ?? null) ? trim($_POST['note']) : '';

            if ($label === '' || mb_strlen($label) > 160) throw new DomainException('Enter a problem or module label (up to 160 characters).');
            if ($problem === '') throw new DomainException('Enter the problem prompt.');
            if ($sourceCode === '') throw new DomainException('Enter the source code.');

            $itemNumber = null;
            if ($numRaw !== '') {
                if (filter_var($numRaw, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 999]]) === false) {
                    throw new DomainException('Number must be a positive integer or left blank.');
                }
                $itemNumber = (int)$numRaw;
            }
            $sortOrder = ($sortRaw !== '' && filter_var($sortRaw, FILTER_VALIDATE_INT) !== false)
                ? (int)$sortRaw
                : ((int)query('SELECT COALESCE(MAX(sort_order),0) + 10 FROM itec311_items WHERE entry_id=?', [$eId])->fetchColumn());

            $upload = uploadedAsset('image_path', 'image', 'Primary screenshot');
            if ($upload) {
                [$tmp, $rel] = $upload;
                $dest = dirname(__DIR__).'/'.$rel;
                if (!is_dir(dirname($dest))) @mkdir(dirname($dest), 0755, true);
                if (!move_uploaded_file($tmp, $dest)) throw new DomainException('Unable to save primary screenshot.');
                $written[] = $dest;
                $primaryImg = $rel;
            } else {
                $primaryImg = normalizeAssetInput(input('image_path'), 'image', 'Primary screenshot');
            }

            $extraLabels = is_array($_POST['extra_label'] ?? null) ? $_POST['extra_label'] : [];
            $extraPaths = is_array($_POST['extra_path'] ?? null) ? $_POST['extra_path'] : [];
            $primaryLabel = trim(input('primary_label'));
            $shots = [];
            if ($primaryImg !== null) {
                $shots[] = ['src' => $primaryImg, 'label' => $primaryLabel !== '' ? $primaryLabel : 'Screenshot'];
            }
            $maxExtra = max(count($extraLabels), count($extraPaths), count($_FILES['extra_file']['name'] ?? []));
            for ($i = 0; $i < $maxExtra; $i++) {
                $lbl = is_string($extraLabels[$i] ?? null) ? trim($extraLabels[$i]) : '';
                $uploadedRel = storeSingleExtraImage($i);
                if ($uploadedRel !== null) {
                    $written[] = dirname(__DIR__).'/'.$uploadedRel;
                    $src = $uploadedRel;
                } else {
                    $src = normalizeAssetInput((string)($extraPaths[$i] ?? ''), 'image', 'Additional screenshot '.($i + 1));
                }
                if ($src !== null) {
                    $shots[] = ['src' => $src, 'label' => $lbl !== '' ? $lbl : 'View '.(count($shots) + 1)];
                }
            }
            $imagesJson = count($shots) > 1 ? json_encode($shots, JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) : null;
            if ($primaryImg === null && $shots) $primaryImg = $shots[0]['src'];

            if ($itemId > 0) {
                query(
                    'UPDATE itec311_items SET item_number=?, label=?, problem=?, source_code=?, output_text=?, image_path=?, images_json=?, note=?, sort_order=? WHERE id=? AND entry_id=?',
                    [$itemNumber, $label, $problem, $sourceCode, $outputText !== '' ? $outputText : null, $primaryImg, $imagesJson, $note !== '' ? $note : null, $sortOrder, $itemId, $eId]
                );
                notice('Problem updated.');
            } else {
                query(
                    'INSERT INTO itec311_items (entry_id, item_number, label, problem, source_code, output_text, image_path, images_json, note, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                    [$eId, $itemNumber, $label, $problem, $sourceCode, $outputText !== '' ? $outputText : null, $primaryImg, $imagesJson, $note !== '' ? $note : null, $sortOrder]
                );
                notice('Problem added to ITEC 311 entry.');
            }
            redirect('manage_itec311.php?entry='.$eId);
        } elseif ($action === 'delete_item') {
            $eId = (int)input('entry_id');
            $itemId = (int)input('item_id');
            $removed = query('DELETE FROM itec311_items WHERE id=? AND entry_id=?', [$itemId, $eId])->rowCount();
            notice($removed ? 'Problem deleted.' : 'Problem was already removed.', !$removed);
            redirect('manage_itec311.php?entry='.$eId);
        }
    } catch (DomainException|PDOException $error) {
        foreach ($written as $path) @unlink($path);
        if ($error instanceof PDOException) error_log($error->getMessage());
        $msg = $error instanceof DomainException
            ? $error->getMessage()
            : (($error->errorInfo[1] ?? null) === 1062 ? 'That URL slug is already in use. Choose another.' : 'Unable to save. Review your inputs and try again.');
        notice($msg, true);
        if ($action === 'save_entry') {
            $id = (int)input('id');
            redirect('manage_itec311.php'.($id > 0 ? '?edit='.$id : '?add=1'));
        } elseif ($action === 'save_item') {
            $eId = (int)input('entry_id');
            $itemId = (int)input('item_id');
            redirect('manage_itec311.php?entry='.$eId.($itemId > 0 ? '&edit_item='.$itemId : '&add_item=1'));
        }
        redirect('manage_itec311.php');
    }
}

$personalCount = (int)query('SELECT COUNT(*) FROM projects')->fetchColumn();
$allEntries = itec311Entries();
$pageTitle = 'Projects · ITEC 311';
if ($entryId > 0) {
    $activeEntry = itec311EntryById($entryId);
    if (!$activeEntry) {
        notice('That ITEC 311 entry is unavailable.', true);
        redirect('manage_itec311.php');
    }
    $pageTitle = $activeEntry['title'];
} elseif ($addEntry) {
    $pageTitle = 'Add ITEC 311 entry';
} elseif ($editEntryId > 0) {
    $activeEntry = itec311EntryById($editEntryId);
    if (!$activeEntry) {
        notice('That ITEC 311 entry is unavailable.', true);
        redirect('manage_itec311.php');
    }
    $pageTitle = 'Edit '.$activeEntry['title'];
}

startPage($pageTitle, 'projects');
?>
<div class="collection-tabs" role="navigation" aria-label="Project collections">
    <a href="manage_projects.php">Personal projects (<?= $personalCount ?>)</a>
    <a href="manage_itec311.php" aria-current="page">ITEC 311 coursework (<?= count($allEntries) ?>)</a>
</div>

<?php if ($addEntry || $editEntryId > 0):
    $editing = $editEntryId > 0;
    $row = $editing ? $activeEntry : [
        'id' => 0, 'term' => 'Finals', 'slug' => '', 'title' => '', 'posted' => '',
        'due' => '', 'kind' => 'Activity', 'pdf' => '', 'css_code' => '',
        'item_kind' => 'Problem', 'item_unit' => 'problems', 'sort_order' => '',
    ];
    ?>
    <form class="editor" enctype="multipart/form-data" method="post" action="manage_itec311.php">
        <?= token() ?>
        <input type="hidden" name="action" value="save_entry">
        <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
        <?php if (!empty($_GET['return_entry'])): ?><input type="hidden" name="return_entry" value="1"><?php endif ?>

        <label>Term
            <select name="term" required>
                <option value="Finals" <?= $row['term']==='Finals'?'selected':'' ?>>Finals</option>
                <option value="Midterms" <?= $row['term']==='Midterms'?'selected':'' ?>>Midterms</option>
            </select>
        </label>
        <label>Kind
            <select name="kind" required>
                <?php foreach (['Activity', 'Assignment', 'Quiz', 'Project', 'Final Project'] as $k): ?>
                    <option value="<?= e($k) ?>" <?= $row['kind']===$k?'selected':'' ?>><?= e($k) ?></option>
                <?php endforeach ?>
            </select>
        </label>
        <label class="full">Activity / Project title
            <input name="title" required maxlength="160" value="<?= e($row['title']) ?>" placeholder="e.g. PHP Forms">
        </label>
        <label>URL slug <small>Optional (auto-generated if blank)</small>
            <input name="slug" maxlength="80" pattern="[a-z0-9-]*" value="<?= e($row['slug']) ?>" placeholder="e.g. php-forms">
        </label>
        <label>Posted label
            <input name="posted" required maxlength="40" value="<?= e($row['posted']) ?>" placeholder="e.g. Dec 14">
        </label>
        <label>Due / Subtitle <small>Optional</small>
            <input name="due" maxlength="80" value="<?= e((string)$row['due']) ?>" placeholder="e.g. Oct 19, 8:00 AM">
        </label>
        <label>Sort order <small>Higher shows higher in its term</small>
            <input type="number" name="sort_order" value="<?= e((string)$row['sort_order']) ?>" placeholder="Auto (top)">
        </label>
        <label>Item label (singular)
            <input name="item_kind" maxlength="24" value="<?= e($row['item_kind'] ?: 'Problem') ?>" placeholder="Problem / Module">
        </label>
        <label>Item unit (plural)
            <input name="item_unit" maxlength="24" value="<?= e($row['item_unit'] ?: 'problems') ?>" placeholder="problems / modules">
        </label>

        <?php uploadControl('pdf', 'Brief PDF', 'document', (string)($row['pdf'] ?? ''), true, 850); ?>

        <label class="full">Shared CSS <small>Optional (shown under CSS tab)</small>
            <textarea class="code-area" name="css_code" rows="5" placeholder="Optional stylesheet shared across pages"><?= e((string)($row['css_code'] ?? '')) ?></textarea>
        </label>

        <div class="full buttons">
            <button class="btn primary"><?= $editing ? 'Save entry changes' : 'Create entry' ?></button>
            <?php if ($editing): ?><a class="btn" href="manage_itec311.php?entry=<?= (int)$row['id'] ?>">Manage problems →</a><?php endif ?>
            <a class="btn" href="manage_itec311.php">Cancel</a>
        </div>
    </form>

<?php elseif ($entryId > 0 && ($addItem || $editItemId > 0)):
    $editingItem = $editItemId > 0;
    $itemRow = null;
    if ($editingItem) {
        $itemRow = query('SELECT * FROM itec311_items WHERE id=? AND entry_id=?', [$editItemId, $entryId])->fetch();
        if (!$itemRow) {
            notice('That problem item is unavailable.', true);
            redirect('manage_itec311.php?entry='.$entryId);
        }
    } else {
        $itemRow = [
            'id' => 0, 'item_number' => '', 'label' => '', 'problem' => '', 'source_code' => '',
            'output_text' => '', 'image_path' => '', 'images_json' => null, 'note' => '', 'sort_order' => '',
        ];
    }
    $shots = $itemRow['images_json'] ? (json_decode((string)$itemRow['images_json'], true) ?: []) : [];
    $primaryImg = $shots[0]['src'] ?? (string)($itemRow['image_path'] ?? '');
    $primaryLabel = $shots[0]['label'] ?? 'Browser output';
    $extraShots = count($shots) > 1 ? array_slice($shots, 1) : [];
    ?>
    <div class="intro-row">
        <p><span class="badge-term <?= $activeEntry['term']==='Finals'?'finals':'' ?>"><?= e($activeEntry['term']) ?></span> <?= e($activeEntry['posted']) ?> · <?= e($activeEntry['kind']) ?></p>
        <a class="btn" href="manage_itec311.php?entry=<?= $entryId ?>">← Back to <?= e($activeEntry['title']) ?></a>
    </div>

    <form class="editor" enctype="multipart/form-data" method="post" action="manage_itec311.php">
        <?= token() ?>
        <input type="hidden" name="action" value="save_item">
        <input type="hidden" name="entry_id" value="<?= $entryId ?>">
        <input type="hidden" name="item_id" value="<?= (int)$itemRow['id'] ?>">

        <label>Label
            <input name="label" required maxlength="160" value="<?= e($itemRow['label']) ?>" placeholder="e.g. Simple form using POST">
        </label>
        <label><?= e($activeEntry['item_kind'] ?: 'Problem') ?> number <small>Optional</small>
            <input type="number" name="item_number" min="1" max="999" value="<?= e((string)($itemRow['item_number'] ?? '')) ?>" placeholder="1">
        </label>
        <label>Order <small>Ascending inside activity</small>
            <input type="number" name="sort_order" value="<?= e((string)$itemRow['sort_order']) ?>" placeholder="Auto">
        </label>
        <label>Primary screenshot tab label <small>Shown when multiple shots exist</small>
            <input name="primary_label" maxlength="60" value="<?= e($primaryLabel) ?>" placeholder="Screenshot">
        </label>
        <label class="full">Problem / Prompt description
            <textarea name="problem" rows="3" required><?= e($itemRow['problem']) ?></textarea>
        </label>
        <label class="full">Source code
            <textarea class="code-area" name="source_code" rows="10" required><?= e($itemRow['source_code']) ?></textarea>
        </label>
        <label class="full">Expected / Sample output <small>Optional</small>
            <textarea class="code-area" name="output_text" rows="6"><?= e((string)($itemRow['output_text'] ?? '')) ?></textarea>
        </label>

        <?php uploadControl('image_path', 'Primary screenshot', 'image', $primaryImg, true, 850); ?>

        <div class="full">
            <div class="intro-row" style="margin:0 0 10px">
                <span style="font-size:.86rem;color:#dce5f0">Additional screenshots <small>Optional (adds tabs in the side preview card)</small></span>
                <button type="button" class="btn" id="add-shot-btn">+ Add screenshot view</button>
            </div>
            <div class="extra-shots" id="extra-shots">
                <?php foreach ($extraShots as $shot): ?>
                    <div class="shot-row">
                        <input name="extra_label[]" maxlength="60" value="<?= e((string)($shot['label'] ?? '')) ?>" placeholder="Tab label (e.g. Code)">
                        <input name="extra_path[]" maxlength="850" value="<?= e((string)($shot['src'] ?? '')) ?>" placeholder="assets/… or https://…">
                        <input type="file" name="extra_file[]" accept="image/jpeg,image/png,image/webp,image/gif" aria-label="Upload screenshot file">
                        <button type="button" class="btn danger" onclick="this.closest('.shot-row').remove()">Remove</button>
                    </div>
                <?php endforeach ?>
            </div>
        </div>

        <label class="full">Note <small>Optional context below preview</small>
            <textarea name="note" rows="2"><?= e((string)($itemRow['note'] ?? '')) ?></textarea>
        </label>

        <div class="full buttons">
            <button class="btn primary"><?= $editingItem ? 'Save changes' : 'Add '.strtolower($activeEntry['item_kind'] ?: 'problem') ?></button>
            <a class="btn" href="manage_itec311.php?entry=<?= $entryId ?>">Cancel</a>
        </div>
    </form>

    <script>
    document.getElementById('add-shot-btn')?.addEventListener('click', () => {
        const row = document.createElement('div');
        row.className = 'shot-row';
        row.innerHTML = '<input name="extra_label[]" maxlength="60" placeholder="Tab label (e.g. Output)">' +
            '<input name="extra_path[]" maxlength="850" placeholder="assets/… or choose file →">' +
            '<input type="file" name="extra_file[]" accept="image/jpeg,image/png,image/webp,image/gif" aria-label="Upload screenshot file">' +
            '<button type="button" class="btn danger" onclick="this.closest(\'.shot-row\').remove()">Remove</button>';
        document.getElementById('extra-shots').append(row);
    });
    </script>

<?php elseif ($entryId > 0):
    $items = itec311ItemsForEntry($entryId);
    ?>
    <div class="intro-row">
        <div>
            <p><span class="badge-term <?= $activeEntry['term']==='Finals'?'finals':'' ?>"><?= e($activeEntry['term']) ?></span> <?= e($activeEntry['posted']) ?> · <?= e($activeEntry['kind']) ?><?= $activeEntry['due'] ? ' · Due '.e($activeEntry['due']) : '' ?></p>
        </div>
        <div class="buttons">
            <a class="btn" href="manage_itec311.php">← All entries</a>
            <a class="btn" href="manage_itec311.php?edit=<?= $entryId ?>&amp;return_entry=1">Edit entry info</a>
            <a class="btn" href="../projects.php#itec311/<?= e($activeEntry['slug']) ?>" target="_blank" rel="noopener">View live ↗</a>
            <a class="btn primary" href="manage_itec311.php?entry=<?= $entryId ?>&amp;add_item=1">+ Add <?= e(strtolower($activeEntry['item_kind'] ?: 'problem')) ?></a>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th># / Label</th>
                <th>Prompt</th>
                <th>Media</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($items as $item):
            $extra = $item['images_json'] ? (json_decode((string)$item['images_json'], true) ?: []) : [];
            $shotCount = $extra ? count($extra) : ($item['image_path'] ? 1 : 0);
            ?>
            <tr>
                <td>
                    <strong><?= $item['item_number'] ? e($activeEntry['item_kind'].' '.$item['item_number'].' · ') : '' ?><?= e($item['label']) ?></strong>
                </td>
                <td><?= e(mb_strimwidth($item['problem'], 0, 110, '…')) ?></td>
                <td><?= $shotCount ?> screenshot<?= $shotCount===1?'':'s' ?></td>
                <td>
                    <div class="buttons">
                        <a class="btn" href="manage_itec311.php?entry=<?= $entryId ?>&amp;edit_item=<?= (int)$item['id'] ?>">Edit</a>
                        <form method="post" action="manage_itec311.php"
                            data-confirm="This permanently removes this item from <?= e($activeEntry['title']) ?>."
                            data-confirm-title="Delete <?= e(strtolower($activeEntry['item_kind'] ?: 'problem')) ?>?"
                            data-confirm-item="<?= e($item['label']) ?>"
                            data-confirm-action="Delete item">
                            <?= token() ?>
                            <input type="hidden" name="action" value="delete_item">
                            <input type="hidden" name="entry_id" value="<?= $entryId ?>">
                            <input type="hidden" name="item_id" value="<?= (int)$item['id'] ?>">
                            <button class="btn danger">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
    <?php if (!$items): ?><p>No problems or deliverables added yet. Use <strong>+ Add <?= e(strtolower($activeEntry['item_kind'] ?: 'problem')) ?></strong> above.</p><?php endif ?>

<?php else: ?>
    <div class="intro-row">
        <input type="search" data-search placeholder="Search ITEC 311 activities or projects" aria-label="Search ITEC 311">
        <a class="btn primary" href="manage_itec311.php?add=1">+ Add ITEC 311 entry</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Schedule &amp; Items</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($allEntries as $entry): ?>
            <tr>
                <td>
                    <span class="badge-term <?= $entry['term']==='Finals'?'finals':'' ?>"><?= e($entry['term']) ?></span>
                    <strong><?= e($entry['title']) ?></strong>
                    <?php if ($entry['pdf']): ?>
                        <a class="external" href="<?= e(assetHref($entry['pdf'])) ?>" target="_blank" rel="noopener">Brief PDF ↗</a>
                    <?php endif ?>
                    <a class="external" href="../projects.php#itec311/<?= e($entry['slug']) ?>" target="_blank" rel="noopener">Live ↗</a>
                </td>
                <td>
                    <?= e($entry['posted']) ?> · <?= e($entry['kind']) ?> · <?= (int)$entry['item_count'] ?> <?= e($entry['item_unit'] ?: 'problems') ?>
                </td>
                <td>
                    <div class="buttons">
                        <a class="btn" href="manage_itec311.php?entry=<?= (int)$entry['id'] ?>">Items (<?= (int)$entry['item_count'] ?>)</a>
                        <a class="btn" href="manage_itec311.php?edit=<?= (int)$entry['id'] ?>">Edit</a>
                        <form method="post" action="manage_itec311.php"
                            data-confirm="This will permanently remove this ITEC 311 entry and all of its problems."
                            data-confirm-title="Delete ITEC 311 entry?"
                            data-confirm-item="<?= e($entry['title']) ?>"
                            data-confirm-action="Delete entry">
                            <?= token() ?>
                            <input type="hidden" name="action" value="delete_entry">
                            <input type="hidden" name="id" value="<?= (int)$entry['id'] ?>">
                            <button class="btn danger">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
    <p id="no-results" <?= $allEntries?'hidden':'' ?>><?= $allEntries?'No matching entries.':'Add your first ITEC 311 entry to get started.' ?></p>
<?php endif ?>
<?php endPage(); ?>
