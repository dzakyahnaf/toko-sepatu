-- Skema Database untuk Toko Sepatu (XAMPP & phpMyAdmin)
-- Nama Database: toko_sepatu

CREATE DATABASE IF NOT EXISTS toko_sepatu;
USE toko_sepatu;

-- 1. Tabel Kategori / Brand
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE
);

-- Seed data untuk Kategori
INSERT INTO categories (name) VALUES 
('Nike'),
('Adidas'),
('New Balance'),
('Jordan'),
('Puma'),
('Converse')
ON DUPLICATE KEY UPDATE name=values(name);

-- 2. Tabel Produk (Sepatu)
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    brand VARCHAR(100) NOT NULL,
    price INT NOT NULL,
    description TEXT,
    sizes VARCHAR(100) NOT NULL, -- Contoh: "39,40,41,42,43"
    image VARCHAR(255) NOT NULL,  -- Nama file gambar di folder assets/images/
    stock INT DEFAULT 10,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Seed data untuk Produk (Contoh sepatu premium seperti di 807 Garage)
INSERT INTO products (name, brand, price, description, sizes, image, stock) VALUES
('Nike Air Jordan 1 Retro High OG Chicago', 'Jordan', 6499000, 'Sneaker legendaris Air Jordan 1 Chicago kembali dengan siluet klasik berwarna merah, putih, dan hitam. Menggunakan kulit premium berkualitas tinggi untuk kenyamanan maksimal sepanjang hari.', '40,41,42,43,44', 'jordan1_chicago.jpg', 8),
('Adidas Samba OG Black White', 'Adidas', 2199000, 'Siluet ikonik Adidas Samba dengan warna hitam klasik dan tiga garis putih khas. Cocok untuk tampilan kasual sehari-hari dengan material suede premium di bagian depan.', '39,40,41,42,43', 'adidas_samba.jpg', 15),
('New Balance 550 White Green', 'New Balance', 2499000, 'Model retro basket New Balance 550 dalam warna putih bersih dengan aksen hijau botol. Sangat populer di kalangan pecinta streetwear karena kenyamanan dan estetikanya.', '40,41,42,43,44', 'nb550_green.jpg', 12),
('Nike Dunk Low Panda (Black White)', 'Nike', 1999000, 'Sneaker paling populer sepanjang masa. Skema warna minimalis hitam dan putih membuat Nike Dunk Low Panda sangat mudah dipadukan dengan berbagai macam outfit.', '38,39,40,41,42,43,44', 'nike_dunk_panda.jpg', 20),
('Adidas Yeezy Boost 350 V2 Onyx', 'Adidas', 5299000, 'Sneaker futuristik hasil kolaborasi legendaris Adidas Yeezy. Menggunakan teknologi Primeknit elastis dan sol Boost yang super empuk untuk kenyamanan tingkat tinggi.', '40,41,42,43', 'yeezy_onyx.jpg', 5),
('New Balance 2002R Protection Pack Rain Cloud', 'New Balance', 3899000, 'Seri Protection Pack yang terkenal dengan potongan suede "deconstructed" yang kasar namun estetik. Dilengkapi sol N-ergy untuk meredam benturan dengan maksimal.', '41,42,43,44', 'nb2002r_raincloud.jpg', 6)
ON DUPLICATE KEY UPDATE name=values(name);

-- 3. Tabel Pemesanan (Orders)
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    customer_name VARCHAR(150) NOT NULL,
    customer_phone VARCHAR(20) NOT NULL,
    customer_address TEXT NOT NULL,
    selected_size VARCHAR(10) NOT NULL,
    notes TEXT,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'completed', 'cancelled') DEFAULT 'pending',
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- 4. Tabel Admin
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Seed data Akun Admin
-- Username: admin
-- Password default: admin123 (di-hash menggunakan bcrypt)
INSERT INTO admin_users (username, password) VALUES
('admin', '$2y$10$k1hGZz8pX3VvLg/7c84xPebR.t4Nn5Msh4NqOswZ2zC9QfR1qD/kG')
ON DUPLICATE KEY UPDATE username=values(username);
