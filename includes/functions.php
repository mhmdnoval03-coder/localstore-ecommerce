<?php
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function rupiah($n) { return 'Rp ' . number_format((int)$n, 0, ',', '.'); }

// Tampilan visual produk (emoji + warna) tanpa perlu file gambar
function product_visual($id) {
    $icons = ['🍶', '🥜', '🍘', '🌶️', '🍯', '🐝', '☕', '👘'];
    $i = ((int)$id - 1) % count($icons);
    return ['icon' => $icons[$i < 0 ? 0 : $i], 'tone' => 'tone' . ($i < 0 ? 0 : $i % 4)];
}