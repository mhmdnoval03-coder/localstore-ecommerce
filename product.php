<?php $title = 'Detail Produk'; require 'includes/header.php';
$st = db()->prepare('SELECT * FROM products WHERE id = ?');
$st->execute([(int)($_GET['id'] ?? 0)]);
$p = $st->fetch();
if (!$p) { echo '<p>Produk tidak ditemukan. <a href="index.php">Kembali ke katalog</a></p>'; require 'includes/footer.php'; exit; }
$v = product_visual($p['id']); ?>
<nav class="breadcrumb small"><a href="index.php">Katalog</a>&nbsp;/&nbsp;<?= e($p['name']) ?></nav>
<div class="row g-4"><div class="col-md-5"><div class="thumb thumb-lg <?= $v['tone'] ?>"><?= $v['icon'] ?></div></div>
<div class="col-md-7"><div class="panel">
  <h1 class="h3 fw-bold"><?= e($p['name']) ?></h1>
  <div class="harga h3 my-2"><?= rupiah($p['price']) ?></div>
  <p class="text-secondary"><?= e($p['description']) ?></p>
  <p class="stok <?= $p['stock'] < 15 ? 'tipis' : '' ?>">Stok: <?= (int)$p['stock'] ?> tersedia</p>
</div></div></div>
<?php require 'includes/footer.php'; ?>