<?php $title = 'Katalog'; require 'includes/header.php';
$st = db()->query('SELECT * FROM products ORDER BY id');
$rows = $st->fetchAll(); ?>
<div id="katalog" class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <h2 class="sec-title">Semua produk</h2>
</div>
<div class="row g-3">
<?php foreach ($rows as $p): $v = product_visual($p['id']); ?>
  <div class="col-6 col-md-4 col-lg-3"><div class="card produk h-100">
    <a href="product.php?id=<?= (int)$p['id'] ?>" class="text-decoration-none"><div class="thumb <?= $v['tone'] ?>"><?= $v['icon'] ?></div></a>
    <div class="card-body d-flex flex-column">
      <div class="nama"><?= e($p['name']) ?></div>
      <div class="stok <?= $p['stock'] < 15 ? 'tipis' : '' ?> mb-2"><?= $p['stock'] < 15 ? 'Stok tinggal ' . (int)$p['stock'] : 'Stok tersedia' ?></div>
      <div class="harga mb-3"><?= rupiah($p['price']) ?></div>
      <div class="d-flex gap-2 mt-auto">
        <a class="btn btn-sm btn-nila flex-fill" href="product.php?id=<?= (int)$p['id'] ?>">Detail</a>
      </div>
    </div>
  </div></div>
<?php endforeach; if (!$rows) echo '<p>Belum ada produk.</p>'; ?>
</div>
<?php require 'includes/footer.php'; ?>