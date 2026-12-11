CREATE DATABASE IF NOT EXISTS db_peminjaman
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_peminjaman;

CREATE TABLE IF NOT EXISTS peminjaman (
    id_pinjam INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_peminjam VARCHAR(100) NOT NULL,
    kelas_bagian VARCHAR(60) DEFAULT NULL,
    nama_barang VARCHAR(120) NOT NULL,
    jumlah INT UNSIGNED NOT NULL,
    kondisi_pinjam ENUM('Baik','Rusak Ringan','Rusak') NOT NULL DEFAULT 'Baik',
    tanggal_pinjam DATE NOT NULL,
    rencana_kembali DATE DEFAULT NULL,
    tanggal_kembali DATE DEFAULT NULL,
    kondisi_kembali ENUM('Baik','Rusak Ringan','Rusak','Belum diperiksa') DEFAULT NULL,
    status ENUM('Dipinjam','Kembali') NOT NULL DEFAULT 'Dipinjam',
    keterangan TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_tanggal_pinjam (tanggal_pinjam)
);

INSERT INTO peminjaman
(nama_peminjam, kelas_bagian, nama_barang, jumlah, kondisi_pinjam,
 tanggal_pinjam, rencana_kembali, status, keterangan)
VALUES
('Andi', 'X PPLG', 'Laptop', 1, 'Baik', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 1 DAY), 'Dipinjam', 'Contoh data'),
('Budi', 'XI RPL B', 'Proyektor', 1, 'Baik', CURDATE(), CURDATE(), 'Kembali', 'Contoh data');
