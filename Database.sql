-- 1. Membuat Database (CPMK091)
CREATE DATABASE IF NOT EXISTS toko_inventaris;
USE toko_inventaris;

-- 2. Membuat Tabel Produk (Laptop & Smartphone)
CREATE TABLE IF NOT EXISTS produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_produk VARCHAR(100) NOT NULL,
    kategori ENUM('Laptop', 'Smartphone') NOT NULL,
    stok INT DEFAULT 0
);

-- 3. Membuat Tabel Transaksi untuk Rekap (CPMK102)
CREATE TABLE IF NOT EXISTS transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produk_id INT,
    jumlah_keluar INT,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (produk_id) REFERENCES produk(id) ON DELETE CASCADE
);

-- 4. Memasukkan Data Awal untuk Demo
INSERT INTO produk (nama_produk, kategori, stok) VALUES 
('MacBook Air M2', 'Laptop', 10),
('Samsung S23 Ultra', 'Smartphone', 4),
('ASUS ROG Zephyrus', 'Laptop', 3),
('iPhone 15 Pro', 'Smartphone', 15);