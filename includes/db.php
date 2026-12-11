<?php
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_NAME', getenv('DB_NAME') ?: 'instagram_clone');
define('DB_PORT', (int) (getenv('DB_PORT') ?: 3306));

// Resolve the application root whether it is deployed at / or in /server/.
$scriptDirectory = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
$scriptDirectory = preg_replace('~/pages$~', '', $scriptDirectory);
$appBasePath = rtrim($scriptDirectory, '/');
if (!defined('APP_BASE_PATH')) {
    define('APP_BASE_PATH', $appBasePath);
}

function appUrl(string $path = ''): string
{
    return APP_BASE_PATH . '/' . ltrim($path, '/');
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $exception) {
    error_log('Database connection failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('Layanan database tidak tersedia. Periksa konfigurasi server.');
}
