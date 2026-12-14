<?php
declare(strict_types=1);
require __DIR__.'/includes/app.php';
verifyPost();
header('Content-Type: application/json');
if (!$account) {
    http_response_code(401);
    exit(json_encode(['message'=>'Sign in to save projects.']));
}
$id = filter_var(input('id'), FILTER_VALIDATE_INT);
if (!$id || !query('SELECT id FROM projects WHERE id=?',[$id])->fetchColumn()) {
    http_response_code(404);
    exit(json_encode(['message'=>'This project is no longer available.']));
}
$params = [$account['id'], $id];
$removed = query('DELETE FROM saved_projects WHERE user_id=? AND project_id=?',$params)->rowCount();
if (!$removed) query('INSERT INTO saved_projects (user_id,project_id) VALUES (?,?)',$params);
$count = query('SELECT COUNT(*) FROM saved_projects WHERE user_id=?',[$account['id']])->fetchColumn();
echo json_encode(['saved'=>!$removed, 'count'=>$count]);

