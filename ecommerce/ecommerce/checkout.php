<?php
$title = 'Checkout'; $page = 'cart';
require 'includes/header.php';

$items = $pdo->query('SELECT c.id, c.quantity, p.nama, p.harga, p.gambar FROM cart c JOIN produk p ON p.id = c.produk_id ORDER BY c.id')->fetchAll();
$total = 0; foreach ($items as $i) $total += $i['harga'] * $i['quantity'];

$errors = []; $done = null;
$nama = trim($_POST['nama'] ?? ''); $alamat = trim($_POST['alamat'] ?? ''); $hp = trim($_POST['hp'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$items) $errors[] = 'Keranjang kosong.';
    if (mb_strlen($nama) < 3) $errors[] = 'Nama minimal 3 karakter.';
    if (!preg_match('/^[0-9+\-\s]{8,16}$/', $hp)) $errors[] = 'Nomor HP tidak valid.';
    if (mb_strlen($alamat) < 10) $errors[] = 'Alamat minimal 10 karakter.';
    if (!$errors) {
        // Simulasi pembelian: simpan ringkasan lalu kosongkan keranjang (tanpa pembayaran nyata)
        $done = ['no' => 'NS-' . date('ymd') . '-' . random_int(1000, 9999), 'nama' => $nama, 'alamat' => $alamat, 'total' => $total, 'items' => $items];
        $pdo->exec('DELETE FROM cart');
    }
}
?>
<main class="container section">
<?php if ($done): ?>
  <div class="success-box">
    <div class="check"><i class="bi bi-check-lg"></i></div>
    <h2>Pesanan Berhasil!</h2>
    <p class="text-muted">Terima kasih, <strong><?= htmlspecialchars($done['nama']) ?></strong>. Pesananmu sedang kami proses.</p>
    <div class="panel text-start my-4">
      <div class="sum-row"><span>No. Pesanan</span><strong><?= $done['no'] ?></strong></div>
      <div class="sum-row"><span>Dikirim ke</span><span class="text-end"><?= nl2br(htmlspecialchars($done['alamat'])) ?></span></div>
      <hr>
      <?php foreach ($done['items'] as $i): ?>
        <div class="sum-row"><span><?= htmlspecialchars($i['nama']) ?> × <?= $i['quantity'] ?></span><span><?= rupiah($i['harga'] * $i['quantity']) ?></span></div>
      <?php endforeach; ?>
      <hr>
      <div class="sum-row total"><span>Total</span><span><?= rupiah($done['total']) ?></span></div>
    </div>
    <p class="small text-muted">* Ini simulasi, tidak ada pembayaran nyata.</p>
    <a href="index.php" class="btn btn-brand btn-lg">Kembali ke Beranda</a>
  </div>

<?php elseif (!$items): ?>
  <div class="empty-state">
    <i class="bi bi-bag-x"></i><h4>Tidak ada yang bisa di-checkout</h4>
    <p class="text-muted">Tambahkan produk ke keranjang terlebih dahulu.</p>
    <a href="index.php" class="btn btn-brand">Mulai Belanja</a>
  </div>

<?php else: ?>
  <div class="section-head"><div><h2>Checkout</h2><p class="text-muted mb-0">Lengkapi data pengiriman</p></div></div>
  <div class="steps mb-4"><span class="done">1 Keranjang</span><span class="now">2 Data Pengiriman</span><span>3 Konfirmasi</span></div>
  <div class="row g-4">
    <div class="col-lg-7">
      <form method="post" class="panel needs-validation" novalidate>
        <h5 class="mb-3">Data Pembeli</h5>
        <?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0 ps-3"><?php foreach ($errors as $e) echo '<li>' . htmlspecialchars($e) . '</li>'; ?></ul></div><?php endif; ?>
        <div class="mb-3">
          <label class="form-label">Nama Lengkap</label>
          <input type="text" name="nama" class="form-control form-control-lg" value="<?= htmlspecialchars($nama) ?>" required minlength="3" placeholder="Nama sesuai identitas">
        </div>
        <div class="mb-3">
          <label class="form-label">Nomor HP</label>
          <input type="tel" name="hp" class="form-control form-control-lg" value="<?= htmlspecialchars($hp) ?>" required placeholder="08xxxxxxxxxx">
        </div>
        <div class="mb-3">
          <label class="form-label">Alamat Lengkap</label>
          <textarea name="alamat" rows="4" class="form-control form-control-lg" required minlength="10" placeholder="Jalan, nomor, kota, kode pos"><?= htmlspecialchars($alamat) ?></textarea>
        </div>
        <div class="pay-note"><i class="bi bi-info-circle"></i> Mode simulasi: tidak ada pembayaran nyata.</div>
        <button class="btn btn-brand btn-lg w-100 mt-3" type="submit"><i class="bi bi-check2-circle me-1"></i> Konfirmasi Pembelian</button>
      </form>
    </div>
    <div class="col-lg-5">
      <div class="panel sticky-panel">
        <h5 class="mb-3">Ringkasan</h5>
        <?php foreach ($items as $i): ?>
        <div class="mini-item">
          <img src="<?= htmlspecialchars($i['gambar']) ?>" alt="">
          <div class="flex-grow-1"><div class="fw-semibold"><?= htmlspecialchars($i['nama']) ?></div><small class="text-muted"><?= $i['quantity'] ?> × <?= rupiah($i['harga']) ?></small></div>
          <div class="fw-semibold"><?= rupiah($i['harga'] * $i['quantity']) ?></div>
        </div>
        <?php endforeach; ?>
        <hr>
        <div class="sum-row"><span>Ongkos kirim</span><span class="text-success">Gratis</span></div>
        <div class="sum-row total"><span>Total</span><span><?= rupiah($total) ?></span></div>
      </div>
    </div>
  </div>
<?php endif; ?>
</main>
<?php require 'includes/footer.php'; ?>
