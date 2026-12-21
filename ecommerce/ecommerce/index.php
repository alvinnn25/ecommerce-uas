<?php
$title = 'Beranda'; $page = 'home';
require 'includes/header.php';
$produk = $pdo->query('SELECT * FROM produk ORDER BY id')->fetchAll();
?>
<header class="hero">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-lg-7">
        <span class="eyebrow"><i class="bi bi-stars"></i> Koleksi Terbaru 2026</span>
        <h1>Gadget &amp; gaya hidup <span class="grad">pilihan terbaik</span> untukmu.</h1>
        <p class="lead">Belanja produk berkualitas dengan harga bersahabat. Tambah ke keranjang tanpa reload, checkout dalam hitungan detik.</p>
        <div class="d-flex flex-wrap gap-2">
          <a href="#produk" class="btn btn-brand btn-lg">Belanja Sekarang <i class="bi bi-arrow-right ms-1"></i></a>
          <a href="cart.php" class="btn btn-ghost btn-lg">Lihat Keranjang</a>
        </div>
        <div class="trust">
          <div><i class="bi bi-truck"></i> Gratis ongkir</div>
          <div><i class="bi bi-shield-check"></i> Garansi resmi</div>
          <div><i class="bi bi-arrow-repeat"></i> Retur 7 hari</div>
        </div>
      </div>
      <div class="col-lg-5 d-none d-lg-block">
        <div class="hero-visual">
          <img src="assets/img/smartwatch.jpg" alt="">
          <div class="float-card c1"><i class="bi bi-star-fill"></i> 4.9 <small>Rating</small></div>
          <div class="float-card c2"><i class="bi bi-bag-check-fill"></i> 10rb+ <small>Terjual</small></div>
        </div>
      </div>
    </div>
  </div>
</header>

<main class="container section" id="produk">
  <div class="section-head">
    <div><h2>Produk Unggulan</h2><p class="text-muted mb-0">Pilihan favorit pelanggan minggu ini</p></div>
    <span class="chip"><?= count($produk) ?> produk</span>
  </div>
  <div class="row g-4">
    <?php foreach ($produk as $p): ?>
    <div class="col-12 col-sm-6 col-lg-4">
      <article class="product-card">
        <div class="thumb">
          <img src="<?= htmlspecialchars($p['gambar']) ?>" alt="<?= htmlspecialchars($p['nama']) ?>" loading="lazy">
          <span class="tag">Baru</span>
        </div>
        <div class="body">
          <h3><?= htmlspecialchars($p['nama']) ?></h3>
          <div class="stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i></div>
          <div class="d-flex align-items-center justify-content-between mt-2">
            <div class="price"><?= rupiah($p['harga']) ?></div>
            <button class="btn btn-brand btn-add" data-id="<?= $p['id'] ?>" data-name="<?= htmlspecialchars($p['nama']) ?>">
              <i class="bi bi-bag-plus"></i> Tambah ke Keranjang
            </button>
          </div>
        </div>
      </article>
    </div>
    <?php endforeach; ?>
  </div>
</main>
<?php require 'includes/footer.php'; ?>
