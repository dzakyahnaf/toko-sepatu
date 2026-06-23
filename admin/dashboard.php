<?php
// admin/dashboard.php
session_start();
require_once '../config/db.php';

// Proteksi halaman admin: redirect ke login jika belum login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$msg = isset($_GET['msg']) ? htmlspecialchars($_GET['msg']) : '';

// 1. Aksi Update Status Order
if (isset($_GET['action']) && $_GET['action'] === 'update_status') {
    $orderId = isset($_GET['id']) ? intval($_GET['id']) : 0;
    $status = isset($_GET['status']) ? $_GET['status'] : '';

    if ($orderId > 0 && in_array($status, ['pending', 'completed', 'cancelled'])) {
        try {
            $stmt = $pdo->prepare("UPDATE orders SET status = :status WHERE id = :id");
            $stmt->execute(['status' => $status, 'id' => $orderId]);
            header("Location: dashboard.php?msg=Status+pesanan+berhasil+diperbarui!");
            exit;
        } catch (PDOException $e) {
            $msg = "Error: " . $e->getMessage();
        }
    }
}

// 2. Aksi Hapus Order
if (isset($_GET['action']) && $_GET['action'] === 'delete_order') {
    $orderId = isset($_GET['id']) ? intval($_GET['id']) : 0;
    if ($orderId > 0) {
        try {
            $stmt = $pdo->prepare("DELETE FROM orders WHERE id = :id");
            $stmt->execute(['id' => $orderId]);
            header("Location: dashboard.php?msg=Pesanan+berhasil+dihapus!");
            exit;
        } catch (PDOException $e) {
            $msg = "Error: " . $e->getMessage();
        }
    }
}

// 3. Mengambil Data Statistik
try {
    // Total Produk
    $totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();

    // Total Pesanan
    $totalOrders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();

    // Pesanan Pending
    $pendingOrders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();

    // Total Pendapatan (Hanya pesanan yang berstatus 'completed')
    $totalRevenue = $pdo->query("
        SELECT SUM(p.price) 
        FROM orders o 
        JOIN products p ON o.product_id = p.id 
        WHERE o.status = 'completed'
    ")->fetchColumn();

    $totalRevenue = $totalRevenue ? $totalRevenue : 0;

} catch (PDOException $e) {
    die("Gagal mengambil data statistik: " . $e->getMessage());
}

// 4. Mengambil Daftar Pesanan Terbaru
try {
    $sqlOrders = "
        SELECT o.*, p.name AS product_name, p.brand, p.price, p.image
        FROM orders o
        JOIN products p ON o.product_id = p.id
        ORDER BY o.order_date DESC
    ";
    $orders = $pdo->query($sqlOrders)->fetchAll();
} catch (PDOException $e) {
    $orders = [];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - <?php echo STORE_NAME; ?></title>
    <!-- CSS Utama & CSS Admin -->
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

    <div class="admin-container">
        <!-- Sidebar Navigation -->
        <aside class="admin-sidebar">
            <div class="admin-logo">
                Admin <span><?php echo explode(' ', STORE_NAME)[0]; ?></span>
            </div>
            <ul class="sidebar-menu">
                <li><a href="dashboard.php" class="active">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 8px;"><rect x="3" y="3" width="7" height="9"></rect><rect x="14" y="3" width="7" height="5"></rect><rect x="14" y="12" width="7" height="9"></rect><rect x="3" y="16" width="7" height="5"></rect></svg>
                    Dashboard
                </a></li>
                <li><a href="products.php">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 8px;"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                    Produk Sepatu
                </a></li>
                <li><a href="../index.php" target="_blank">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 8px;"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                    Lihat Website
                </a></li>
            </ul>
            <div class="sidebar-footer">
                <form action="logout.php" method="POST">
                    <button type="submit" class="logout-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 8px;"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content Area -->
        <main class="admin-main">
            <div class="admin-header">
                <div>
                    <h1>Dashboard Manajemen Toko</h1>
                    <p style="color: var(--text-secondary); font-size: 0.9rem;">Selamat datang kembali, <strong><?php echo htmlspecialchars($_SESSION['admin_username']); ?></strong>!</p>
                </div>
            </div>

            <!-- Pesan Notifikasi -->
            <?php if (!empty($msg)): ?>
                <div class="alert alert-success" style="margin-bottom: 24px;">
                    <?php echo $msg; ?>
                </div>
            <?php endif; ?>

            <!-- Metrics Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-title">Total Jenis Sepatu</div>
                    <div class="stat-val"><?php echo $totalProducts; ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-title">Total Pesanan Masuk</div>
                    <div class="stat-val"><?php echo $totalOrders; ?></div>
                </div>
                <div class="stat-card" style="border-left: 3px solid var(--warning);">
                    <div class="stat-title">Pesanan Tertunda (Pending)</div>
                    <div class="stat-val" style="color: var(--warning);"><?php echo $pendingOrders; ?></div>
                </div>
                <div class="stat-card" style="border-left: 3px solid var(--success);">
                    <div class="stat-title">Pendapatan Selesai</div>
                    <div class="stat-val" style="color: var(--success);"><?php echo formatRupiah($totalRevenue); ?></div>
                </div>
            </div>

            <!-- Orders Table Section -->
            <div class="table-container">
                <div class="table-header">
                    <h3>Daftar Transaksi Pesanan Terbaru</h3>
                </div>
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Pemesan</th>
                                <th>Detail Sepatu</th>
                                <th>Alamat Pengiriman</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($orders) > 0): ?>
                                <?php foreach ($orders as $order): ?>
                                    <tr>
                                        <!-- Tanggal Order -->
                                        <td style="white-space: nowrap;"><?php echo date('d M Y, H:i', strtotime($order['order_date'])); ?></td>
                                        
                                        <!-- Pemesan -->
                                        <td>
                                            <strong><?php echo htmlspecialchars($order['customer_name']); ?></strong><br>
                                            <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $order['customer_phone']); ?>" 
                                               target="_blank" 
                                               style="color: var(--success); font-size: 0.85rem; display: inline-flex; align-items: center; gap: 4px; margin-top: 4px;">
                                                <!-- Icon WA -->
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.458L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436.002 9.858-4.417 9.86-9.859.002-2.638-1.02-5.118-2.88-6.98-1.86-1.862-4.343-2.883-6.985-2.884-5.437 0-9.86 4.418-9.862 9.86-.001 1.74.478 3.442 1.389 4.966l-.997 3.642 3.733-.978zM17.48 14.51c-.29-.145-1.72-.85-1.985-.947-.267-.098-.46-.145-.655.145-.195.29-.755.947-.925 1.14-.17.195-.34.215-.63.07-1.127-.565-1.928-1.002-2.693-2.317-.203-.346-.037-.532.133-.701.153-.152.34-.395.51-.593.17-.197.226-.33.34-.55.114-.22.057-.414-.028-.56-.086-.145-.655-1.58-.9-2.17-.24-.576-.482-.497-.66-.506-.17-.008-.367-.01-.563-.01-.195 0-.514.073-.783.366-.268.29-1.026 1.002-1.026 2.44 0 1.437 1.047 2.825 1.192 3.02.145.196 2.06 3.146 4.99 4.416.697.302 1.24.482 1.666.618.7.223 1.338.19 1.843.114.563-.084 1.72-.703 1.96-1.383.24-.68.24-1.263.17-1.383-.07-.12-.26-.195-.55-.34z"/></svg>
                                                <?php echo htmlspecialchars($order['customer_phone']); ?>
                                            </a>
                                        </td>
                                        
                                        <!-- Detail Sepatu -->
                                        <td>
                                            <div class="flex-align-center">
                                                <img src="../assets/images/<?php echo htmlspecialchars($order['image']); ?>" 
                                                     alt="Product Thumb" class="prod-thumb"
                                                     onerror="this.src='https://placehold.co/48x48/121212/ffffff?text=Sepatu'">
                                                <div>
                                                    <strong><?php echo htmlspecialchars($order['product_name']); ?></strong><br>
                                                    <span style="font-size: 0.8rem; color: var(--text-secondary);">Size: <?php echo htmlspecialchars($order['selected_size']); ?> | <?php echo formatRupiah($order['price']); ?></span>
                                                </div>
                                            </div>
                                        </td>
                                        
                                        <!-- Alamat -->
                                        <td>
                                            <span style="font-size: 0.85rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;" title="<?php echo htmlspecialchars($order['customer_address']); ?>">
                                                <?php echo htmlspecialchars($order['customer_address']); ?>
                                            </span>
                                            <?php if (!empty($order['notes']) && $order['notes'] !== '-'): ?>
                                                <div style="font-size: 0.75rem; color: var(--accent); margin-top: 4px;">
                                                    <strong>Note:</strong> "<?php echo htmlspecialchars($order['notes']); ?>"
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        
                                        <!-- Status Badge -->
                                        <td>
                                            <span class="badge badge-<?php echo $order['status']; ?>">
                                                <?php echo $order['status']; ?>
                                            </span>
                                        </td>
                                        
                                        <!-- Aksi Update Status & Hapus -->
                                        <td>
                                            <div class="action-links">
                                                <?php if ($order['status'] !== 'completed'): ?>
                                                    <a href="dashboard.php?action=update_status&id=<?php echo $order['id']; ?>&status=completed" 
                                                       class="btn btn-secondary" 
                                                       style="background-color: rgba(16, 185, 129, 0.1); color: var(--success);"
                                                       title="Tandai Selesai">
                                                        ✓ Selesai
                                                    </a>
                                                <?php endif; ?>
                                                <?php if ($order['status'] !== 'cancelled'): ?>
                                                    <a href="dashboard.php?action=update_status&id=<?php echo $order['id']; ?>&status=cancelled" 
                                                       class="btn btn-secondary" 
                                                       style="background-color: rgba(239, 68, 68, 0.1); color: var(--danger);"
                                                       title="Batalkan Pesanan">
                                                        ✕ Batal
                                                    </a>
                                                <?php endif; ?>
                                                <a href="dashboard.php?action=delete_order&id=<?php echo $order['id']; ?>" 
                                                   class="btn btn-danger btn-delete-confirm" 
                                                   data-confirm-message="Apakah Anda yakin ingin menghapus data order milik <?php echo htmlspecialchars($order['customer_name']); ?>?"
                                                   title="Hapus Permanen">
                                                    Hapus
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; color: var(--text-secondary); padding: 40px;">Belum ada pesanan terdaftar di sistem.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- JS Admin -->
    <script src="../assets/js/admin.js"></script>
</body>
</html>
