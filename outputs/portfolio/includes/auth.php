<?php
declare(strict_types=1);

const OTP_TTL_MINUTES = 15;
const OTP_COOLDOWN_SECONDS = 60;
const OTP_MAX_ATTEMPTS = 5;
const PORTFOLIO_INTRO = '../index.php#top';

function generateSixDigitCode(): string {
    return str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
}

function googleConfigured(): bool {
    return appConfig('google_client_id') !== '' && appConfig('google_client_secret') !== '';
}

function googleRedirectUri(): string {
    $custom = appConfig('google_redirect_uri');
    if ($custom !== '') return $custom;
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https';
    $scheme = $https ? 'https' : 'http';
    $rawHost = (string)($_SERVER['HTTP_X_FORWARDED_HOST'] ?? $_SERVER['HTTP_HOST'] ?? '127.0.0.1:18579');
    $host = trim(explode(',', $rawHost)[0]);
    $dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/admin/google_login.php')), '/');
    return "{$scheme}://{$host}{$dir}/google_callback.php";
}

function otpCooldownRemaining(string $purpose, string $email): int {
    $seconds = query(
        'SELECT GREATEST(0, ? - TIMESTAMPDIFF(SECOND, created_at, NOW())) FROM auth_codes WHERE purpose=? AND target_email=? AND consumed_at IS NULL ORDER BY id DESC LIMIT 1',
        [OTP_COOLDOWN_SECONDS, $purpose, $email]
    )->fetchColumn();
    return $seconds === false ? 0 : (int)$seconds;
}

function issueAuthCode(string $purpose, string $email, ?int $userId = null, ?array $payload = null): string {
    $email = mb_strtolower(trim($email));
    $wait = otpCooldownRemaining($purpose, $email);
    if ($wait > 0) {
        throw new DomainException("Please wait $wait seconds before requesting another 6-digit code.");
    }
    $code = generateSixDigitCode();
    $hash = hash('sha256', $code);
    query('UPDATE auth_codes SET consumed_at=NOW() WHERE purpose=? AND target_email=? AND consumed_at IS NULL', [$purpose, $email]);
    query(
        'INSERT INTO auth_codes (purpose, target_email, user_id, code_hash, payload_json, expires_at) VALUES (?, ?, ?, ?, ?, DATE_ADD(NOW(), INTERVAL ? MINUTE))',
        [$purpose, $email, $userId, $hash, $payload !== null ? json_encode($payload, JSON_THROW_ON_ERROR) : null, OTP_TTL_MINUTES]
    );
    return $code;
}

function consumeLatestPendingCode(string $purpose, string $email): void {
    query(
        'UPDATE auth_codes SET consumed_at=NOW() WHERE purpose=? AND target_email=? AND consumed_at IS NULL',
        [$purpose, mb_strtolower(trim($email))]
    );
}

function verifyAuthCode(string $purpose, string $email, string $submittedCode): ?array {
    $email = mb_strtolower(trim($email));
    $cleanCode = preg_replace('/\s+/', '', $submittedCode);
    if (!preg_match('/^\d{6}$/', $cleanCode)) return null;

    $row = query(
        'SELECT * FROM auth_codes WHERE purpose=? AND target_email=? AND consumed_at IS NULL AND expires_at > NOW() ORDER BY id DESC LIMIT 1',
        [$purpose, $email]
    )->fetch();
    if (!$row) return null;

    if (!hash_equals($row['code_hash'], hash('sha256', $cleanCode))) {
        $nextAttempts = (int)$row['attempts'] + 1;
        if ($nextAttempts >= OTP_MAX_ATTEMPTS) {
            query('UPDATE auth_codes SET attempts=?, consumed_at=NOW() WHERE id=?', [$nextAttempts, $row['id']]);
        } else {
            query('UPDATE auth_codes SET attempts=? WHERE id=?', [$nextAttempts, $row['id']]);
        }
        return null;
    }

    $consumed = query(
        'UPDATE auth_codes SET consumed_at=NOW() WHERE id=? AND consumed_at IS NULL',
        [$row['id']]
    )->rowCount();
    return $consumed === 1 ? $row : null;
}

function uniqueGoogleUsername(string $email, string $name): string {
    $seed = explode('@', $email)[0] ?: $name ?: 'member';
    $base = preg_replace('/[^a-zA-Z0-9_.-]+/', '_', strtolower($seed));
    $base = trim($base, '._-');
    if (strlen($base) < 3) $base = str_pad($base, 3, '0');
    $base = substr($base, 0, 32);

    $candidate = $base;
    for ($i = 0; $i < 20; $i++) {
        if (!query('SELECT 1 FROM users WHERE username=?', [$candidate])->fetchColumn()) {
            return $candidate;
        }
        $candidate = substr($base, 0, 28).'_'.random_int(100, 999);
    }
    return 'user_'.bin2hex(random_bytes(4));
}

function signInUser(int $id, int $authVersion, string $role): void {
    session_regenerate_id(true);
    $_SESSION = ['uid' => $id, 'auth_version' => $authVersion];
}
