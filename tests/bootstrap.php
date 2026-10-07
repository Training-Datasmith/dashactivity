<?php

error_reporting(E_ALL);
date_default_timezone_set('UTC');

set_error_handler(function ($severity, $message, $file, $line) {
    if (!(error_reporting() & $severity)) {
        return false;
    }

    throw new ErrorException($message, 0, $severity, $file, $line);
});

define('_PS_VERSION_', '1.7.7.0');
define('_DB_PREFIX_', 'ps_');
define('_PS_USE_SQL_SLAVE_', false);
define('_PS_JS_DIR_', '/js/');

$root = dirname(__DIR__);

require_once $root . '/tests/support/PrestaShopShim.php';

$host = getenv('DASHACTIVITY_DB_HOST') ? getenv('DASHACTIVITY_DB_HOST') : '127.0.0.1';
$dbName = getenv('DASHACTIVITY_DB_NAME') ? getenv('DASHACTIVITY_DB_NAME') : 'dashactivity_test';
$user = getenv('DASHACTIVITY_DB_USER') ? getenv('DASHACTIVITY_DB_USER') : 'dash';
$pass = getenv('DASHACTIVITY_DB_PASS') ? getenv('DASHACTIVITY_DB_PASS') : 'dash';

$dsn = 'mysql:host=' . $host . ';dbname=' . $dbName . ';charset=utf8';

try {
    $pdoMaster = new PDO($dsn, $user, $pass, array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
} catch (PDOException $e) {
    fwrite(STDERR, "Database connection failed: " . $e->getMessage() . PHP_EOL);
    exit(1);
}

$pdoSlave = new PDO($dsn, $user, $pass, array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
$pdoMaster->exec("SET time_zone = '+00:00'");
$pdoSlave->exec("SET time_zone = '+00:00'");

$schema = file_get_contents($root . '/tests/schema.sql');
foreach (array_filter(array_map('trim', explode(';', $schema))) as $statement) {
    if ($statement !== '') {
        $pdoMaster->exec($statement);
    }
}

$masterDb = new TestDb($pdoMaster);
$slaveDb = new TestDb($pdoSlave);
Db::setInstances($masterDb, $slaveDb);
$GLOBALS['masterDb'] = $masterDb;
$GLOBALS['slaveDb'] = $slaveDb;

require_once $root . '/tests/DashactivityTestCase.php';
