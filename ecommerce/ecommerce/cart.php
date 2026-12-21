<?php
$title = 'Keranjang'; $page = 'cart';
require 'includes/header.php';
$items = $pdo->query('SELECT c.id, c.quantity, p.nama, p.harga, p.gambar FROM cart c JOIN produk p ON p.id = c.produk_id ORDER BY c.id')->fetchAll();
$total = 0; foreach ($items as $i) $total += $i['harga'] * $i['quantity'];
?>
<main class="container section">
  <div class="section-head"><div><h2>Keranjang Belanja</h2><p class="text-muted mb-0">Periksa kembali pesananmu sebelum checkout</p></div></div>

  <div id="emptyState" class="empty-state" <?= $items ? 'hidden' : '' ?>>
    <i class="bi bi-bag-x"></i>
    <h4>Keranjangmu masih kosong</h4>
    <p class="text-muted">Yuk, temukan produk favoritmu.</p>
    <a href="index.php" class="btn btn-brand">Mulai Belanja</a>
  </div>

  <div class="row g-4" id="cartWrap" <?= $items ? '' : 'hidden' ?>>
    <div class="col-lg-8">
      <div class="panel p-0">
        <?php foreach ($items as $i): ?>
        <div class="cart-item" data-id="<?= $i['id'] ?>" data-price="<?= $i['harga'] ?>">
          <img src="<?= htmlspecialchars($i['gambar']) ?>" alt="">
          <div class="info">
            <h5><?= htmlspecialchars($i['nama']) ?></h5>
            <div class="text-muted small"><?= rupiah($i['harga']) ?> / item</div>
            <button class="btn-link-danger btn-remove"><i class="bi bi-trash3"></i> Hapus</button>
          </div>
          <div class="qty">
            <button class="btn-qty" data-d="-1"><i class="bi bi-dash"></i></button>
            <input type="number" min="1" max="99" value="<?= $i['quantity'] ?>" class="qty-input" aria-label="Jumlah">
            <button class="btn-qty" data-d="1"><i class="bi bi-plus"></i></button>
          </div>
          <div class="subtotal"><?= rupiah($i['harga'] * $i['quantity']) ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="panel sticky-panel">
        <h5 class="mb-3">Ringkasan Pesanan</h5>
        <div class="sum-row"><span>Subtotal</span><span id="sumSub"><?= rupiah($total) ?></span></div>
        <div class="sum-row"><span>Ongkos kirim</span><span class="text-success">Gratis</span></div>
        <hr>
        <div class="sum-row total"><span>Total</span><span id="sumTotal"><?= rupiah($total) ?></span></div>
        <a href="checkout.php" class="btn btn-brand w-100 btn-lg mt-3">Checkout <i class="bi bi-arrow-right ms-1"></i></a>
        <a href="index.php" class="btn btn-ghost w-100 mt-2">Lanjut Belanja</a>
      </div>
    </div>
  </div>
</main>
<?php require 'includes/footer.php'; ?>
