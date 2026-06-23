-- =============================================
-- DATABASE: Sistem Sales Order - PT Maju Jaya
-- =============================================

CREATE DATABASE IF NOT EXISTS sales_order_db;
USE sales_order_db;

-- Tabel Users (Login & Hak Akses)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'sales', 'manager') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Pelanggan
CREATE TABLE pelanggan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    alamat TEXT,
    no_telepon VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Produk
CREATE TABLE produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_produk VARCHAR(20) NOT NULL UNIQUE,
    nama_produk VARCHAR(100) NOT NULL,
    harga DECIMAL(15,2) NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Sales Order (Header)
CREATE TABLE sales_order (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no_order VARCHAR(30) NOT NULL UNIQUE,
    user_id INT NOT NULL,
    pelanggan_id INT NOT NULL,
    total_harga DECIMAL(15,2) DEFAULT 0,
    status ENUM('draft', 'dikirim', 'selesai', 'dibatalkan') DEFAULT 'draft',
    tanggal_order DATE NOT NULL,
    catatan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (pelanggan_id) REFERENCES pelanggan(id)
);

-- Tabel Detail Sales Order
CREATE TABLE sales_order_detail (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sales_order_id INT NOT NULL,
    produk_id INT NOT NULL,
    jumlah INT NOT NULL,
    harga_satuan DECIMAL(15,2) NOT NULL,
    subtotal DECIMAL(15,2) NOT NULL,
    FOREIGN KEY (sales_order_id) REFERENCES sales_order(id) ON DELETE CASCADE,
    FOREIGN KEY (produk_id) REFERENCES produk(id)
);

-- =============================================
-- DATA AWAL (SEED)
-- =============================================

-- Password semua user: password (hash dari password_hash('password', PASSWORD_DEFAULT))
INSERT INTO users (nama, username, password, role) VALUES
('Administrator', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Budi Santoso', 'budi', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'sales'),
('Siti Rahayu', 'siti', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'sales'),
('Manager Utama', 'manager', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'manager');

-- Gunakan password_hash('password', PASSWORD_DEFAULT) untuk generate ulang


INSERT INTO pelanggan (nama, alamat, no_telepon) VALUES
('Toko Elektronik Jaya', 'Jl. Sudirman No. 10, Jakarta', '021-55512345'),
('CV Maju Bersama', 'Jl. Gatot Subroto No. 5, Bandung', '022-99887766'),
('PT Sinar Mas', 'Jl. Ahmad Yani No. 88, Surabaya', '031-77665544');

INSERT INTO produk (kode_produk, nama_produk, harga, stok) VALUES
('ELEC-001', 'Laptop Asus VivoBook', 7500000.00, 20),
('ELEC-002', 'Monitor LG 24 inch', 2500000.00, 35),
('ELEC-003', 'Keyboard Mechanical Logitech', 850000.00, 50),
('ELEC-004', 'Mouse Wireless Logitech', 350000.00, 100),
('ELEC-005', 'Printer Canon PIXMA', 1200000.00, 15);
