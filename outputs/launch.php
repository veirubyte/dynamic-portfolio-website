<?php
declare(strict_types=1);
// Windows launcher for an isolated copy of the submitted MySQL database.
if (PHP_SAPI !== 'cli') exit;

const SQL_BIN = 'C:/xampp/mysql/bin/';
const SQL_PORT = 19382;
const WEB_PORT = 18579;
const LOCAL_URL = 'http://127.0.0.1:18579/';

chdir(__DIR__);
$localAppData = getenv('LOCALAPPDATA') ?: sys_get_temp_dir();
$base = getenv('PORTFOLIO_LOCAL') ?: "{$localAppData}/EloretaPortfolio-3A";
if (!is_dir($base) && !mkdir($base, 0700, true)) exit(1);
$data = "{$base}/database";
$sessionDir = "{$base}/sessions";
$log = "{$base}/server.log";
if (!is_dir($sessionDir) && !mkdir($sessionDir, 0700, true)) exit(1);

function startLocal(array $command, string $input = 'NUL') {
    global $log;
    $child = proc_open($command, [
        0 => ['file', $input, 'r'], 1 => ['file', $log, 'a'], 2 => ['file', $log, 'a'],
    ], $pipes);
    if (!is_resource($child)) throw new RuntimeException('Unable to start '.basename($command[0]));
    return $child;
}

function openSite(): void {
    echo 'Open '.LOCAL_URL.PHP_EOL;
    if (!getenv('PORTFOLIO_HEADLESS')) {
        pclose(popen('start "" "'.LOCAL_URL.'"', 'r'));
    }
}

function isReady(): bool {
    $context = stream_context_create(['http' => ['timeout' => 2]]);
    $html = @file_get_contents(LOCAL_URL, false, $context);
    return $html !== false && str_contains($html, 'class="tiles"') && str_contains($html, 'assets/scene.js');
}

$handle = fopen("{$base}/running.lock", 'c');
if ($handle === false) throw new RuntimeException('Unable to open launcher lock file.');
if (!flock($handle, LOCK_EX | LOCK_NB)) {
    if (isReady()) openSite();
    else echo "The portfolio is already starting. Check the other window.\n";
    exit;
}

$migrationSql = <<<'SQL'
ALTER TABLE portfolio_db.users
    MODIFY COLUMN password VARCHAR(255) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS display_name VARCHAR(80) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS email VARCHAR(255) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS google_sub VARCHAR(64) CHARACTER SET ascii COLLATE ascii_bin DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS email_verified_at TIMESTAMP NULL DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS recovery_hash CHAR(64) CHARACTER SET ascii COLLATE ascii_bin DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS auth_version INT UNSIGNED NOT NULL DEFAULT 0,
    ADD UNIQUE INDEX IF NOT EXISTS email (email),
    ADD UNIQUE INDEX IF NOT EXISTS google_sub (google_sub);
ALTER TABLE portfolio_db.services
    ADD COLUMN IF NOT EXISTS preview VARCHAR(850) DEFAULT NULL;
CREATE TABLE IF NOT EXISTS portfolio_db.auth_codes (
    id INT NOT NULL AUTO_INCREMENT,
    purpose ENUM('register','reset') NOT NULL,
    target_email VARCHAR(255) NOT NULL,
    user_id INT DEFAULT NULL,
    code_hash CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    payload_json TEXT DEFAULT NULL,
    attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
    expires_at DATETIME NOT NULL,
    consumed_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_auth_lookup (purpose, target_email, expires_at),
    KEY fk_auth_user (user_id),
    CONSTRAINT fk_auth_user FOREIGN KEY (user_id) REFERENCES portfolio_db.users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS portfolio_db.itec311_entries (
    id INT NOT NULL AUTO_INCREMENT,
    term ENUM('Finals','Midterms') NOT NULL DEFAULT 'Finals',
    slug VARCHAR(80) NOT NULL,
    title VARCHAR(160) NOT NULL,
    posted VARCHAR(40) NOT NULL,
    due VARCHAR(80) DEFAULT NULL,
    kind VARCHAR(40) NOT NULL DEFAULT 'Activity',
    pdf VARCHAR(850) DEFAULT NULL,
    css_code MEDIUMTEXT DEFAULT NULL,
    item_kind VARCHAR(24) NOT NULL DEFAULT 'Problem',
    item_unit VARCHAR(24) NOT NULL DEFAULT 'problems',
    sort_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY slug (slug),
    KEY idx_term_sort (term, sort_order, id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS portfolio_db.itec311_items (
    id INT NOT NULL AUTO_INCREMENT,
    entry_id INT NOT NULL,
    item_number INT DEFAULT NULL,
    label VARCHAR(160) NOT NULL,
    problem TEXT NOT NULL,
    source_code MEDIUMTEXT NOT NULL,
    output_text MEDIUMTEXT DEFAULT NULL,
    image_path VARCHAR(850) DEFAULT NULL,
    images_json TEXT DEFAULT NULL,
    note TEXT DEFAULT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    PRIMARY KEY (id),
    KEY idx_entry_sort (entry_id, sort_order, id),
    CONSTRAINT fk_itec_entry FOREIGN KEY (entry_id) REFERENCES portfolio_db.itec311_entries (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL;

$server = $web = $database = null;
$failed = false;
try {
    foreach ([WEB_PORT, SQL_PORT] as $port) {
        $probe = @stream_socket_server("tcp://127.0.0.1:{$port}");
        if (!$probe) throw new RuntimeException("Port {$port} is busy. Check for another copy or use README.txt.");
        fclose($probe);
    }
    $keyFile = "{$base}/local.key";
    if (!file_exists($keyFile)) file_put_contents($keyFile, bin2hex(random_bytes(20)), LOCK_EX);
    $keyContents = file_get_contents($keyFile);
    $secret = $keyContents !== false ? trim($keyContents) : '';
    if (!preg_match('/^[0-9a-f]{40}$/D', $secret)) throw new RuntimeException('The local configuration is invalid.');
    if (!file_exists("{$data}/my.ini")) {
        echo "Creating a private MariaDB database for this portfolio...\n";
        $setup = startLocal([
            SQL_BIN.'mysql_install_db.exe',
            "--datadir={$data}",
            '--port='.SQL_PORT,
            "--password={$secret}",
            '--silent',
        ]);
        if (proc_close($setup) !== 0) throw new RuntimeException('Database initialization failed.');
    }
    $server = startLocal([
        SQL_BIN.'mysqld.exe',
        "--defaults-file={$data}/my.ini",
        '--bind-address=127.0.0.1',
        '--console',
    ]);
    for ($attempt = 0; $attempt < 50; $attempt++) {
        usleep(300000);
        if (!proc_get_status($server)['running']) break;
        try {
            $database = new PDO(
                'mysql:host=127.0.0.1;port='.SQL_PORT.';charset=utf8mb4',
                'root',
                $secret,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES => false]
            );
            break;
        } catch (PDOException $error) { /* Wait for MariaDB to finish starting. */ }
    }
    if (!$database) throw new RuntimeException('Unable to start the local database.');
    if (!file_exists("{$base}/imported")) {
        $sqlDump = __DIR__.'/portfolio_db.sql';
        if (!is_file($sqlDump)) throw new RuntimeException('Missing portfolio_db.sql dump.');
        putenv("MYSQL_PWD={$secret}");
        $import = startLocal([
            SQL_BIN.'mysql.exe',
            '--no-defaults',
            '--host=127.0.0.1',
            '--port='.SQL_PORT,
            '--user=root',
            '--default-character-set=utf8mb4',
        ], $sqlDump);
        putenv('MYSQL_PWD');
        if (proc_close($import) !== 0) throw new RuntimeException('Database import failed. Check the local log.');
        file_put_contents("{$base}/imported", '1');
    }
    // Upgrade existing local databases in place without importing over saved data.
    $database->exec($migrationSql);
    $userPassword = hash('sha256', "portfolio{$secret}");
    // MariaDB 10.4 needs client-side binding for account DDL.
    $database->setAttribute(PDO::ATTR_EMULATE_PREPARES, true);
    $database->prepare("CREATE USER IF NOT EXISTS 'portfolio_app'@'localhost' IDENTIFIED BY ?")->execute([$userPassword]);
    $database->exec("GRANT SELECT, INSERT, UPDATE, DELETE ON portfolio_db.* TO 'portfolio_app'@'localhost'");
    putenv('PORTFOLIO_DB_USER=portfolio_app');
    putenv("PORTFOLIO_DB_PASSWORD={$userPassword}");
    putenv('PORTFOLIO_DB_PORT='.SQL_PORT);
    $web = startLocal([
        PHP_BINARY,
        '-d', 'display_errors=0',
        '-d', "session.save_path={$sessionDir}",
        '-S', '127.0.0.1:'.WEB_PORT,
        '-t', __DIR__.'/portfolio',
    ]);
    $ready = false;
    for ($attempt = 0; $attempt < 15; $attempt++) {
        usleep(250000);
        if (!proc_get_status($web)['running']) break;
        if (isReady()) {
            $ready = true;
            break;
        }
    }
    if (!$ready) throw new RuntimeException('The website could not start.');
    openSite();
    echo "Keep this window open. Press Enter here to stop both servers.\n";
    $stopFile = "{$base}/stop";
    if (getenv('PORTFOLIO_HEADLESS')) {
        while (!file_exists($stopFile) && proc_get_status($web)['running']) sleep(1);
        if (file_exists($stopFile)) unlink($stopFile);
    } else {
        fgets(STDIN);
    }
} catch (Throwable $error) {
    $failed = true;
    echo $error->getMessage().PHP_EOL."Log: {$log}".PHP_EOL;
} finally {
    if ($web) { proc_terminate($web); proc_close($web); }
    if ($database) {
        try { $database->exec('SHUTDOWN'); } catch (PDOException $error) { /* The connection closes at shutdown. */ }
    } elseif ($server) proc_terminate($server);
    if ($server) proc_close($server);
}
exit($failed ? 1 : 0);
