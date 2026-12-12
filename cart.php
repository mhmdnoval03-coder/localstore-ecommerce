<?php require_once 'includes/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = $_POST['action'] ?? ''; $id = (int)($_POST['id'] ?? 0);
    if ($a === 'add') { $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + max(1, (int)($_POST['qty'] ?? 1)); }
    header('Location: cart.php'); exit;
}
$title = 'Keranjang'; require 'includes/header.php';
[$items, $total] = cart_items(); ?>
<h1 class="h3 mb-3">Keranjang Belanja</h1>
<?php if (!$items): ?><p>Keranjang masih kosong. <a href="index.php">Lihat katalog</a></p><?php else: ?>
<table class="table align-middle"><thead><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th></tr></thead><tbody>
<?php foreach ($items as $i): ?>
<tr><td><?= e($i['name']) ?></td><td><?= rupiah($i['price']) ?></td><td><?= (int)$i['qty'] ?></td><td><?= rupiah($i['subtotal']) ?></td></tr>
<?php endforeach; ?></tbody>
<tfoot><tr><th colspan="3" class="text-end">Total</th><th><?= rupiah($total) ?></th></tr></tfoot></table>
<?php endif; require 'includes/footer.php'; ?>