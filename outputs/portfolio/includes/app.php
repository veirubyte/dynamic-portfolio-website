<?php
declare(strict_types=1);

date_default_timezone_set('Asia/Manila');

set_exception_handler(function (Throwable $error): void {
    error_log($error->getMessage());
    http_response_code(500);
    exit('The portfolio is temporarily unavailable. Check the database connection and the portfolio_db import.');
});

$catalog = require __DIR__.'/catalog.php';

function resolveDbConfig(): array {
    $host = '127.0.0.1';
    $port = 3306;
    $name = 'portfolio_db';
    $user = 'root';
    $pass = '';

    foreach (['PORTFOLIO_DB_URL', 'MYSQL_PUBLIC_URL', 'MYSQL_URL', 'DATABASE_URL'] as $urlVar) {
        $raw = getenv($urlVar);
        if ($raw !== false && trim($raw) !== '') {
            $parts = parse_url(trim($raw));
            if (is_array($parts)) {
                if (!empty($parts['host'])) $host = $parts['host'];
                if (!empty($parts['port'])) $port = (int)$parts['port'];
                if (isset($parts['user'])) $user = rawurldecode($parts['user']);
                if (isset($parts['pass'])) $pass = rawurldecode($parts['pass']);
                if (!empty($parts['path'])) {
                    $trimmed = ltrim($parts['path'], '/');
                    if ($trimmed !== '') $name = $trimmed;
                }
                break;
            }
        }
    }

    foreach (['PORTFOLIO_DB_HOST', 'MYSQLHOST'] as $k) {
        $v = getenv($k);
        if ($v !== false && trim($v) !== '') { $host = trim($v); break; }
    }
    foreach (['PORTFOLIO_DB_PORT', 'MYSQLPORT'] as $k) {
        $v = getenv($k);
        if ($v !== false && trim($v) !== '') { $port = (int)trim($v); break; }
    }
    foreach (['PORTFOLIO_DB_NAME', 'MYSQLDATABASE', 'MYSQL_DATABASE'] as $k) {
        $v = getenv($k);
        if ($v !== false && trim($v) !== '') { $name = trim($v); break; }
    }
    foreach (['PORTFOLIO_DB_USER', 'MYSQLUSER'] as $k) {
        $v = getenv($k);
        if ($v !== false && trim($v) !== '') { $user = trim($v); break; }
    }
    foreach (['PORTFOLIO_DB_PASSWORD', 'MYSQLPASSWORD', 'MYSQL_ROOT_PASSWORD'] as $k) {
        $v = getenv($k);
        if ($v !== false && $v !== '') { $pass = trim($v); break; }
    }

    return [$host, $port, $name, $user, $pass];
}

// Standard XAMPP defaults locally; Railway / Vercel env vars take precedence.
[$dbHost, $dbPort, $dbName, $dbUser, $dbPass] = resolveDbConfig();
$db = new PDO(
    "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4",
    $dbUser,
    $dbPass,
    [
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::MYSQL_ATTR_MULTI_STATEMENTS => false,
    ]
);

final class DbSessionHandler implements SessionHandlerInterface {
    private bool $ready = false;

    public function __construct(private PDO $db) {}

    private function ensureTable(): void {
        if ($this->ready) return;
        $this->db->exec(
            'CREATE TABLE IF NOT EXISTS `sessions` (
                `id` varchar(128) NOT NULL,
                `data` mediumblob NOT NULL,
                `updated_at` int unsigned NOT NULL,
                PRIMARY KEY (`id`),
                KEY `idx_sessions_updated` (`updated_at`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
        );
        $this->ready = true;
    }

    public function open(string $path, string $name): bool {
        $this->ensureTable();
        return true;
    }

    public function close(): bool {
        return true;
    }

    public function read(string $id): string|false {
        $this->ensureTable();
        $stmt = $this->db->prepare('SELECT `data` FROM `sessions` WHERE `id`=?');
        $stmt->execute([$id]);
        $data = $stmt->fetchColumn();
        return is_string($data) ? $data : '';
    }

    public function write(string $id, string $data): bool {
        $this->ensureTable();
        $stmt = $this->db->prepare(
            'INSERT INTO `sessions` (`id`, `data`, `updated_at`) VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE `data`=VALUES(`data`), `updated_at`=VALUES(`updated_at`)'
        );
        return $stmt->execute([$id, $data, time()]);
    }

    public function destroy(string $id): bool {
        $this->ensureTable();
        $stmt = $this->db->prepare('DELETE FROM `sessions` WHERE `id`=?');
        return $stmt->execute([$id]);
    }

    public function gc(int $max_lifetime): int|false {
        $this->ensureTable();
        $stmt = $this->db->prepare('DELETE FROM `sessions` WHERE `updated_at` < ?');
        $stmt->execute([time() - $max_lifetime]);
        return $stmt->rowCount();
    }
}

function useDbStorage(): bool {
    return getenv('VERCEL') !== false
        || getenv('PORTFOLIO_DB_SESSIONS') === '1'
        || getenv('PORTFOLIO_DB_UPLOADS') === '1'
        || getenv('MYSQL_PUBLIC_URL') !== false
        || getenv('MYSQL_URL') !== false;
}

$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https';

ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
session_name('mayon_portfolio');
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => $isHttps,
]);
if (useDbStorage()) {
    session_set_save_handler(new DbSessionHandler($db), true);
}
session_start();
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Cache-Control: no-store');

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function input(string $key, ?array $source = null): string {
    $value = ($source ?? $_POST)[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

function redirect(string $url): never {
    header('Location: '.$url, true, 303);
    exit;
}

function notice(string $message, bool $error = false): void {
    $_SESSION['flash'] = [$message, $error];
}

function flash(): void {
    if (!isset($_SESSION['flash'])) return;
    [$message, $error] = $_SESSION['flash'];
    unset($_SESSION['flash']);
    echo '<div role="status" class="flash '.($error ? 'bad' : 'good').'">'.e($message).'</div>';
}

function token(): string {
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="'.e($_SESSION['csrf']).'">';
}

function verifyPost(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
        exit('Please use the form to submit this action.');
    }
    if (!isset($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], input('csrf'))) {
        http_response_code(403);
        exit('This form has expired. Refresh the page and try again.');
    }
}

function query(string $sql, array $params = []): PDOStatement {
    global $db;
    $statement = $db->prepare($sql);
    $statement->execute($params);
    return $statement;
}

function requireAdmin(): void {
    global $account;
    if (!$account) redirect('login.php');
    if ($account['role'] !== 'admin') redirect('../index.php#top');
}

function adminLink(string $key): string {
    return "manage_{$key}.php";
}

function rows(string $key): array {
    global $catalog;
    if (!isset($catalog[$key])) throw new InvalidArgumentException('Unknown section');
    $sort = match ($key) {
        'experience' => 'start_date DESC, id DESC',
        'certificates' => 'year DESC, id ASC',
        'certifications' => 'issued DESC, id DESC',
        default => 'id ASC',
    };
    return query("SELECT * FROM `{$key}` ORDER BY {$sort}")->fetchAll();
}

function logoutForm(string $prefix = ''): string {
    return '<form action="'.$prefix.'logout.php" method="post">'.token().'<button class="quiet" type="submit">Sign out</button></form>';
}

function mark(): string {
    return '<svg class="mark" viewBox="0 0 58 36" fill="none" stroke="currentColor" stroke-width="1.45" stroke-linejoin="round" aria-hidden="true"><path d="M1 31Q16 26 27 10h4Q40 24 57 31M12 31q11-4 15-14m8 6 10 8M20 31l8-9 4 4"/><path d="M30 0l1 3 3 1-3 1-1 3-1-3-3-1 3-1z" fill="currentColor" stroke="none"/></svg>';
}

function favicon(): string {
    return '<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 32 32\'%3E%3Crect width=\'32\' height=\'32\' rx=\'7\' fill=\'%23132135\'/%3E%3Cpath d=\'M2.5 24.5Q10 21.5 15 13.5h2Q22 21 29.5 24.5M8 24.5q5.5-2.2 7.5-7m4 2.8 5 4.2M11.5 24.5l4-4.5 2.2 2.2\' fill=\'none\' stroke=\'%23e7cda4\' stroke-width=\'1.85\' stroke-linecap=\'round\' stroke-linejoin=\'round\'/%3E%3Cpath d=\'M16 3l1.3 3.6L21 7.9l-3.7 1.3L16 12.8l-1.3-3.6L11 7.9l3.7-1.3z\' fill=\'%23ffe0a9\'/%3E%3C/svg%3E">';
}

function appConfig(string $key, string $default = ''): string {
    static $loaded = null;
    if ($loaded === null) {
        $loaded = [];
        $local = getenv('PORTFOLIO_LOCAL') ?: (getenv('LOCALAPPDATA') ? getenv('LOCALAPPDATA').'/EloretaPortfolio-3A' : '');
        $candidates = array_filter([
            getenv('PORTFOLIO_SECRETS_FILE') ?: '',
            $local !== '' ? "{$local}/credentials.php" : '',
            dirname(__DIR__, 2).'/credentials.local.php',
        ]);
        foreach ($candidates as $file) {
            if ($file !== '' && is_file($file)) {
                if (strtolower(pathinfo($file, PATHINFO_EXTENSION)) === 'json') {
                    $data = googleWebClient($file);
                    if (!$data) continue;
                } else {
                    $data = require $file;
                }
                if (is_array($data)) {
                    $loaded = $data;
                    break;
                }
            }
        }
        // The Google Console JSON can coexist with a PHP file containing SMTP settings.
        if ($local !== '' && empty($loaded['google_client_id']) && empty($loaded['google_client_secret'])
            && !getenv('PORTFOLIO_GOOGLE_CLIENT_ID') && !getenv('PORTFOLIO_GOOGLE_CLIENT_SECRET')) {
            $loaded = array_replace($loaded, googleWebClient("{$local}/google-oauth.json"));
        }
    }
    $envMap = [
        'smtp_host' => 'PORTFOLIO_SMTP_HOST',
        'smtp_port' => 'PORTFOLIO_SMTP_PORT',
        'smtp_user' => 'PORTFOLIO_SMTP_USER',
        'smtp_pass' => 'PORTFOLIO_SMTP_PASS',
        'smtp_from_name' => 'PORTFOLIO_SMTP_FROM_NAME',
        'google_client_id' => 'PORTFOLIO_GOOGLE_CLIENT_ID',
        'google_client_secret' => 'PORTFOLIO_GOOGLE_CLIENT_SECRET',
        'google_redirect_uri' => 'PORTFOLIO_GOOGLE_REDIRECT_URI',
    ];
    if (isset($envMap[$key])) {
        $env = getenv($envMap[$key]);
        if ($env !== false && $env !== '') return trim($env);
    }
    $val = $loaded[$key] ?? null;
    // Resolve private mail settings only on requests that need them.
    if ($key === 'smtp_pass' && $val instanceof Closure) {
        $val = $loaded[$key] = $val();
    }
    return is_string($val) && $val !== '' ? trim($val) : $default;
}

// Read only the web client pair. Endpoints and callback stay under app control.
function googleWebClient(string $file): array {
    if (!is_file($file) || !is_readable($file)) return [];
    $json = file_get_contents($file);
    if ($json === false) return [];
    $web = json_decode($json, true)['web'] ?? null;
    if (!is_array($web) || !is_string($web['client_id'] ?? null)
        || !is_string($web['client_secret'] ?? null)) return [];
    $id = trim($web['client_id']);
    $secret = trim($web['client_secret']);
    if (!str_ends_with($id, '.apps.googleusercontent.com') || $secret === '') return [];
    return ['google_client_id' => $id, 'google_client_secret' => $secret];
}

$account = null;
if (isset($_SESSION['uid'])) {
    $account = query(
        'SELECT id, username, email, google_sub, COALESCE(display_name,username) AS display_name, role, auth_version, email_verified_at, (password IS NOT NULL) AS has_password FROM users WHERE id=? AND auth_version=?',
        [$_SESSION['uid'], $_SESSION['auth_version'] ?? 0]
    )->fetch() ?: null;
    if (!$account) unset($_SESSION['uid'], $_SESSION['auth_version']);
}
