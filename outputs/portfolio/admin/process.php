<?php
declare(strict_types=1);
require dirname(__DIR__).'/includes/app.php';
requireAdmin();
require_once dirname(__DIR__).'/includes/uploads.php';
if ($_SERVER['REQUEST_METHOD']==='POST' && !$_POST && !$_FILES && !empty($_SERVER['CONTENT_LENGTH'])) {
    http_response_code(413);
    exit('This upload is too large. Go back and choose smaller files.');
}
verifyPost();

function validateField(string $value, array $spec): ?string {
    [$label,$type,$limit] = $spec;
    if ($value==='' && str_ends_with($type,'?')) return null;
    $type = rtrim($type,'?');
    if ($value==='') throw new DomainException("Please enter $label.");
    if (is_int($limit) && mb_strlen($value)>$limit) throw new DomainException("$label is too long.");
    $valid = match($type) {
        'number' => filter_var($value,FILTER_VALIDATE_INT,['options'=>['min_range'=>1,'max_range'=>100]])!==false,
        'year' => ctype_digit($value) && $value>=1900 && $value<=2100,
        'date' => (DateTimeImmutable::createFromFormat('!Y-m-d',$value) ?: null)?->format('Y-m-d')===$value && (int)substr($value,0,4)>=1000,
        'email' => filter_var($value,FILTER_VALIDATE_EMAIL)!==false,
        'url' => filter_var($value,FILTER_VALIDATE_URL) && preg_match('~^https?://~i',$value),
        'image','icon','document' => validAsset($value,$type),
        'choice' => in_array($value,$limit,true),
        default => true,
    };
    if (!$valid) throw new DomainException("Check the value for $label.");
    return $value;
}

// Identifiers come only from the fixed catalog. All submitted values are bound.
$key = input('section');
$action = input('action');
$id = filter_var(input('id'),FILTER_VALIDATE_INT);
if (!isset($catalog[$key]) || !in_array($action,['create','update','delete'],true) ||
    $id===false || $id<0 || ($action==='create')!==($id===0)) {
    http_response_code(400);
    exit('Invalid request.');
}
$section = $catalog[$key];
$single = isset($section['single']);
if ($single && ($action!=='update' || $id!==1)) {
    http_response_code(403);
    exit('This section only supports editing.');
}
$url = adminLink($key);
if ($action==='delete') {
    $removed = query("DELETE FROM `$key` WHERE id=?",[$id])->rowCount();
    notice($removed ? 'Deleted successfully.' : 'This item has already been removed.',!$removed);
    redirect($url);
}
if ($id && !query("SELECT id FROM `$key` WHERE id=?",[$id])->fetchColumn()) {
    notice('The record is no longer available.',true);
    redirect($url);
}
$values = [];
$previous = [];
foreach ($section['fields'] as $field=>$spec) $previous[$field]=mb_substr(input($field),0,1800);
$pending = [];
$written = [];
try {
    foreach ($section['fields'] as $field=>$spec) {
        $type = rtrim($spec[1],'?');
        $upload = in_array($type,['image','icon','document'],true) ? uploadedAsset($field,$type,$spec[0]) : null;
        if ($upload) {
            $pending[] = $upload;
            $values[$field] = $upload[1];
        } else {
            $values[$field] = validateField($previous[$field],$spec);
        }
    }
    foreach ([['start_date','end_date'],['issued','expires']] as [$start,$end]) {
        if (!empty($values[$end]) && $values[$start]>$values[$end]) {
            throw new DomainException('The last date must be on or after the first date.');
        }
    }
    foreach ($pending as [$temporary,$relative]) {
        $path = dirname(__DIR__).'/'.$relative;
        $directory = dirname($path);
        if (!is_dir($directory) && !@mkdir($directory,0755,true) && !is_dir($directory)) {
            throw new DomainException('The upload folder is unavailable.');
        }
        if (!move_uploaded_file($temporary,$path)) throw new DomainException('Unable to store your upload.');
        $written[] = $path;
    }
    $columns = array_keys($values);
    if ($id) {
        $assignments = implode(', ',array_map(fn($name)=>"`$name`=?",$columns));
        query("UPDATE `$key` SET $assignments WHERE id=?",[...array_values($values),$id]);
    } else {
        $names = implode('`,`',$columns);
        $marks = implode(',',array_fill(0,count($columns),'?'));
        query("INSERT INTO `$key` (`$names`) VALUES ($marks)",array_values($values));
    }
    notice($id?'Changes saved.':'Added to the portfolio.');
} catch (DomainException|PDOException $error) {
    foreach ($written as $path) @unlink($path);
    if ($error instanceof PDOException) error_log($error->getMessage());
    $_SESSION['old'][$key.'-'.$id] = $previous;
    $message = $error instanceof DomainException ? $error->getMessage() : 'Unable to save. Review the form and try again.';
    if (array_filter($_FILES,fn($file)=>$file['error']!==UPLOAD_ERR_NO_FILE)) $message .= ' Please reselect your uploads.';
    notice($message,true);
    if (!$single) $url .= $id?'?edit='.$id:'?add=1';
}
redirect($url);

