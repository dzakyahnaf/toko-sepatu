<?php
// config/db.php
// Konfigurasi Database dan Pengaturan Toko

// 1. Definisikan parameter database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // Default password XAMPP adalah kosong
define('DB_NAME', 'toko_sepatu');

// 2. Pengaturan Global Toko (Mudah diubah oleh klien)
define('STORE_WA_NUMBER', '6281234567890'); // Nomor WhatsApp toko (format kode negara tanpa '+')
define('STORE_ADDRESS', '807 Garage Store, Jl. Kebon Jeruk No. 88, Jakarta Barat, Indonesia');
define('STORE_NAME', '807 Garage');

// Koneksi Database menggunakan PDO (Best Practice Keamanan & Error Handling)
try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    // Jika database belum dibuat / diimport, kita tangani dengan anggun agar tidak crash fatal
    die("Koneksi Database Gagal: " . $e->getMessage() . ". <br>Pastikan XAMPP MySQL aktif dan file 'database.sql' sudah di-import melalui phpMyAdmin.");
}

// Fungsi pembantu (helper) untuk memformat harga rupiah
function formatRupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}
?>
