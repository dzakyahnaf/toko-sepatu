<?php
// get-product.php
header('Content-Type: application/json');
require_once 'config/db.php';

// Memastikan parameter ID produk dikirimkan
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo json_encode(['error' => 'ID produk tidak ditentukan.']);
    exit;
}

$productId = intval($_GET['id']);

try {
    // Mengambil data produk dengan prepared statement PDO
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id LIMIT 1");
    $stmt->execute(['id' => $productId]);
    $product = $stmt->fetch();

    if ($product) {
        // Mengembalikan detail produk dalam JSON
        echo json_encode($product);
    } else {
        echo json_encode(['error' => 'Produk tidak ditemukan.']);
    }
} catch (PDOException $e) {
    echo json_encode(['error' => 'Kesalahan database: ' . $e->getMessage()]);
}
?>
