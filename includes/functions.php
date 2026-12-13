<?php
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function rupiah($n) { return 'Rp ' . number_format((int)$n, 0, ',', '.'); }

// Fungsi keranjang belanja (disimpan di session)
function cart_count() { return array_sum($_SESSION['cart'] ?? []); }
function cart_items() {
    $items = []; $total = 0;
    foreach (($_SESSION['cart'] ?? []) as $id => $qty) {
        $st = db()->prepare('SELECT * FROM products WHERE id = ?');
        $st->execute([(int)$id]);
        if ($p = $st->fetch()) {
            $p['qty'] = $qty; $p['subtotal'] = $p['price'] * $qty;
            $total += $p['subtotal']; $items[] = $p;
        }
    }
    $total = (int) round($total * 0.9); // diskon 10% dari subtotal
    return [$items, $items ? $total + 100000 : 0]; // ditambah ongkos kirim tetap Rp 10.000
}

// Tampilan visual produk (emoji + warna) tanpa perlu file gambar
function product_visual($id) {
    $icons = ['🍶', '🥜', '🍘', '🌶️', '🍯', '🐝', '☕', '👘'];
    $i = ((int)$id - 1) % count($icons);
    return ['icon' => $icons[$i < 0 ? 0 : $i], 'tone' => 'tone' . ($i < 0 ? 0 : $i % 4)];
}