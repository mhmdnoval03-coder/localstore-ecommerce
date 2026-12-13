# Catatan Pengujian LocalStore E-Commerce

Lingkungan uji: development (XAMPP lokal, PHP, MySQL). Alamat: http://localhost/localstore-ecommerce/

| ID | Skenario | Langkah | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|
| TC-01 | Membuka halaman katalog | Buka halaman utama | Katalog tampil tanpa error | Sebelum perbaikan: Fatal error "Undefined constant APP_MODE" di footer.php. Sesudah PR #5: tampil normal, footer menampilkan Lingkungan: development | Gagal, diperbaiki, lulus |
| TC-02 | Total keranjang satu produk | Tambah Brem Madiun x 1 (Rp 15.000) | Total Rp 23.500 (diskon 10% menjadi 13.500, ditambah ongkos kirim 10.000) | Total Rp 23.500 | Lulus |
| TC-03 | Total berubah saat jumlah diubah | Ubah jumlah Brem menjadi 3, klik Perbarui jumlah | Subtotal Rp 45.000, total Rp 50.500 | Subtotal Rp 45.000, total Rp 50.500 | Lulus |
| TC-04 | Checkout mengurangi stok | Checkout pesanan #5 (1 Brem) dan #6 (3 Brem) | Stok Brem 37 menjadi 33, pesanan tercatat, keranjang kosong | Stok 33, pesanan #5 dan #6 berhasil dibuat, keranjang kosong | Lulus |
| TC-05 | Checkout dengan keranjang kosong | Buka checkout.php langsung | Tampil tulisan "Keranjang kosong" | Tampil "Keranjang kosong" | Lulus |

## Bug yang ditemukan dan diperbaiki
- Footer memanggil konstanta APP_MODE dari sistem mode lama sehingga memunculkan Fatal error di setiap halaman. Perbaikan: footer membaca APP_ENV (branch fix-footer-app-mode, Pull Request #5).

## Catatan temuan
- Angka yang diketik pada kolom jumlah baru berlaku setelah tombol Perbarui jumlah diklik.
- Ringkasan total belum menampilkan baris diskon dan ongkos kirim secara terpisah. Tidak diperbaiki pada v1.0.0.