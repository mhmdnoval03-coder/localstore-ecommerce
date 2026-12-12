<?php
// Dimuat di semua halaman: session, konfigurasi per lingkungan, error handling, fungsi bantu
session_start();

// Lingkungan aktif: development | testing | production (default: development)
$env = getenv('APP_ENV') ?: 'development';
if (!in_array($env, ['development', 'testing', 'production'], true)) {
    $env = 'development';
}
define('APP_ENV', $env);

require_once __DIR__ . '/../config/config.' . APP_ENV . '.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

error_reporting(E_ALL);

if (APP_DEBUG) {
    // Development dan Testing: error teknis ditampilkan untuk membantu debugging
    ini_set('display_errors', '1');
} else {
    // Production: error disembunyikan dari pengguna dan hanya dicatat ke log server
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    set_exception_handler(function ($ex) {
        error_log($ex->getMessage() . ' @ ' . $ex->getFile() . ':' . $ex->getLine());
        http_response_code(500);
        echo '<h3>Terjadi kesalahan pada server.</h3><p>Silakan coba lagi nanti.</p>';
    });
}