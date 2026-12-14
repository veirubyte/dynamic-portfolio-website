<?php
declare(strict_types=1);
require dirname(__DIR__).'/includes/app.php';
require dirname(__DIR__).'/includes/auth.php';

function googleHttpJson(string $url, ?array $postFields = null, ?string $bearerToken = null): array {
    $ch = curl_init($url);
    if (!$ch) throw new RuntimeException('Unable to initialize HTTP client.');
    $headers = ['Accept: application/json'];
    if ($bearerToken !== null) {
        $headers[] = 'Authorization: Bearer '.$bearerToken;
    }
    $options = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
        CURLOPT_HTTPHEADER => $headers,
    ];
    if ($postFields !== null) {
        $options[CURLOPT_POST] = true;
        $options[CURLOPT_POSTFIELDS] = http_build_query($postFields, '', '&', PHP_QUERY_RFC3986);
    }
    curl_setopt_array($ch, $options);
    $raw = curl_exec($ch);
    $status = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    $err = curl_error($ch);
    curl_close($ch);

    if ($raw === false) throw new RuntimeException('Google request failed: '.$err);
    $json = json_decode($raw, true);
    if (!is_array($json) || $status < 200 || $status >= 300) {
        $msg = is_array($json) ? ($json['error_description'] ?? $json['error'] ?? "HTTP $status") : "HTTP $status";
        throw new RuntimeException('Google authentication rejected: '.$msg);
    }
    return $json;
}

$oauth = $_SESSION['oauth_google'] ?? null;
unset($_SESSION['oauth_google']);

if (!empty($_GET['error'])) {
    notice('Google sign-in was cancelled.', true);
    redirect('login.php');
}

$state = input('state', $_GET);
$code = input('code', $_GET);
if (!is_array($oauth) || empty($oauth['state']) || empty($oauth['verifier']) || (time() - (int)($oauth['ts'] ?? 0)) > 600 || !hash_equals($oauth['state'], $state) || $code === '') {
    notice('Your Google sign-in session expired. Please try again.', true);
    redirect('login.php');
}

if (!googleConfigured()) {
    notice('Google Sign-In configuration is missing.', true);
    redirect('login.php');
}

try {
    $tokens = googleHttpJson('https://oauth2.googleapis.com/token', [
        'code' => $code,
        'client_id' => appConfig('google_client_id'),
        'client_secret' => appConfig('google_client_secret'),
        'redirect_uri' => $oauth['redirect'],
        'grant_type' => 'authorization_code',
        'code_verifier' => $oauth['verifier'],
    ]);

    $accessToken = is_string($tokens['access_token'] ?? null) ? $tokens['access_token'] : '';
    if ($accessToken === '') throw new RuntimeException('Missing access token from Google.');

    $profile = googleHttpJson('https://openidconnect.googleapis.com/v1/userinfo', null, $accessToken);
    $sub = is_string($profile['sub'] ?? null) ? trim($profile['sub']) : '';
    $email = is_string($profile['email'] ?? null) ? mb_strtolower(trim($profile['email'])) : '';
    $emailVerified = ($profile['email_verified'] ?? false) === true;
    $displayName = is_string($profile['name'] ?? null) ? trim(preg_replace('/[[:cntrl:]]/u', '', $profile['name'])) : '';

    if ($sub === '' || !$emailVerified || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new DomainException('A verified Google email address is required.');
    }
    $displayName = mb_substr($displayName !== '' ? $displayName : explode('@', $email)[0], 0, 80);

    $user = query('SELECT id, username, role, auth_version FROM users WHERE google_sub=?', [$sub])->fetch();
    if (!$user) {
        $byEmail = query('SELECT id, username, google_sub, role, auth_version, display_name, email_verified_at FROM users WHERE email=?', [$email])->fetch();
        if ($byEmail) {
            if ($byEmail['google_sub'] !== null && $byEmail['google_sub'] !== $sub) {
                throw new DomainException('That email is already linked to a different Google account.');
            }
            query(
                'UPDATE users SET google_sub=?, email_verified_at=COALESCE(email_verified_at, NOW()), display_name=COALESCE(display_name, ?) WHERE id=?',
                [$sub, $displayName, $byEmail['id']]
            );
            $user = $byEmail;
        }
    }

    if ($user) {
        signInUser((int)$user['id'], (int)$user['auth_version'], $user['role']);
        notice('Signed in with Google.');
        redirect($user['role'] === 'admin' ? 'dashboard.php' : PORTFOLIO_INTRO);
    }

    $username = uniqueGoogleUsername($email, $displayName);
    query(
        'INSERT INTO users (username, email, google_sub, password, display_name, role, email_verified_at) VALUES (?, ?, ?, NULL, ?, ?, NOW())',
        [$username, $email, $sub, $displayName, 'user']
    );
    $newId = (int)$db->lastInsertId();
    signInUser($newId, 0, 'user');
    notice('Account verified and created with Google.');
    redirect(PORTFOLIO_INTRO);
} catch (Throwable $error) {
    error_log('Google OAuth callback error: '.$error->getMessage());
    notice($error instanceof DomainException ? $error->getMessage() : 'Unable to complete Google sign-in. Try again.', true);
    redirect('login.php');
}
