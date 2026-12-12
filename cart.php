<?php require_once 'includes/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = $_POST['action'] ?? ''; $id = (int)($_POST['id'] ?? 0);
    if ($a === 'add') { $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + max(1, (int)($_POST['qty'] ?? 1)); }
    if ($a === 'update') {
        foreach (($_POST['qty'] ?? []) as $k => $v) {
            if ((int)$v > 0) $_SESSION['cart'][(int)$k] = (int)$v; else unset($_SESSION['cart'][(int)$k]);
        }
    }
    if (isset($_POST['remove_id'])) { unset($_SESSION['cart'][(int)$_POST['remove_id']]); }
    header('Location: cart.php'); exit;
}
$title = 'Keranjang'; require 'includes/header.php';
[$items, $total] = cart_items(); ?>
<h1 class="h3 mb-3">Keranjang Belanja</h1>
<?php if (!$items): ?><p>Keranjang masih kosong. <a href="index.php">Lihat katalog</a></p><?php else: ?>
<form method="post"><input type="hidden" name="action" value="update">
<table class="table align-middle"><thead><tr><th>Produk</th><th>Harga</th><th style="width:110px">Jumlah</th><th>Subtotal</th><th></th></tr></thead><tbody>
<?php foreach ($items as $i): ?>
<tr><td><?= e($i['name']) ?></td><td><?= rupiah($i['price']) ?></td>
<td><input class="form-control form-control-sm" type="number" min="0" name="qty[<?= (int)$i['id'] ?>]" value="<?= (int)$i['qty'] ?>"></td>
<td><?= rupiah($i['subtotal']) ?></td>
<td><button class="btn btn-sm btn-outline-danger" name="remove_id" value="<?= (int)$i['id'] ?>">Hapus</button></td></tr>
<?php endforeach; ?></tbody>
<tfoot><tr><th colspan="3" class="text-end">Total</th><th colspan="2"><?= rupiah($total) ?></th></tr></tfoot></table>
<button class="btn btn-outline-secondary">Perbarui jumlah</button>
<a class="btn btn-ls" href="checkout.php">Lanjut checkout</a>
</form>
<?php endif; require 'includes/footer.php'; ?>