-- Database Sewa Kendaraan
CREATE DATABASE IF NOT EXISTS sewa_kendaraan;
USE sewa_kendaraan;

-- Tabel Admin/User
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    role VARCHAR(20) DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel Master Kendaraan
CREATE TABLE IF NOT EXISTS kendaraan (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nomor_plat VARCHAR(20) UNIQUE NOT NULL,
    jenis VARCHAR(50) NOT NULL,
    merk VARCHAR(100) NOT NULL,
    model VARCHAR(100) NOT NULL,
    tahun INT NOT NULL,
    warna VARCHAR(50) NOT NULL,
    kapasitas INT NOT NULL,
    harga_sewa_hari DECIMAL(10,2) NOT NULL,
    foto VARCHAR(255),
    status VARCHAR(20) DEFAULT 'tersedia',
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel Master Pelanggan
CREATE TABLE IF NOT EXISTS pelanggan (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    no_identitas VARCHAR(20) UNIQUE NOT NULL,
    tipe_identitas VARCHAR(20) NOT NULL,
    alamat TEXT NOT NULL,
    no_telepon VARCHAR(15) NOT NULL,
    email VARCHAR(100) UNIQUE,
    status VARCHAR(20) DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel Transaksi Sewa
CREATE TABLE IF NOT EXISTS transaksi_sewa (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nomor_transaksi VARCHAR(50) UNIQUE NOT NULL,
    pelanggan_id INT NOT NULL,
    kendaraan_id INT NOT NULL,
    tanggal_sewa DATE NOT NULL,
    tanggal_kembali DATE,
    durasi_sewa INT DEFAULT 0,
    harga_total DECIMAL(10,2) NOT NULL,
    status_sewa VARCHAR(20) DEFAULT 'aktif',
    kondisi_sewa VARCHAR(255),
    kondisi_kembali VARCHAR(255),
    denda_total DECIMAL(10,2) DEFAULT 0,
    status_pembayaran VARCHAR(20) DEFAULT 'belum_bayar',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (pelanggan_id) REFERENCES pelanggan(id),
    FOREIGN KEY (kendaraan_id) REFERENCES kendaraan(id)
) ENGINE=InnoDB;

-- Tabel Denda
CREATE TABLE IF NOT EXISTS denda (
    id INT PRIMARY KEY AUTO_INCREMENT,
    transaksi_id INT NOT NULL,
    tipe_denda VARCHAR(100) NOT NULL,
    jumlah_denda DECIMAL(10,2) NOT NULL,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (transaksi_id) REFERENCES transaksi_sewa(id)
) ENGINE=InnoDB;

-- Tabel Stok Kendaraan (History)
CREATE TABLE IF NOT EXISTS stok_kendaraan (
    id INT PRIMARY KEY AUTO_INCREMENT,
    kendaraan_id INT NOT NULL,
    transaksi_sewa_id INT,
    tipe_perubahan VARCHAR(50) NOT NULL,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (kendaraan_id) REFERENCES kendaraan(id),
    FOREIGN KEY (transaksi_sewa_id) REFERENCES transaksi_sewa(id)
) ENGINE=InnoDB;

-- Insert user default
INSERT INTO users (username, password, nama, role) VALUES 
('admin', MD5('admin123'), 'Administrator', 'admin');

INSERT INTO kendaraan (nomor_plat, jenis, merk, model, tahun, warna, kapasitas, harga_sewa_hari, foto, status, keterangan) VALUES
('B 1001 CD', 'Bus', 'Hino', 'RK260', 2020, 'Putih', 47, 500000, 'assets/images/sample_bus1.svg', 'tersedia', 'Bus medium - kapasitas besar'),
('B 1002 CD', 'Bus', 'Volvo', 'B11R', 2021, 'Biru', 50, 550000, 'assets/images/sample_bus2.svg', 'tersedia', 'Bus mewah dengan AC'),
('B 1003 CD', 'Bus', 'Mercedes', 'Oh1621', 2019, 'Putih', 45, 480000, 'assets/images/sample_bus3.svg', 'tersedia', 'Bus double decker'),
('B 1004 CD', 'Bus', 'Isuzu', 'NQR', 2022, 'Kuning', 30, 350000, 'assets/images/sample_bus4.svg', 'tersedia', 'Bus medium'),
('B 1005 CD', 'Bus', 'Toyota', 'Coaster', 2021, 'Silver', 35, 400000, 'assets/images/sample_bus5.svg', 'tersedia', 'Bus medium dengan interior mewah');

-- Index untuk performa
CREATE INDEX idx_pelanggan_id ON transaksi_sewa(pelanggan_id);
CREATE INDEX idx_kendaraan_id ON transaksi_sewa(kendaraan_id);
CREATE INDEX idx_status_sewa ON transaksi_sewa(status_sewa);
