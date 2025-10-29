-- ========================================
-- DATABASE SCHEMA: ZENERGY
-- Sistem Catatan Listrik
-- ========================================

CREATE DATABASE IF NOT EXISTS zenergy_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE zenergy_db;

-- Tabel Utama: Catatan Listrik Harian
CREATE TABLE catatan_listrik (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATE NOT NULL,
    harga_per_kwh DECIMAL(10,2) NOT NULL COMMENT 'Harga per kWh dalam rupiah',
    daya_rumah INT NOT NULL COMMENT 'Daya listrik rumah dalam VA',
    total_biaya_harian DECIMAL(12,2) DEFAULT 0 COMMENT 'Total biaya listrik per hari',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_tanggal (tanggal)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Detail: Alat-alat Listrik per Catatan
CREATE TABLE alat_listrik (
    id INT AUTO_INCREMENT PRIMARY KEY,
    catatan_id INT NOT NULL,
    nama_alat VARCHAR(100) NOT NULL,
    daya_watt INT NOT NULL COMMENT 'Daya alat dalam watt',
    jumlah INT NOT NULL DEFAULT 1 COMMENT 'Jumlah alat yang digunakan',
    durasi_jam INT NOT NULL DEFAULT 0,
    durasi_menit INT NOT NULL DEFAULT 0,
    biaya DECIMAL(10,2) NOT NULL COMMENT 'Biaya per alat (dihitung otomatis)',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (catatan_id) REFERENCES catatan_listrik(id) ON DELETE CASCADE,
    INDEX idx_catatan (catatan_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- SAMPLE DATA UNTUK TESTING
-- ========================================

-- Data Oktober 2025
INSERT INTO catatan_listrik (tanggal, harga_per_kwh, daya_rumah, total_biaya_harian) VALUES
('2025-10-17', 1444.70, 1300, 24000),
('2025-10-16', 1444.70, 1300, 24000);

-- Data alat untuk tanggal 17 Oktober 2025
INSERT INTO alat_listrik (catatan_id, nama_alat, daya_watt, jumlah, durasi_jam, durasi_menit, biaya) VALUES
(1, 'Lampu', 15, 1, 10, 0, 3000),
(1, 'Kulkas', 15, 1, 10, 20, 3000),
(1, 'Air Conditioner', 15, 1, 10, 20, 3000),
(1, 'Wifi', 15, 1, 10, 20, 3000),
(1, 'Rice Cooker', 15, 1, 10, 20, 3000),
(1, 'Kipas Angin', 15, 1, 10, 20, 3000),
(1, 'Mesin Cuci', 15, 1, 10, 20, 3000),
(1, 'Televisi', 15, 1, 10, 20, 3000);

-- Data alat untuk tanggal 16 Oktober 2025
INSERT INTO alat_listrik (catatan_id, nama_alat, daya_watt, jumlah, durasi_jam, durasi_menit, biaya) VALUES
(2, 'Lampu', 15, 1, 10, 0, 3000),
(2, 'Kulkas', 15, 1, 10, 20, 3000),
(2, 'Air Conditioner', 15, 1, 10, 20, 3000),
(2, 'Wifi', 15, 1, 10, 20, 3000);