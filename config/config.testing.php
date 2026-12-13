<?php
// Konfigurasi lingkungan TESTING (pengujian dengan data sintetis)
define('APP_NAME', 'LocalStore (Testing)');
define('APP_DEBUG', true);                  // error ditampilkan agar kegagalan uji mudah dilacak
define('DB_HOST', 'localhost');
define('DB_NAME', 'db_localstore_test');    // database terpisah agar data uji tidak bercampur
define('DB_USER', 'root');
define('DB_PASS', '');                      // bawaan XAMPP lokal, bukan kredensial asli