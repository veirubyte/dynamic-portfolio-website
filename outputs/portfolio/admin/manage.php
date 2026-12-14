<?php
declare(strict_types=1);
require __DIR__.'/layout.php';
require_once __DIR__.'/../includes/uploads.php';
if (!isset($key,$catalog[$key])) redirect('dashboard.php');
$section = $catalog[$key];
$single = isset($section['single']);
$label = $key==='personal_info'?'Personal info':$section['label'];
$url = adminLink($key);
$editing = $single || isset($_GET['edit']) || isset($_GET['add']);
$id = $single ? 1 : (int)input('edit',$_GET);
if ($editing) {
    $record = $id ? query("SELECT * FROM `$key` WHERE id=?",[$id])->fetch() : [];
    if ($record===false || (!$id && isset($_GET['edit']))) {
        notice('That record is unavailable.',true);
        redirect($single?'dashboard.php':$url);
    }
    $formKey = $key.'-'.$id;
    $values = $_SESSION['old'][$formKey] ?? $record;
    unset($_SESSION['old'][$formKey]);
    startPage($single?$label:($id?'Edit ':'Add ').$section['item'],$key);
    ?>
    <form class="editor" enctype="multipart/form-data" method="post" action="process.php">
        <?= token() ?>
        <input type="hidden" name="section" value="<?= e($key) ?>">
        <input type="hidden" name="id" value="<?= $id ?>">
        <input type="hidden" name="action" value="<?= $id?'update':'create' ?>">
        <?php foreach ($section['fields'] as $field=>[$caption,$type,$limit]):
            $optional = str_ends_with($type,'?');
            $type = rtrim($type,'?');
            $value = (string)($values[$field] ?? '');
            $file = in_array($type,['icon','image','document'],true);
            if ($file) {
                uploadControl($field,$caption,$type,$value,$optional,$limit);
                continue;
            }
            $inputType = match($type) {
                'date','url','email','number' => $type,
                'year' => 'number',
                default => 'text',
            };
            $required = $optional?'':'required';
            ?>
            <label class="<?= $type==='long' ? 'full':'' ?>">
                <span><?= e($caption) ?><?= $optional?' <small>Optional</small>':'' ?></span>
                <?php if ($type==='long'): ?>
                    <textarea name="<?= $field ?>" rows="4" maxlength="<?= $limit ?>" <?= $required ?>><?= e($value) ?></textarea>
                <?php elseif ($type==='choice'): ?>
                    <select name="<?= $field ?>" <?= $required ?>>
                        <option value="">Select one</option>
                        <?php foreach ($limit as $choice): ?>
                            <option <?= $value===$choice?'selected':'' ?> value="<?= e($choice) ?>"><?= e($choice) ?></option>
                        <?php endforeach ?>
                    </select>
                <?php else: ?>
                    <input name="<?= $field ?>" type="<?= $inputType ?>" value="<?= e($value) ?>" <?= $required ?>
                        <?= $type==='number'?'min="1" max="100"':($type==='year'?'min="1900" max="2100"':'maxlength="'.$limit.'"') ?>>
                <?php endif ?>
            </label>
        <?php endforeach ?>
        <div class="full buttons">
            <button class="btn primary"><?= $id?'Save changes':'Add '.$section['item'] ?></button>
            <a class="btn" href="<?= $single?'dashboard.php':$url ?>">Cancel</a>
        </div>
    </form>
    <?php
} else {
    startPage($label,$key);
    $records = rows($key);
    $secondary = match($key) {
        'experience'=>'organization', 'certifications'=>'issuer', 'services'=>'description', default=>'category',
    };
    if ($key === 'projects'):
        $itecCount = (int)query('SELECT COUNT(*) FROM itec311_entries')->fetchColumn(); ?>
        <div class="collection-tabs" role="navigation" aria-label="Project collections">
            <a href="manage_projects.php" aria-current="page">Personal projects (<?= count($records) ?>)</a>
            <a href="manage_itec311.php">ITEC 311 coursework (<?= $itecCount ?>)</a>
        </div>
    <?php endif ?>
    <div class="intro-row">
        <input type="search" data-search placeholder="Search <?= e(strtolower($label)) ?>" aria-label="Search <?= e($label) ?>">
        <a class="btn primary" href="<?= $url ?>?add=1">+ Add <?= e($section['item']) ?></a>
    </div>
    <table>
        <thead><tr><th><?= e($section['fields']['name'][0]) ?></th><th><?= e($section['fields'][$secondary][0]) ?></th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($records as $record): ?>
            <tr>
                <td><strong><?= e($record['name']) ?></strong>
                    <?php if ($key==='skills' && $record['proficiency']): ?> · <?= (int)$record['proficiency'] ?>%<?php endif ?>
                    <?php if (isset($record['url']) || isset($record['document'])): ?>
                        <a class="external" href="<?= e(str_starts_with($record['document'] ?? '', 'assets/')?'../':'') ?><?= e($record['document'] ?? $record['url']) ?>" target="_blank" rel="noopener">Open ↗</a>
                    <?php elseif (!empty($record['preview'])): ?>
                        <a class="external" href="<?= e(assetHref($record['preview'])) ?>" target="_blank" rel="noopener">Picture ↗</a>
                    <?php endif ?>
                </td>
                <td><?= e($record[$secondary]) ?></td>
                <td><div class="buttons">
                    <a class="btn" href="<?= $url ?>?edit=<?= $record['id'] ?>">Edit</a>
                    <form method="post" action="process.php"
                        data-confirm="This will permanently remove this <?= e($section['item']) ?> and its published entry from your portfolio."
                        data-confirm-title="Delete <?= e($section['item']) ?>?"
                        data-confirm-item="<?= e($record['name']) ?>"
                        data-confirm-action="Delete <?= e($section['item']) ?>">
                        <?= token() ?>
                        <input type="hidden" name="section" value="<?= $key ?>">
                        <input type="hidden" name="id" value="<?= $record['id'] ?>">
                        <button class="btn danger" name="action" value="delete">Delete</button>
                    </form>
                </div></td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
    <p id="no-results" <?= $records?'hidden':'' ?>><?= $records?'No matching records.':'Add your first '.$section['item'].' to get started.' ?></p>
    <?php
}
endPage();

