<?php
// checkout.php
header('Content-Type: application/json');
require_once 'config/db.php';

// Memastikan request bertipe POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Metode request tidak diizinkan.']);
    exit;
}

// Mengambil dan sanitasi input form
$productId = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
$customerName = isset($_POST['customer_name']) ? trim(htmlspecialchars($_POST['customer_name'])) : '';
$customerPhone = isset($_POST['customer_phone']) ? trim(htmlspecialchars($_POST['customer_phone'])) : '';
$customerAddress = isset($_POST['customer_address']) ? trim(htmlspecialchars($_POST['customer_address'])) : '';
$selectedSize = isset($_POST['selected_size']) ? trim(htmlspecialchars($_POST['selected_size'])) : '';
$notes = isset($_POST['notes']) ? trim(htmlspecialchars($_POST['notes'])) : '-';

// Validasi input wajib
if (empty($productId) || empty($customerName) || empty($customerPhone) || empty($customerAddress) || empty($selectedSize)) {
    echo json_encode(['success' => false, 'error' => 'Semua kolom bertanda bintang (*) wajib diisi.']);
    exit;
}

try {
    // 1. Ambil detail produk untuk nama dan harga (untuk pesan WA & validasi)
    $stmtProduct = $pdo->prepare("SELECT name, brand, price FROM products WHERE id = :id LIMIT 1");
    $stmtProduct->execute(['id' => $productId]);
    $product = $stmtProduct->fetch();

    if (!$product) {
        echo json_encode(['success' => false, 'error' => 'Produk tidak ditemukan di database.']);
        exit;
    }

    // 2. Simpan pesanan ke tabel `orders`
    $sqlInsert = "INSERT INTO orders (product_id, customer_name, customer_phone, customer_address, selected_size, notes, status) 
                  VALUES (:product_id, :customer_name, :customer_phone, :customer_address, :selected_size, :notes, 'pending')";
    
    $stmtInsert = $pdo->prepare($sqlInsert);
    $stmtInsert->execute([
        'product_id'       => $productId,
        'customer_name'    => $customerName,
        'customer_phone'   => $customerPhone,
        'customer_address' => $customerAddress,
        'selected_size'    => $selectedSize,
        'notes'            => $notes
    ]);

    $orderId = $pdo->lastInsertId();

    // 3. Format pesan WhatsApp untuk dikirimkan ke Admin
    $formattedPrice = formatRupiah($product['price']);
    $waMessage = "Halo Admin " . STORE_NAME . ",\n\nSaya ingin memesan sepatu dengan rincian berikut:\n";
    $waMessage .= "--------------------------------------\n";
    $waMessage .= "📦 Produk: " . $product['name'] . "\n";
    $waMessage .= "🏷️ Brand: " . $product['brand'] . "\n";
    $waMessage .= "👟 Ukuran (EU): " . $selectedSize . "\n";
    $waMessage .= "💰 Harga: " . $formattedPrice . "\n";
    $waMessage .= "--------------------------------------\n";
    $waMessage .= "👤 Nama Pemesan: " . $customerName . "\n";
    $waMessage .= "📞 No. WhatsApp: " . $customerPhone . "\n";
    $waMessage .= "📍 Alamat Lengkap: " . $customerAddress . "\n";
    $waMessage .= "📝 Catatan: " . $notes . "\n\n";
    $waMessage .= "Mohon bantu proses pesanan ini ya Kak. Terima kasih!";

    // Encode text pesan untuk URL WhatsApp
    $encodedText = urlencode($waMessage);
    
    // Gunakan global variable STORE_WA_NUMBER yang didefinisikan di config/db.php
    $waUrl = "https://wa.me/" . STORE_WA_NUMBER . "?text=" . $encodedText;

    // Mengembalikan response sukses ke Ajax
    echo json_encode([
        'success'          => true,
        'order_id'         => $orderId,
        'customer_name'    => $customerName,
        'customer_phone'   => $customerPhone,
        'customer_address' => $customerAddress,
        'product_name'     => $product['name'],
        'selected_size'    => $selectedSize,
        'wa_url'           => $waUrl
    ]);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'Gagal menyimpan pesanan ke database: ' . $e->getMessage()]);
}
?>
