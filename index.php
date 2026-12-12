<?php $title = 'Katalog'; require 'includes/header.php';
$q = trim($_GET['q'] ?? '');
$st = db()->prepare('SELECT * FROM products WHERE name LIKE ? ORDER BY id');
$st->execute(['%' . $q . '%']);
$rows = $st->fetchAll(); ?>
<?php if ($q === ''): ?>
<section class="hero">
  <h1>Produk UMKM Madiun, langsung dari tangan perajinnya</h1>
  <p>Brem, bumbu pecel, kopi, madu, hingga batik cap. Pilih produk dan coba alur belanja simulasi.</p>
  <a href="#katalog" class="btn btn-ls">Mulai belanja</a>
</section>
<?php endif; ?>
<div id="katalog" class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <h2 class="sec-title"><?= $q === '' ? 'Semua produk' : 'Hasil pencarian: ' . e($q) ?></h2>
  <form class="d-flex gap-2"><input class="form-control" name="q" placeholder="Cari produk" value="<?= e($q) ?>" aria-label="Cari produk"><button class="btn btn-nila">Cari</button></form>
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
        <form method="post" action="cart.php" class="flex-fill"><input type="hidden" name="action" value="add"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><input type="hidden" name="qty" value="1"><button class="btn btn-sm btn-ls w-100">+ Keranjang</button></form>
      </div>
    </div>
  </div></div>
<?php endforeach; if (!$rows) echo '<p>Produk tidak ditemukan. Coba kata kunci lain.</p>'; ?>
</div>
<?php require 'includes/footer.php'; ?>