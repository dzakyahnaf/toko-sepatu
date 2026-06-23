<?php
// admin/products.php
session_start();
require_once '../config/db.php';

// Proteksi admin: redirect ke login jika belum login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$msg = isset($_GET['msg']) ? htmlspecialchars($_GET['msg']) : '';
$errorMsg = '';

// Definisikan daftar brand default
$brands = ['Nike', 'Adidas', 'New Balance', 'Jordan', 'Puma', 'Converse'];

// ==========================================
// 1. PROSES SIMPAN / TAMBAH PRODUK (POST)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'save') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $name = trim(htmlspecialchars($_POST['name']));
    $brand = trim(htmlspecialchars($_POST['brand']));
    $price = intval($_POST['price']);
    $description = trim(htmlspecialchars($_POST['description']));
    $sizes = trim(htmlspecialchars($_POST['sizes']));
    $stock = intval($_POST['stock']);

    // Validasi input
    if (empty($name) || empty($brand) || empty($price) || empty($sizes)) {
        $errorMsg = 'Kolom Nama, Brand, Harga, dan Ukuran wajib diisi!';
    } else {
        try {
            $imageFilename = '';

            // Pengecekan upload gambar
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $fileTmpPath = $_FILES['image']['tmp_name'];
                $fileName = $_FILES['image']['name'];
                $fileSize = $_FILES['image']['size'];
                $fileType = $_FILES['image']['type'];
                
                $fileNameCmps = explode(".", $fileName);
                $fileExtension = strtolower(end($fileNameCmps));

                // Ekstensi yang diizinkan
                $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];

                if (in_array($fileExtension, $allowedExtensions)) {
                    // Cek ukuran (maks 5MB)
                    if ($fileSize < 5242880) {
                        // Rename agar unik
                        $newFileName = time() . '_' . md5(uniqid()) . '.' . $fileExtension;
                        
                        // Path folder upload
                        $uploadFileDir = '../assets/images/';
                        
                        // Buat folder jika belum ada
                        if (!is_dir($uploadFileDir)) {
                            mkdir($uploadFileDir, 0755, true);
                        }
                        
                        $dest_path = $uploadFileDir . $newFileName;

                        if (move_uploaded_file($fileTmpPath, $dest_path)) {
                            $imageFilename = $newFileName;

                            // Jika proses edit, hapus gambar lama dari disk
                            if ($id > 0) {
                                $stmtOldImg = $pdo->prepare("SELECT image FROM products WHERE id = :id LIMIT 1");
                                $stmtOldImg->execute(['id' => $id]);
                                $oldImg = $stmtOldImg->fetchColumn();
                                if ($oldImg && file_exists($uploadFileDir . $oldImg) && !str_starts_with($oldImg, 'http')) {
                                    unlink($uploadFileDir . $oldImg);
                                }
                            }
                        } else {
                            $errorMsg = 'Ada masalah saat memindahkan file gambar ke folder server.';
                        }
                    } else {
                        $errorMsg = 'Ukuran file gambar terlalu besar. Maksimal 5MB.';
                    }
                } else {
                    $errorMsg = 'Format gambar tidak diizinkan. Hanya menerima: ' . implode(', ', $allowedExtensions);
                }
            }

            // Jika tidak ada error upload gambar, lanjutkan proses DB
            if (empty($errorMsg)) {
                if ($id > 0) {
                    // --- UPDATE PRODUK ---
                    if (!empty($imageFilename)) {
                        // Update beserta gambar baru
                        $sql = "UPDATE products SET name = :name, brand = :brand, price = :price, 
                                description = :description, sizes = :sizes, stock = :stock, image = :image 
                                WHERE id = :id";
                        $params = [
                            'name' => $name, 'brand' => $brand, 'price' => $price,
                            'description' => $description, 'sizes' => $sizes, 'stock' => $stock,
                            'image' => $imageFilename, 'id' => $id
                        ];
                    } else {
                        // Update tanpa mengganti gambar lama
                        $sql = "UPDATE products SET name = :name, brand = :brand, price = :price, 
                                description = :description, sizes = :sizes, stock = :stock 
                                WHERE id = :id";
                        $params = [
                            'name' => $name, 'brand' => $brand, 'price' => $price,
                            'description' => $description, 'sizes' => $sizes, 'stock' => $stock,
                            'id' => $id
                        ];
                    }
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute($params);
                    header("Location: products.php?msg=Produk+berhasil+diperbarui!");
                    exit;
                } else {
                    // --- TAMBAH PRODUK BARU ---
                    if (empty($imageFilename)) {
                        // Gunakan placeholder jika tidak upload
                        $imageFilename = 'default_sneaker.jpg';
                    }

                    $sql = "INSERT INTO products (name, brand, price, description, sizes, stock, image) 
                            VALUES (:name, :brand, :price, :description, :sizes, :stock, :image)";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([
                        'name' => $name,
                        'brand' => $brand,
                        'price' => $price,
                        'description' => $description,
                        'sizes' => $sizes,
                        'stock' => $stock,
                        'image' => $imageFilename
                    ]);
                    header("Location: products.php?msg=Produk+baru+berhasil+ditambahkan!");
                    exit;
                }
            }
        } catch (PDOException $e) {
            $errorMsg = 'Kesalahan database: ' . $e->getMessage();
        }
    }
}

// ==========================================
// 2. PROSES HAPUS PRODUK (GET)
// ==========================================
if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    if ($id > 0) {
        try {
            // Ambil nama file gambar terlebih dahulu untuk dihapus dari disk
            $stmtImg = $pdo->prepare("SELECT image FROM products WHERE id = :id LIMIT 1");
            $stmtImg->execute(['id' => $id]);
            $imageFile = $stmtImg->fetchColumn();

            // Hapus dari database
            $stmtDelete = $pdo->prepare("DELETE FROM products WHERE id = :id");
            $stmtDelete->execute(['id' => $id]);

            // Hapus file gambar jika ada di lokal
            if ($imageFile && file_exists('../assets/images/' . $imageFile) && !str_starts_with($imageFile, 'http')) {
                unlink('../assets/images/' . $imageFile);
            }

            header("Location: products.php?msg=Produk+berhasil+dihapus!");
            exit;
        } catch (PDOException $e) {
            $errorMsg = 'Gagal menghapus produk: ' . $e->getMessage();
        }
    }
}

// ==========================================
// 3. TAMPILAN VIEW ADD/EDIT ATAU LIST
// ==========================================
$view = 'list';
$productData = null;

if (isset($_GET['action'])) {
    if ($_GET['action'] === 'add') {
        $view = 'form';
    } elseif ($_GET['action'] === 'edit' && isset($_GET['id'])) {
        $editId = intval($_GET['id']);
        try {
            $stmtEdit = $pdo->prepare("SELECT * FROM products WHERE id = :id LIMIT 1");
            $stmtEdit->execute(['id' => $editId]);
            $productData = $stmtEdit->fetch();
            if ($productData) {
                $view = 'form';
            } else {
                $errorMsg = 'Data produk tidak ditemukan!';
            }
        } catch (PDOException $e) {
            $errorMsg = 'Kesalahan database: ' . $e->getMessage();
        }
    }
}

// Jika tampilan adalah daftar produk (list)
$products = [];
if ($view === 'list') {
    try {
        $stmtList = $pdo->query("SELECT * FROM products ORDER BY id DESC");
        $products = $stmtList->fetchAll();
    } catch (PDOException $e) {
        $products = [];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Produk - <?php echo STORE_NAME; ?></title>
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
                <li><a href="dashboard.php">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 8px;"><rect x="3" y="3" width="7" height="9"></rect><rect x="14" y="3" width="7" height="5"></rect><rect x="14" y="12" width="7" height="9"></rect><rect x="3" y="16" width="7" height="5"></rect></svg>
                    Dashboard
                </a></li>
                <li><a href="products.php" class="active">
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
                    <h1>Kelola Produk Sneaker</h1>
                    <p style="color: var(--text-secondary); font-size: 0.9rem;">Kelola detail produk, upload gambar, harga, dan ukuran sepatu.</p>
                </div>
                
                <?php if ($view === 'list'): ?>
                    <a href="products.php?action=add" class="btn btn-primary">
                        + Tambah Sepatu Baru
                    </a>
                <?php else: ?>
                    <a href="products.php" class="btn btn-secondary">
                        ← Kembali ke Daftar
                    </a>
                <?php endif; ?>
            </div>

            <!-- Pesan Sukses / Error -->
            <?php if (!empty($msg)): ?>
                <div class="alert alert-success" style="margin-bottom: 24px;">
                    <?php echo $msg; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($errorMsg)): ?>
                <div class="alert alert-danger" style="margin-bottom: 24px;">
                    <?php echo $errorMsg; ?>
                </div>
            <?php endif; ?>

            <!-- ==========================================
                 VIEW 1: FORM TAMBAH / EDIT PRODUK
                 ========================================== -->
            <?php if ($view === 'form'): ?>
                <div class="table-container" style="padding: 32px;">
                    <h3 style="margin-bottom: 24px; text-transform: uppercase;">
                        <?php echo $productData ? 'Edit Sepatu' : 'Tambah Sepatu Baru'; ?>
                    </h3>

                    <form action="products.php" method="POST" enctype="multipart/form-data">
                        <!-- Hidden Inputs -->
                        <input type="hidden" name="action" value="save">
                        <?php if ($productData): ?>
                            <input type="hidden" name="id" value="<?php echo $productData['id']; ?>">
                        <?php endif; ?>

                        <div class="form-grid">
                            <!-- Kolom Kiri -->
                            <div>
                                <div class="form-group">
                                    <label for="name">Nama Sneaker *</label>
                                    <input type="text" name="name" id="name" class="form-control" required 
                                           placeholder="Contoh: Air Jordan 1 Retro Chicago"
                                           value="<?php echo $productData ? htmlspecialchars($productData['name']) : ''; ?>">
                                </div>

                                <div class="form-group">
                                    <label for="brand">Brand *</label>
                                    <select name="brand" id="brand" class="form-control" required>
                                        <option value="">-- Pilih Brand --</option>
                                        <?php foreach ($brands as $b): ?>
                                            <option value="<?php echo $b; ?>" <?php echo ($productData && $productData['brand'] === $b) ? 'selected' : ''; ?>>
                                                <?php echo $b; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="price">Harga (Rupiah) *</label>
                                    <input type="number" name="price" id="price" class="form-control" required 
                                           placeholder="Contoh: 2499000"
                                           value="<?php echo $productData ? $productData['price'] : ''; ?>">
                                </div>

                                <div class="form-group">
                                    <label for="stock">Stok Awal</label>
                                    <input type="number" name="stock" id="stock" class="form-control" 
                                           placeholder="Contoh: 10"
                                           value="<?php echo $productData ? $productData['stock'] : '10'; ?>">
                                </div>
                            </div>

                            <!-- Kolom Kanan -->
                            <div>
                                <div class="form-group">
                                    <label for="sizes">Daftar Ukuran Tersedia (Pisahkan dengan koma) *</label>
                                    <input type="text" name="sizes" id="sizes" class="form-control" required 
                                           placeholder="Contoh: 39,40,41,42,43"
                                           value="<?php echo $productData ? htmlspecialchars($productData['sizes']) : '39,40,41,42,43'; ?>">
                                    <span style="font-size: 0.75rem; color: var(--text-secondary);">Gunakan koma (,) tanpa spasi untuk pemisah ukuran.</span>
                                </div>

                                <div class="form-group">
                                    <label for="description">Deskripsi Produk</label>
                                    <textarea name="description" id="description" class="form-control" style="min-height: 108px;"
                                              placeholder="Tulis deskripsi sepatu, kenyamanan, material, dll."><?php echo $productData ? htmlspecialchars($productData['description']) : ''; ?></textarea>
                                </div>

                                <div class="form-group">
                                    <label for="image-upload-input">Foto Sepatu (Maks 5MB) <?php echo $productData ? '' : '*'; ?></label>
                                    <input type="file" name="image" id="image-upload-input" class="form-control" <?php echo $productData ? '' : 'required'; ?> accept="image/*">
                                    
                                    <!-- Preview Gambar -->
                                    <div style="margin-top: 16px; display: flex; align-items: center; gap: 16px;">
                                        <div>
                                            <span style="font-size: 0.75rem; color: var(--text-secondary); display: block; margin-bottom: 6px;">Preview Gambar:</span>
                                            <?php if ($productData && !empty($productData['image'])): ?>
                                                <img id="image-preview-target" src="../assets/images/<?php echo htmlspecialchars($productData['image']); ?>" 
                                                     alt="Preview" style="max-width: 120px; max-height: 120px; object-fit: contain; background: #0f0f11; border: 1px solid var(--border-color); padding: 4px; border-radius: 4px;">
                                            <?php else: ?>
                                                <img id="image-preview-target" src="" 
                                                     alt="Preview" style="max-width: 120px; max-height: 120px; object-fit: contain; background: #0f0f11; border: 1px solid var(--border-color); padding: 4px; border-radius: 4px; display: none;">
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div style="margin-top: 32px; display: flex; gap: 12px; justify-content: flex-end;">
                            <a href="products.php" class="btn btn-secondary" style="padding: 12px 24px;">Batalkan</a>
                            <button type="submit" class="btn btn-primary" style="padding: 12px 24px;">
                                <?php echo $productData ? 'Simpan Perubahan' : 'Tambah Produk'; ?>
                            </button>
                        </div>
                    </form>
                </div>

            <!-- ==========================================
                 VIEW 2: DAFTAR PRODUK (LIST)
                 ========================================== -->
            <?php else: ?>
                <div class="table-container">
                    <div class="table-header">
                        <h3>Semua Koleksi Sneaker</h3>
                    </div>
                    <div style="overflow-x: auto;">
                        <table>
                            <thead>
                                <tr>
                                    <th>Sepatu</th>
                                    <th>Brand</th>
                                    <th>Harga</th>
                                    <th>Pilihan Ukuran</th>
                                    <th>Stok</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($products) > 0): ?>
                                    <?php foreach ($products as $prod): ?>
                                        <tr>
                                            <!-- Sepatu (Thumb & Nama) -->
                                            <td>
                                                <div class="flex-align-center">
                                                    <img src="../assets/images/<?php echo htmlspecialchars($prod['image']); ?>" 
                                                         alt="Product Thumb" class="prod-thumb"
                                                         onerror="this.src='https://placehold.co/48x48/121212/ffffff?text=Sepatu'">
                                                    <strong><?php echo htmlspecialchars($prod['name']); ?></strong>
                                                </div>
                                            </td>

                                            <!-- Brand -->
                                            <td>
                                                <span class="badge" style="background-color: rgba(255,255,255,0.05); color: var(--accent); border: 1px solid var(--border-color);">
                                                    <?php echo htmlspecialchars($prod['brand']); ?>
                                                </span>
                                            </td>

                                            <!-- Harga -->
                                            <td><strong><?php echo formatRupiah($prod['price']); ?></strong></td>

                                            <!-- Ukuran -->
                                            <td><span style="font-size: 0.85rem; color: var(--text-secondary);"><?php echo htmlspecialchars($prod['sizes']); ?></span></td>

                                            <!-- Stok -->
                                            <td><?php echo $prod['stock']; ?> pasang</td>

                                            <!-- Aksi CRUD -->
                                            <td>
                                                <div class="action-links">
                                                    <a href="products.php?action=edit&id=<?php echo $prod['id']; ?>" 
                                                       class="btn btn-secondary" 
                                                       style="background-color: rgba(255, 255, 255, 0.05);"
                                                       title="Edit Sepatu">
                                                        Edit
                                                    </a>
                                                    <a href="products.php?action=delete&id=<?php echo $prod['id']; ?>" 
                                                       class="btn btn-danger btn-delete-confirm" 
                                                       data-confirm-message="Apakah Anda yakin ingin menghapus sneaker <?php echo htmlspecialchars($prod['name']); ?>? Foto juga akan dihapus dari disk."
                                                       title="Hapus Sepatu">
                                                        Hapus
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" style="text-align: center; color: var(--text-secondary); padding: 40px;">Belum ada sepatu terdaftar. Silakan tambah baru.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>

        </main>
    </div>

    <!-- JS Admin -->
    <script src="../assets/js/admin.js"></script>
</body>
</html>
