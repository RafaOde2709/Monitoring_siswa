-- ============================================
-- SAMS - Sistem Monitoring Kegiatan Siswa
-- Database Schema
-- ============================================

CREATE DATABASE IF NOT EXISTS sams_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sams_db;

-- 1. Users (Admin & Super Admin)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'super_admin') NOT NULL DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Siswa
CREATE TABLE siswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nis VARCHAR(20) UNIQUE NOT NULL,
    nama VARCHAR(100) NOT NULL,
    kelas VARCHAR(30) NOT NULL,
    regu VARCHAR(50) DEFAULT NULL,
    jenis_kelamin ENUM('L', 'P') NOT NULL DEFAULT 'L',
    no_telepon VARCHAR(20) DEFAULT NULL,
    alamat TEXT DEFAULT NULL,
    foto VARCHAR(255) DEFAULT NULL,
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. Rabuan (Rapat Rutin)
CREATE TABLE rabuan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATE NOT NULL,
    judul VARCHAR(200) NOT NULL,
    deskripsi TEXT DEFAULT NULL,
    notulensi_path VARCHAR(500) DEFAULT NULL,
    drive_link VARCHAR(500) DEFAULT NULL,
    uploaded_by INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 4. Mentoring
CREATE TABLE mentoring (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATE NOT NULL,
    judul_materi VARCHAR(200) NOT NULL,
    pengisi_materi VARCHAR(100) NOT NULL,
    bahan_ajar_path VARCHAR(500) DEFAULT NULL,
    kebutuhan_logistik TEXT DEFAULT NULL,
    catatan TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 5. Timeline Kegiatan
CREATE TABLE timeline (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    jenis ENUM('rabuan', 'mentoring', 'operasional', 'binjas', 'lainnya') NOT NULL,
    tanggal_mulai DATE NOT NULL,
    tanggal_selesai DATE DEFAULT NULL,
    deskripsi TEXT DEFAULT NULL,
    warna VARCHAR(7) DEFAULT '#3b82f6',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 6. Operasional Master
CREATE TABLE operasional (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    tanggal_mulai DATE NOT NULL,
    tanggal_selesai DATE DEFAULT NULL,
    lokasi VARCHAR(200) DEFAULT NULL,
    status ENUM('pra', 'aktif', 'pasca', 'selesai') DEFAULT 'pra',
    deskripsi TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 7. Pra-Operasional
CREATE TABLE pra_operasional (
    id INT AUTO_INCREMENT PRIMARY KEY,
    operasional_id INT NOT NULL,
    perencanaan TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (operasional_id) REFERENCES operasional(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE pra_peralatan_pribadi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pra_id INT NOT NULL,
    nama_alat VARCHAR(100) NOT NULL,
    jumlah INT DEFAULT 1,
    status ENUM('tersedia', 'tidak_tersedia') DEFAULT 'tersedia',
    FOREIGN KEY (pra_id) REFERENCES pra_operasional(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE pra_peralatan_regu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pra_id INT NOT NULL,
    nama_alat VARCHAR(100) NOT NULL,
    jumlah INT DEFAULT 1,
    regu VARCHAR(50) DEFAULT NULL,
    status ENUM('tersedia', 'tidak_tersedia') DEFAULT 'tersedia',
    FOREIGN KEY (pra_id) REFERENCES pra_operasional(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE pra_perbekalan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pra_id INT NOT NULL,
    nama_item VARCHAR(100) NOT NULL,
    jumlah INT DEFAULT 1,
    regu VARCHAR(50) DEFAULT NULL,
    FOREIGN KEY (pra_id) REFERENCES pra_operasional(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE pra_peserta (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pra_id INT NOT NULL,
    siswa_id INT NOT NULL,
    regu VARCHAR(50) DEFAULT NULL,
    keterangan TEXT DEFAULT NULL,
    FOREIGN KEY (pra_id) REFERENCES pra_operasional(id) ON DELETE CASCADE,
    FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 8. Operasional Laporan
CREATE TABLE operasional_laporan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    operasional_id INT NOT NULL,
    judul VARCHAR(200) DEFAULT NULL,
    laporan_path VARCHAR(500) DEFAULT NULL,
    drive_link VARCHAR(500) DEFAULT NULL,
    uploaded_by INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (operasional_id) REFERENCES operasional(id) ON DELETE CASCADE,
    FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 9. Pasca-Operasional
CREATE TABLE pasca_operasional (
    id INT AUTO_INCREMENT PRIMARY KEY,
    operasional_id INT NOT NULL,
    catatan TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (operasional_id) REFERENCES operasional(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE pasca_checklist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pasca_id INT NOT NULL,
    nama_alat VARCHAR(100) NOT NULL,
    jenis ENUM('pribadi', 'regu') NOT NULL,
    kondisi ENUM('layak', 'tidak_layak', 'butuh_perbaikan') DEFAULT 'layak',
    catatan TEXT DEFAULT NULL,
    FOREIGN KEY (pasca_id) REFERENCES pasca_operasional(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 10. Bina Jasmani - Sesi
CREATE TABLE binjas_sesi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATE NOT NULL,
    jenis_latihan VARCHAR(100) NOT NULL,
    deskripsi TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 11. Bina Jasmani - Standar Nilai
CREATE TABLE binjas_standar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jenis_latihan VARCHAR(100) NOT NULL,
    satuan VARCHAR(30) DEFAULT NULL,
    nilai_kurang DECIMAL(10,2) DEFAULT NULL,
    nilai_cukup DECIMAL(10,2) DEFAULT NULL,
    nilai_baik DECIMAL(10,2) DEFAULT NULL,
    nilai_sangat_baik DECIMAL(10,2) DEFAULT NULL,
    keterangan TEXT DEFAULT NULL
) ENGINE=InnoDB;

-- 12. Bina Jasmani - Nilai Siswa
CREATE TABLE binjas_nilai (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sesi_id INT NOT NULL,
    siswa_id INT NOT NULL,
    nilai DECIMAL(10,2) NOT NULL,
    catatan TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sesi_id) REFERENCES binjas_sesi(id) ON DELETE CASCADE,
    FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 13. Kehadiran
CREATE TABLE kehadiran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    siswa_id INT NOT NULL,
    jenis ENUM('rabuan', 'mentoring', 'binjas') NOT NULL,
    kegiatan_id INT DEFAULT NULL,
    status ENUM('hadir', 'izin', 'sakit', 'alpha') NOT NULL DEFAULT 'hadir',
    tanggal DATE NOT NULL,
    catatan TEXT DEFAULT NULL,
    FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 14. System Settings
CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    key_name VARCHAR(100) UNIQUE NOT NULL,
    value TEXT DEFAULT NULL,
    updated_by INT DEFAULT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- SEED DATA
-- ============================================

-- Default Super Admin (password: superadmin123)
INSERT INTO users (username, password_hash, full_name, role) VALUES
('superadmin', '$2y$10$3OWQ5T6Q.qLMFT2fbY.wmevuZ2C8Mz1DLkxBctO9mUSmGoGzecUJe', 'Super Administrator', 'super_admin');

-- Default Bina Jasmani Standards
INSERT INTO binjas_standar (jenis_latihan, satuan, nilai_kurang, nilai_cukup, nilai_baik, nilai_sangat_baik, keterangan) VALUES
('Lari 2.4 KM', 'menit', 16.00, 14.00, 12.00, 10.00, 'Waktu tempuh (semakin kecil semakin baik)'),
('Push Up', 'kali', 20.00, 30.00, 40.00, 50.00, 'Jumlah dalam 1 menit'),
('Sit Up', 'kali', 20.00, 30.00, 40.00, 50.00, 'Jumlah dalam 1 menit'),
('Pull Up', 'kali', 3.00, 6.00, 10.00, 15.00, 'Jumlah maksimal'),
('Shuttle Run', 'detik', 14.00, 12.50, 11.00, 10.00, 'Waktu tempuh (semakin kecil semakin baik)'),
('Lari Sprint 100M', 'detik', 16.00, 14.00, 13.00, 12.00, 'Waktu tempuh (semakin kecil semakin baik)');

-- Default Settings
INSERT INTO settings (key_name, value) VALUES
('app_name', 'SAMS - Sistem Monitoring Kegiatan Siswa'),
('upload_path_notulensi', 'assets/uploads/notulensi/'),
('upload_path_bahan_ajar', 'assets/uploads/bahan_ajar/'),
('upload_path_laporan', 'assets/uploads/laporan/'),
('drive_folder_id', ''),
('max_upload_size', '10485760');
