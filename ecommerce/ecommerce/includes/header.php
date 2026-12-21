<?php require_once __DIR__ . '/../config.php'; $count = cart_count($pdo); $page = $page ?? ''; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($title ?? 'AvnShop') ?> — AvnShop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-glass sticky-top">
  <div class="container">
    <a class="navbar-brand brand" href="index.php"><span class="brand-mark"><i class="bi bi-lightning-charge-fill"></i></span><span class="brand-text">Avn<span>Shop</span></span></a>
    <div class="d-flex align-items-center gap-2 ms-auto">
      <a href="index.php" class="nav-link-pill <?= $page==='home'?'active':'' ?>">Produk</a>
      <a href="cart.php" class="btn btn-cart <?= $page==='cart'?'active':'' ?>">
        <i class="bi bi-bag"></i><span class="d-none d-sm-inline ms-2">Keranjang</span>
        <span class="cart-badge" id="cartBadge" <?= $count? '' : 'hidden' ?>><?= $count ?></span>
      </a>
    </div>
  </div>
</nav>
<div class="toast-container position-fixed bottom-0 end-0 p-3">
  <div id="appToast" class="toast align-items-center border-0" role="alert">
    <div class="d-flex"><div class="toast-body" id="toastMsg"></div>
    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div>
  </div>
</div>
