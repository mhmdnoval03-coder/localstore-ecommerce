<?php require_once 'includes/bootstrap.php';
[$items, $total] = cart_items(); $done = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $items) {
    $pdo = db(); $pdo->beginTransaction();
    $pdo->prepare('INSERT INTO orders (customer_name, address, total) VALUES (?,?,?)')
        ->execute([trim($_POST['name']), trim($_POST['address']), $total]);
    $oid = $pdo->lastInsertId();
    foreach ($items as $i) {
        $pdo->prepare('INSERT INTO order_items (order_id, product_id, product_name, price, qty) VALUES (?,?,?,?,?)')
            ->execute([$oid, $i['id'], $i['name'], $i['price'], $i['qty']]);
        $pdo->prepare('UPDATE products SET stock = GREATEST(stock - ?, 0) WHERE id = ?')->execute([$i['qty'], $i['id']]);
    }
    $pdo->commit(); unset($_SESSION['cart']); $done = $oid;
}
$title = 'Checkout'; require 'includes/header.php'; ?>
<h1 class="h3 mb-3">Checkout (simulasi)</h1>
<?php if ($done): ?>
  <div class="alert alert-success">Pesanan #<?= (int)$done ?> berhasil dibuat. Ini hanya simulasi, tidak ada pembayaran.</div>
  <a class="btn btn-ls" href="index.php">Belanja lagi</a>
<?php elseif (!$items): ?><p>Keranjang kosong. <a href="index.php">Lihat katalog</a></p>
<?php else: ?>
<p>Total pembayaran: <b><?= rupiah($total) ?></b></p>
<form method="post" style="max-width:480px">
  <div class="mb-3"><label class="form-label">Nama</label><input class="form-control" name="name" required></div>
  <div class="mb-3"><label class="form-label">Alamat</label><textarea class="form-control" name="address" required></textarea></div>
  <button class="btn btn-ls">Buat pesanan</button></form>
<?php endif; require 'includes/footer.php'; ?>