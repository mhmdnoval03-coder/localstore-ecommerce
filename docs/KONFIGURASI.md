# Dokumentasi Konfigurasi

Lingkungan dipilih lewat environment variable `APP_ENV` (nilai: `development`, `testing`, `production`).
Jika tidak diatur, aplikasi memakai `development`. Berkas yang dimuat: `config/config.<lingkungan>.php`.

| Pengaturan | Development | Testing | Production |
|---|---|---|---|
| Berkas | config.development.php | config.testing.php | config.production.php |
| APP_DEBUG | true | true | false |
| Database | db_localstore | db_localstore_test | dari environment variable |
| Kredensial database | bawaan XAMPP lokal | bawaan XAMPP lokal | environment variable DB_USER dan DB_PASS |
| Tujuan | pengembangan di komputer lokal | pengujian dengan data sintetis | server sebenarnya |

## Riwayat perubahan konfigurasi
- Menambah tiga berkas konfigurasi terpisah per lingkungan.
- `bootstrap.php` memilih berkas konfigurasi berdasarkan `APP_ENV`, menggantikan penentu mode lama.
- Production tidak menyimpan kredensial di repository.
- `.gitignore` diperluas untuk file backup, sementara, log, dan kredensial.