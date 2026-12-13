<?php
// Konfigurasi lingkungan PRODUCTION (server sebenarnya)
// Kredensial TIDAK ditulis di file ini, dibaca dari environment variable server.
define('APP_NAME', 'LocalStore');
define('APP_DEBUG', false);                              // sembunyikan error teknis dari pengguna
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'db_localstore');
define('DB_USER', getenv('DB_USER') ?: 'localstore_app');
define('DB_PASS', getenv('DB_PASS') ?: '');              // diisi lewat environment variable DB_PASS