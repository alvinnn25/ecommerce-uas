# NovaShop — E-Commerce Sederhana (HTML, CSS/Bootstrap, JS, PHP, MySQL)

## Cara menjalankan (XAMPP)
1. Jalankan **Apache** dan **MySQL** di XAMPP Control Panel.
2. Salin folder `ecommerce` ke `C:\xampp\htdocs\`.
3. Buka `http://localhost/phpmyadmin` → tab **Import** → pilih `database.sql` → Go.
4. Buka `http://localhost/ecommerce/`.

Jika password MySQL root Anda tidak kosong, ubah di `config.php`.
Butuh internet untuk memuat Bootstrap & font dari CDN.

## Struktur
- `index.php` halaman produk · `cart.php` keranjang · `checkout.php` form checkout (simulasi)
- `api/cart.php` endpoint JSON (tambah/ubah/hapus) dipanggil via `fetch()` di `assets/js/app.js`
- `database.sql` tabel `produk(id,nama,harga,gambar)` & `cart(id,produk_id,quantity)`
