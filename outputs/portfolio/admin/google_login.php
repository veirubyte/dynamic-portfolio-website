<?php
declare(strict_types=1);
require dirname(__DIR__).'/includes/app.php';
require dirname(__DIR__).'/includes/auth.php';

if ($account) {
    redirect($account['role'] === 'admin' ? 'dashboard.php' : PORTFOLIO_INTRO);
}

if (!googleConfigured()) {
    notice('Google Sign-In is not configured yet. Add your Google OAuth Client ID and Secret in credentials.', true);
    redirect('login.php');
}

if (!function_exists('curl_init')) {
    notice('Google Sign-In requires the PHP cURL extension to be enabled.', true);
    redirect('login.php');
}

$verifier = rtrim(strtr(base64_encode(random_bytes(32)), '+/', '-_'), '=');
$challenge = rtrim(strtr(base64_encode(hash('sha256', $verifier, true)), '+/', '-_'), '=');
$state = bin2hex(random_bytes(24));
$redirectUri = googleRedirectUri();

$_SESSION['oauth_google'] = [
    'state' => $state,
    'verifier' => $verifier,
    'redirect' => $redirectUri,
    'ts' => time(),
];

$params = [
    'client_id' => appConfig('google_client_id'),
    'redirect_uri' => $redirectUri,
    'response_type' => 'code',
    'scope' => 'openid email profile',
    'state' => $state,
    'code_challenge' => $challenge,
    'code_challenge_method' => 'S256',
    'prompt' => 'select_account',
];

header('Location: https://accounts.google.com/o/oauth2/v2/auth?'.http_build_query($params, '', '&', PHP_QUERY_RFC3986), true, 302);
exit;
