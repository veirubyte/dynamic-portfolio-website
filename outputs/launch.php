<?php
declare(strict_types=1);
// Windows launcher for an isolated copy of the submitted MySQL database.
if (PHP_SAPI !== 'cli') exit;

const SQL_BIN = 'C:/xampp/mysql/bin/';
const SQL_PORT = 19382;
const WEB_PORT = 18579;
const LOCAL_URL = 'http://127.0.0.1:18579/';

chdir(__DIR__);
$base = getenv('PORTFOLIO_LOCAL') ?: getenv('LOCALAPPDATA').'/EloretaPortfolio-3A';
if (!is_dir($base) && !mkdir($base,0700,true)) exit(1);
$data = $base.'/database';
$sessionDir = $base.'/sessions';
$log = $base.'/server.log';
if (!is_dir($sessionDir)) mkdir($sessionDir,0700,true);

function startLocal(array $command, string $input = 'NUL') {
    global $log;
    $child = proc_open($command, [
        0=>['file',$input,'r'], 1=>['file',$log,'a'], 2=>['file',$log,'a']
    ],$pipes);
    if (!is_resource($child)) throw new RuntimeException('Unable to start '.basename($command[0]));
    return $child;
}

function openSite(): void {
    echo 'Open '.LOCAL_URL.PHP_EOL;
    if (!getenv('PORTFOLIO_HEADLESS')) {
        pclose(popen('start "" "'.LOCAL_URL.'"','r'));
    }
}

function isReady(): bool {
    $context = stream_context_create(['http'=>['timeout'=>2]]);
    $html = @file_get_contents(LOCAL_URL,false,$context);
    return $html!==false && str_contains($html,'class="tiles"') && str_contains($html,'assets/scene.js');
}

$handle = fopen($base.'/running.lock','c');
if (!flock($handle, LOCK_EX|LOCK_NB)) {
    if (isReady()) openSite();
    else echo "The portfolio is already starting. Check the other window.\n";
    exit;
}

$server = $web = $database = null;
$failed = false;
try {
    foreach ([WEB_PORT,SQL_PORT] as $port) {
        $probe = @stream_socket_server('tcp://127.0.0.1:'.$port);
        if (!$probe) throw new RuntimeException("Port $port is busy. Check for another copy or use README.txt.");
        fclose($probe);
    }
    $keyFile = $base.'/local.key';
    if (!file_exists($keyFile)) file_put_contents($keyFile,bin2hex(random_bytes(20)),LOCK_EX);
    $secret = trim(file_get_contents($keyFile));
    if (!preg_match('/^[0-9a-f]{40}$/D',$secret)) throw new RuntimeException('The local configuration is invalid.');
    if (!file_exists($data.'/my.ini')) {
        echo "Creating a private MariaDB database for this portfolio...\n";
        $setup = startLocal([SQL_BIN.'mysql_install_db.exe','--datadir='.$data,'--port='.SQL_PORT,'--password='.$secret,'--silent']);
        if (proc_close($setup)!==0) throw new RuntimeException('Database initialization failed.');
    }
    $server = startLocal([SQL_BIN.'mysqld.exe','--defaults-file='.$data.'/my.ini','--bind-address=127.0.0.1','--console']);
    for ($attempt=0;$attempt<50;$attempt++) {
        usleep(300000);
        if (!proc_get_status($server)['running']) break;
        try {
            $database = new PDO('mysql:host=127.0.0.1;port='.SQL_PORT.';charset=utf8mb4','root',$secret,
                [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES=>false]);
            break;
        } catch (PDOException $error) { /* Wait for MariaDB to finish starting. */ }
    }
    if (!$database) throw new RuntimeException('Unable to start the local database.');
    if (!file_exists($base.'/imported')) {
        putenv('MYSQL_PWD='.$secret);
        $import = startLocal([SQL_BIN.'mysql.exe','--no-defaults','--host=127.0.0.1','--port='.SQL_PORT,'--user=root','--default-character-set=utf8mb4'],__DIR__.'/portfolio_db.sql');
        putenv('MYSQL_PWD');
        if (proc_close($import)!==0) throw new RuntimeException('Database import failed. Check the local log.');
        file_put_contents($base.'/imported','1');
    }
    // Upgrade existing local accounts without importing over their saved projects.
    $database->exec(file_get_contents(__DIR__.'/recovery-migration.sql'));
    $userPassword = hash('sha256','portfolio'.$secret);
    // MariaDB 10.4 needs client-side binding for account DDL.
    $database->setAttribute(PDO::ATTR_EMULATE_PREPARES,true);
    $database->prepare("CREATE USER IF NOT EXISTS 'portfolio_app'@'localhost' IDENTIFIED BY ?")->execute([$userPassword]);
    $database->exec("GRANT SELECT, INSERT, UPDATE, DELETE ON portfolio_db.* TO 'portfolio_app'@'localhost'");
    putenv('PORTFOLIO_DB_USER=portfolio_app');
    putenv('PORTFOLIO_DB_PASSWORD='.$userPassword);
    putenv('PORTFOLIO_DB_PORT='.SQL_PORT);
    $web = startLocal([PHP_BINARY,'-d','display_errors=0','-d','session.save_path='.$sessionDir,'-S','127.0.0.1:'.WEB_PORT,'-t',__DIR__.'/portfolio']);
    for ($attempt=0;$attempt<15;$attempt++) {
        usleep(250000);
        if (isReady()) break;
    }
    if ($attempt===15) throw new RuntimeException('The website could not start.');
    openSite();
    echo "Keep this window open. Press Enter here to stop both servers.\n";
    if (getenv('PORTFOLIO_HEADLESS')) {
        while (!file_exists($base.'/stop') && proc_get_status($web)['running']) sleep(1);
        if (file_exists($base.'/stop')) unlink($base.'/stop');
    } else {
        fgets(STDIN);
    }
} catch (Throwable $error) {
    $failed=true;
    echo $error->getMessage().PHP_EOL.'Log: '.$log.PHP_EOL;
} finally {
    if ($web) { proc_terminate($web); proc_close($web); }
    if ($database) {
        try { $database->exec('SHUTDOWN'); } catch (PDOException $error) { /* The connection closes at shutdown. */ }
    } elseif ($server) proc_terminate($server);
    if ($server) proc_close($server);
}
exit($failed ? 1 : 0);

