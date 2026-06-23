# Panduan Instalasi Website Toko Sepatu (XAMPP & phpMyAdmin)

Website Toko Sepatu ini dirancang khusus dengan backend **PHP Native** dan database **MySQL**, sangat kompatibel untuk dijalankan menggunakan server lokal **XAMPP**.

---

## 🛠️ Langkah-Langkah Instalan / Setup

### 1. Pindahkan Source Code ke XAMPP
1. Pastikan aplikasi XAMPP sudah terinstal di komputer Anda.
2. Buat folder baru bernama `toko-sepatu` di dalam direktori `htdocs` XAMPP Anda.
   - Lokasi default Windows: `C:\xampp\htdocs\toko-sepatu`
3. Salin/pindahkan semua file dan folder proyek ini ke dalam folder `toko-sepatu` tersebut.

### 2. Import Database di phpMyAdmin
1. Buka control panel XAMPP dan aktifkan service **Apache** dan **MySQL** (klik tombol **Start** pada keduanya).
2. Buka browser internet Anda (Chrome/Firefox/Edge) dan akses alamat:
   - [http://localhost/phpmyadmin](http://localhost/phpmyadmin)
3. Buat database baru:
   - Klik menu **"New"** atau **"Baru"** di sebelah kiri.
   - Masukkan nama database: `toko_sepatu`
   - Klik tombol **"Create"** atau **"Buat"**.
4. Import file SQL:
   - Klik database `toko_sepatu` yang baru dibuat di sidebar kiri.
   - Klik tab **"Import"** di bagian atas menu phpMyAdmin.
   - Klik tombol **"Choose File"** (Pilih File) dan pilih file `database.sql` yang berada di dalam folder proyek Anda.
   - Gulir ke bawah halaman dan klik tombol **"Import"** atau **"Go"**.
   - Tunggu proses import selesai (ditandai dengan centang hijau).

### 3. Jalankan Website
1. Buka browser Anda dan akses alamat berikut untuk melihat tampilan toko sepatu:
   - Halaman Utama: [http://localhost/toko-sepatu](http://localhost/toko-sepatu)
2. Akses halaman Admin untuk mengelola data:
   - Halaman Login Admin: [http://localhost/toko-sepatu/admin/login.php](http://localhost/toko-sepatu/admin/login.php)
   - **Kredensial Default:**
     - **Username:** `admin`
     - **Password:** `admin123`

---

## ⚙️ Cara Mengubah Pengaturan Global (Nomor WA & Alamat Toko)

Klien Anda dapat dengan mudah mengubah nomor WhatsApp penerima pesanan dan alamat toko fisik tanpa perlu membongkar struktur kode HTML. 
Semua pengaturan dipusatkan di satu file konfigurasi:

1. Buka file `config/db.php` menggunakan teks editor (Notepad, VS Code, dll).
2. Temukan baris berikut:
   ```php
   define('STORE_WA_NUMBER', '6281234567890'); // Ganti dengan nomor WA aktif (gunakan kode negara tanpa '+')
   define('STORE_ADDRESS', '807 Garage Store, Jl. Kebon Jeruk No. 88, Jakarta Barat, Indonesia'); // Ganti alamat toko
   define('STORE_NAME', '807 Garage'); // Ganti nama toko jika ingin diubah
   ```
3. Ubah nilainya sesuai keinginan, lalu **Save** (Simpan) file tersebut. Perubahan akan langsung diterapkan ke seluruh halaman website secara otomatis!

---

## 📁 Struktur Folder Proyek

- `config/` : Berisi file koneksi database dan konfigurasi global.
- `assets/` :
  - `css/` : Style tampilan website utama (`style.css`) dan dashboard admin (`admin.css`).
  - `js/` : Interaksi Javascript utama (`main.js`) dan dashboard admin (`admin.js`).
  - `images/` : Folder tempat penyimpanan gambar sneaker.
- `admin/` : Halaman panel kontrol admin (Login, Logout, Dashboard, Kelola Produk).
- `index.php` : Katalog utama yang dapat diakses oleh pembeli.
- `get-product.php` & `checkout.php` : Endpoint backend pemrosesan AJAX.
- `database.sql` : Skema database toko sepatu untuk phpMyAdmin.
