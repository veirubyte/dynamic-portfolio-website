<?php
declare(strict_types=1);
require dirname(__DIR__).'/includes/app.php';
verifyPost();
$_SESSION = [];
setcookie(session_name(), '', time()-3600, '/', '', session_get_cookie_params()['secure'], true);
session_destroy();
redirect('login.php');

