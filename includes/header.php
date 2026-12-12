<?php require_once __DIR__ . '/bootstrap.php'; $base = $base ?? ''; ?>
<!doctype html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'LocalStore') ?> - LocalStore</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="<?= $base ?>assets/css/style.css" rel="stylesheet">
</head><body>
<nav class="navbar navbar-expand-md navbar-dark ls-nav"><div class="container">
  <a class="navbar-brand" href="<?= $base ?>index.php">Local<span>Store</span></a>
  <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#m"><span class="navbar-toggler-icon"></span></button>
  <div class="collapse navbar-collapse" id="m"><ul class="navbar-nav ms-auto">
    <li class="nav-item"><a class="nav-link" href="<?= $base ?>index.php">Katalog</a></li>
    <li class="nav-item"><a class="nav-link" href="<?= $base ?>cart.php">Keranjang <span class="badge-cart"><?= cart_count() ?></span></a></li>
  </ul></div></div></nav>
<main class="container py-4">