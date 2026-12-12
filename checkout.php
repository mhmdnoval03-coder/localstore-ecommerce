<?php require_once 'includes/bootstrap.php';
[$items, $total] = cart_items();
$title = 'Checkout'; require 'includes/header.php'; ?>
<h1 class="h3 mb-3">Checkout (simulasi)</h1>
<?php if (!$items): ?>
<p>Keranjang kosong. <a href="index.php">Lihat katalog</a></p>
<?php else: ?>
<p>Total pembayaran: <b><?= rupiah($total) ?></b></p>
<form method="post" style="max-width:480px">
  <div class="mb-3"><label class="form-label">Nama</label><input class="form-control" name="name" required></div>
  <div class="mb-3"><label class="form-label">Alamat</label><textarea class="form-control" name="address" required></textarea></div>
  <button class="btn btn-ls">Buat pesanan</button>
</form>
<?php endif; require 'includes/footer.php'; ?>
