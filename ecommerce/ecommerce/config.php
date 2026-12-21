<?php
// Konfigurasi koneksi database (default XAMPP: user root, tanpa password)
$DB_HOST = 'localhost';
$DB_NAME = 'ecommerce_db';
$DB_USER = 'root';
$DB_PASS = '';

try {
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    die('Koneksi database gagal. Pastikan MySQL aktif & database.sql sudah di-import. <br><small>' . htmlspecialchars($e->getMessage()) . '</small>');
}

function rupiah(int $n): string { return 'Rp ' . number_format($n, 0, ',', '.'); }
function cart_count(PDO $pdo): int {
    return (int)$pdo->query('SELECT COALESCE(SUM(quantity),0) FROM cart')->fetchColumn();
}
