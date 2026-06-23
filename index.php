<?php
// index.php
require_once 'config/db.php';

// 1. Ambil data kategori untuk filter
try {
    $stmtCats = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
    $categories = $stmtCats->fetchAll();
} catch (PDOException $e) {
    $categories = [];
}

// 2. Ambil semua produk untuk katalog utama
try {
    $stmtProds = $pdo->query("SELECT * FROM products ORDER BY id DESC");
    $products = $stmtProds->fetchAll();
} catch (PDOException $e) {
    $products = [];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo STORE_NAME; ?> - Toko Sepatu Premium & Authentic</title>
    <!-- CSS Utama -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <!-- Banner Promosi -->
    <div class="promo-banner">
        🔥 GRATIS ONGKIR SE-INDONESIA * / JAMINAN 100% AUTHENTIC ATAU UANG KEMBALI 🔥
    </div>

    <!-- Header Navigation -->
    <header>
        <div class="header-container">
            <a href="index.php" class="logo">
                <?php
                // Pisahkan nama toko untuk aksen warna
                $nameParts = explode(' ', STORE_NAME);
                if (count($nameParts) > 1) {
                    echo $nameParts[0] . ' <span>' . implode(' ', array_slice($nameParts, 1)) . '</span>';
                } else {
                    echo STORE_NAME;
                }
                ?>
            </a>
            <nav>
                <ul class="nav-links">
                    <li><a href="index.php" class="active">Katalog</a></li>
                    <li><a href="#katalog">Koleksi</a></li>
                    <li><a href="#tentang-kami">Tentang Kami</a></li>
                </ul>
            </nav>
            <div class="header-actions">
                <a href="admin/login.php" class="admin-link">Panel Admin</a>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-text">
            <h1>Temukan Sepatu <span>Impianmu</span> Disini</h1>
            <p>Penyedia sneaker paling terpercaya dan terlengkap. 100% Original, amanah, dan terjamin untuk melengkapi kebutuhan streetwear Anda.</p>
            <a href="#katalog" class="hero-btn">Jelajahi Koleksi</a>
        </div>
        <div class="hero-image-wrapper">
            <div class="hero-image-bg"></div>
            <!-- Menggunakan asset gambar premium yang telah digenerate -->
            <img src="assets/images/hero_sneaker.png" alt="Featured Sneaker" class="hero-image" onerror="this.src='https://placehold.co/500x350/121212/ffffff?text=Premium+Sneaker'">
        </div>
    </section>

    <!-- Katalog Section -->
    <section class="store-section" id="katalog">
        <div class="section-header">
            <div class="section-title">
                <h2>Katalog Produk</h2>
                <p>Telusuri koleksi rilisan terbaru dari brand favoritmu</p>
            </div>
        </div>

        <!-- Control Bar: Search & Filter Kategori -->
        <div class="control-bar">
            <!-- Filter Kategori (Brand) -->
            <div class="filter-categories">
                <button class="filter-btn active" data-filter="ALL">Semua Brand</button>
                <?php foreach ($categories as $cat): ?>
                    <button class="filter-btn" data-filter="<?php echo htmlspecialchars($cat['name']); ?>">
                        <?php echo htmlspecialchars($cat['name']); ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <!-- Pencarian Instan -->
            <div class="search-box">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input type="text" id="search-input" placeholder="Cari nama sneaker atau brand...">
            </div>
        </div>

        <!-- Product Grid -->
        <div class="product-grid" id="product-grid-container">
            <?php if (count($products) > 0): ?>
                <?php foreach ($products as $product): ?>
                    <div class="product-card" 
                         data-id="<?php echo $product['id']; ?>" 
                         data-name="<?php echo htmlspecialchars($product['name']); ?>" 
                         data-brand="<?php echo htmlspecialchars($product['brand']); ?>">
                        
                        <div class="product-image-container">
                            <span class="product-brand-tag"><?php echo htmlspecialchars($product['brand']); ?></span>
                            <img src="assets/images/<?php echo htmlspecialchars($product['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>"
                                 onerror="this.src='https://placehold.co/400x300/121212/ffffff?text=<?php echo urlencode($product['name']); ?>'">
                        </div>
                        
                        <div class="product-info">
                            <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                            <div class="product-sizes-badge">Pilihan Size: <?php echo htmlspecialchars($product['sizes']); ?></div>
                            
                            <div class="product-footer">
                                <div class="product-price"><?php echo formatRupiah($product['price']); ?></div>
                                <button type="button" class="product-btn open-detail-btn">Lihat Detail</button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-products" id="no-products-message">
                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="8" y1="12" x2="16" y2="12"></line>
                    </svg>
                    <p>Maaf, saat ini belum ada produk sepatu yang tersedia.</p>
                </div>
            <?php endif; ?>

            <!-- Elemen pesan kosong jika hasil pencarian tidak ada -->
            <div class="no-products" id="no-products-message" style="display: none;">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="8" y1="12" x2="16" y2="12"></line>
                </svg>
                <p>Tidak ada sepatu yang cocok dengan pencarian Anda.</p>
            </div>
        </div>
    </section>

    <!-- Tentang Kami Section -->
    <section class="store-section" id="tentang-kami" style="border-top: 1px solid var(--border-color); padding-top: 60px;">
        <div style="max-width: 800px; margin: 0 auto; text-align: center;">
            <h2 style="font-family: var(--font-heading); text-transform: uppercase; font-size: 2.2rem; margin-bottom: 16px;">TENTANG <?php echo strtoupper(STORE_NAME); ?></h2>
            <p style="color: var(--text-secondary); margin-bottom: 24px;">
                Kami adalah platform retail & consignment sneaker authentic terpercaya di Indonesia. Setiap produk yang masuk melewati tahap pengecekan keaslian (legit check) yang sangat ketat untuk menjamin kepuasan dan kepercayaan pelanggan. Kami percaya bahwa kualitas adalah prioritas utama.
            </p>
            <div style="display: flex; justify-content: center; gap: 40px; flex-wrap: wrap; margin-top: 40px;">
                <div>
                    <h3 style="color: var(--accent); font-size: 1.8rem; font-family: var(--font-heading);">100% Original</h3>
                    <p style="font-size: 0.85rem; color: var(--text-muted);">Jaminan Uang Kembali</p>
                </div>
                <div>
                    <h3 style="color: var(--accent); font-size: 1.8rem; font-family: var(--font-heading);">Fast Response</h3>
                    <p style="font-size: 0.85rem; color: var(--text-muted);">Admin Ramah & Siap Membantu</p>
                </div>
                <div>
                    <h3 style="color: var(--accent); font-size: 1.8rem; font-family: var(--font-heading);">Banyak Pilihan</h3>
                    <p style="font-size: 0.85rem; color: var(--text-muted);">Katalog Terupdate</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <p>&copy; <?php echo date('Y'); ?> <span class="footer-accent"><?php echo STORE_NAME; ?></span>. All Rights Reserved.</p>
        <p style="font-size: 0.75rem;">Jl. Kebon Jeruk No. 88, Jakarta Barat | Hubungi via WA: +<?php echo STORE_WA_NUMBER; ?></p>
    </footer>

    <!-- ================= MODALS ================= -->

    <!-- 1. Modal Detail Produk -->
    <div class="modal-overlay" id="detail-modal">
        <div class="modal-container">
            <button type="button" class="modal-close-btn" aria-label="Tutup">&times;</button>
            <div class="modal-content-detail" id="modal-content-detail-target">
                <!-- Data dimasukkan secara dinamis via JavaScript/AJAX -->
            </div>
        </div>
    </div>

    <!-- 2. Modal Form Checkout -->
    <div class="modal-overlay" id="checkout-modal">
        <div class="modal-container" style="max-width: 550px;">
            <button type="button" class="modal-close-btn" aria-label="Tutup">&times;</button>
            <div class="checkout-form-container">
                <h3>Form Pemesanan</h3>
                <p class="subtitle">Silakan isi formulir di bawah ini untuk memesan produk.</p>
                
                <!-- Ringkasan Produk Terpilih -->
                <div class="checkout-summary-bar">
                    <img id="checkout-summary-img" class="checkout-summary-img" src="" alt="Sneaker Summary">
                    <div class="checkout-summary-details">
                        <h4 id="checkout-summary-title">Nama Sepatu</h4>
                        <p id="checkout-summary-meta">Detail Size & Harga</p>
                    </div>
                </div>

                <!-- Form Inputs -->
                <form id="form-checkout">
                    <!-- Hidden Inputs -->
                    <input type="hidden" name="product_id" id="checkout-product-id">
                    <input type="hidden" name="selected_size" id="checkout-size">

                    <div class="form-group">
                        <label for="customer_name">Nama Lengkap Anda *</label>
                        <input type="text" name="customer_name" id="customer_name" required placeholder="Contoh: Budi Santoso">
                    </div>

                    <div class="form-group">
                        <label for="customer_phone">Nomor WhatsApp Aktif *</label>
                        <input type="tel" name="customer_phone" id="customer_phone" required placeholder="Contoh: 081234567890">
                    </div>

                    <div class="form-group">
                        <label for="customer_address">Alamat Pengiriman Lengkap *</label>
                        <textarea name="customer_address" id="customer_address" required placeholder="Masukkan alamat lengkap (Nama Jalan, RT/RW, Kecamatan, Kota/Kabupaten, Kode Pos)"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="notes">Catatan Tambahan (Opsional)</label>
                        <textarea name="notes" id="notes" placeholder="Contoh: Tolong kirim pakai bubble wrap tebal ya Kak"></textarea>
                    </div>

                    <button type="submit" class="order-btn-primary" style="margin-top: 10px;">Proses & Hubungi Admin</button>
                </form>
            </div>
        </div>
    </div>

    <!-- 3. Modal Sukses & Petunjuk WA + Alamat -->
    <div class="modal-overlay" id="success-modal">
        <div class="modal-container" style="max-width: 500px;">
            <button type="button" class="modal-close-btn" aria-label="Tutup">&times;</button>
            <div class="success-screen">
                <div class="success-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                </div>
                <h3>Pesanan Berhasil Disimpan!</h3>
                <p class="main-msg">Pesanan Anda telah tercatat ke dalam sistem database kami.</p>

                <!-- Informasi Pembayaran & Pengiriman -->
                <div class="info-card">
                    <h4>Ringkasan Data Pemesan</h4>
                    <div class="info-item">
                        <label>Nama Pemesan</label>
                        <p id="success-customer-name">-</p>
                    </div>
                    <div class="info-item">
                        <label>Sepatu & Size</label>
                        <p><span id="success-product-name">-</span> (EU Size: <span id="success-size">-</span>)</p>
                    </div>
                    <div class="info-item">
                        <label>Alamat Kirim</label>
                        <p id="success-address">-</p>
                    </div>
                    
                    <h4 style="margin-top: 20px;">Informasi Alamat Toko Fisik</h4>
                    <div class="info-item">
                        <label>Alamat Toko (Pengiriman Dari)</label>
                        <p><?php echo STORE_ADDRESS; ?></p>
                    </div>
                </div>

                <p style="font-size: 0.85rem; color: var(--text-secondary); margin-bottom: 20px; line-height: 1.4;">
                    Langkah terakhir: klik tombol di bawah untuk mengirim rincian orderan secara otomatis ke WhatsApp Admin toko kami (+<?php echo STORE_WA_NUMBER; ?>) untuk menyelesaikan transaksi.
                </p>

                <!-- Tombol WhatsApp Dinamis -->
                <a href="" target="_blank" class="wa-btn" id="success-wa-link">
                    <!-- Icon WhatsApp -->
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.458L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436.002 9.858-4.417 9.86-9.859.002-2.638-1.02-5.118-2.88-6.98-1.86-1.862-4.343-2.883-6.985-2.884-5.437 0-9.86 4.418-9.862 9.86-.001 1.74.478 3.442 1.389 4.966l-.997 3.642 3.733-.978zM17.48 14.51c-.29-.145-1.72-.85-1.985-.947-.267-.098-.46-.145-.655.145-.195.29-.755.947-.925 1.14-.17.195-.34.215-.63.07-1.127-.565-1.928-1.002-2.693-2.317-.203-.346-.037-.532.133-.701.153-.152.34-.395.51-.593.17-.197.226-.33.34-.55.114-.22.057-.414-.028-.56-.086-.145-.655-1.58-.9-2.17-.24-.576-.482-.497-.66-.506-.17-.008-.367-.01-.563-.01-.195 0-.514.073-.783.366-.268.29-1.026 1.002-1.026 2.44 0 1.437 1.047 2.825 1.192 3.02.145.196 2.06 3.146 4.99 4.416.697.302 1.24.482 1.666.618.7.223 1.338.19 1.843.114.563-.084 1.72-.703 1.96-1.383.24-.68.24-1.263.17-1.383-.07-.12-.26-.195-.55-.34z"/>
                    </svg>
                    Hubungi Admin via WhatsApp
                </a>
            </div>
        </div>
    </div>

    <!-- JS Utama -->
    <script src="assets/js/main.js"></script>
</body>
</html>
