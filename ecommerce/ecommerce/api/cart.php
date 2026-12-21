<?php
// Endpoint JSON untuk operasi keranjang (dipanggil via fetch dari JavaScript)
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');

$action = $_POST['action'] ?? '';
$id  = (int)($_POST['id'] ?? 0);

try {
    switch ($action) {
        case 'add':
            $cek = $pdo->prepare('SELECT id FROM produk WHERE id = ?');
            $cek->execute([$id]);
            if (!$cek->fetch()) throw new Exception('Produk tidak ditemukan');
            $row = $pdo->prepare('SELECT id FROM cart WHERE produk_id = ?');
            $row->execute([$id]);
            if ($r = $row->fetch()) {
                $pdo->prepare('UPDATE cart SET quantity = quantity + 1 WHERE id = ?')->execute([$r['id']]);
            } else {
                $pdo->prepare('INSERT INTO cart (produk_id, quantity) VALUES (?, 1)')->execute([$id]);
            }
            break;
        case 'update': // $id = cart.id
            $qty = max(0, (int)($_POST['qty'] ?? 1));
            if ($qty === 0) $pdo->prepare('DELETE FROM cart WHERE id = ?')->execute([$id]);
            else $pdo->prepare('UPDATE cart SET quantity = ? WHERE id = ?')->execute([min($qty, 99), $id]);
            break;
        case 'remove':
            $pdo->prepare('DELETE FROM cart WHERE id = ?')->execute([$id]);
            break;
        default:
            throw new Exception('Aksi tidak valid');
    }
    $total = (int)$pdo->query('SELECT COALESCE(SUM(c.quantity * p.harga),0) FROM cart c JOIN produk p ON p.id = c.produk_id')->fetchColumn();
    echo json_encode(['ok' => true, 'count' => cart_count($pdo), 'total' => $total, 'total_fmt' => rupiah($total)]);
} catch (Throwable $e) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => $e->getMessage()]);
}
