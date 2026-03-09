-- Database: rtsq_db
-- Created for RTSQ - Rumah Tahsin Salman Qurani Website

-- Create database
CREATE DATABASE IF NOT EXISTS rtsq_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE rtsq_db;

-- Table for admin users
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table for news/articles
CREATE TABLE IF NOT EXISTS berita (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    konten TEXT NOT NULL,
    gambar VARCHAR(255),
    kategori ENUM('kegiatan', 'prestasi', 'kurikulum', 'opini') NOT NULL,
    author VARCHAR(100) NOT NULL,
    status ENUM('draft', 'published') DEFAULT 'published',
    views INT DEFAULT 0,
    tanggal DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table for student registrations
CREATE TABLE IF NOT EXISTS pendaftaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_sekolah ENUM('pesantren_utama', 'pesantren_cabang') NOT NULL,
    lembaga ENUM('madrasah', 'smp', 'sd', 'tahfidz') NOT NULL,
    tingkatan ENUM('regular', 'intensive') NOT NULL,
    nama_santri VARCHAR(255) NOT NULL,
    jenis_kelamin ENUM('L', 'P') NOT NULL,
    email VARCHAR(100) NOT NULL,
    telepon VARCHAR(20) NOT NULL,
    telepon_ibu VARCHAR(20) NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    tanggal_daftar DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table for newsletter subscribers
CREATE TABLE IF NOT EXISTS newsletter (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) UNIQUE NOT NULL,
    status ENUM('active', 'unsubscribed') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin user (password: admin123)
INSERT INTO admin (username, password, nama, email) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@rtsq.sch.id')
ON DUPLICATE KEY UPDATE password = password;

-- Insert sample news articles
INSERT INTO berita (judul, slug, konten, kategori, author, status, tanggal) VALUES 
('Penyaluran Bantuan Sembako Ramadhan', 'penyaluran-bantuan-sembako-ramadhan', 'RTSQ kembali menyalurkan bantuan paket sembako kepada masyarakat di sekitar lingkungan sekolah sebagai bagian dari program Ramadhan Berbagi tahun ini. Kegiatan ini melibatkan santri kelas atas dalam pendistribusian paket sembako kepada warga yang membutuhkan.', 'kegiatan', 'Admin RTSQ', 'published', '2024-05-12 10:00:00'),
('Siswa RTSQ Raih Medali Emas OSN', 'siswa-rtsq-raih-medali-emas-osn', 'Alhamdulillah, salah satu santri kami berhasil mengharumkan nama sekolah dengan meraih medali emas pada Olimpiade Sains Nasional tingkat provinsi. Prestasi ini merupakan bukti komitmen RTSQ dalam meningkatkan kualitas pendidikan sains.', 'prestasi', 'Admin RTSQ', 'published', '2024-05-10 14:30:00'),
('Penerapan Kurikulum Merdeka 2024', 'penerapan-kurikulum-merdeka-2024', 'Dalam upaya meningkatkan kualitas pendidikan, RTSQ mulai mengadopsi kurikulum merdeka yang disesuaikan dengan nilai-nilai kepesantrenan. Kurikulum ini diharapkan dapat mengembangkan potensi santri secara optimal.', 'kurikulum', 'Admin RTSQ', 'published', '2024-05-08 09:15:00')
ON DUPLICATE KEY UPDATE judul = judul;

-- Create indexes for better performance
CREATE INDEX idx_berita_kategori ON berita(kategori);
CREATE INDEX idx_berita_status ON berita(status);
CREATE INDEX idx_berita_tanggal ON berita(tanggal);
CREATE INDEX idx_pendaftaran_status ON pendaftaran(status);
CREATE INDEX idx_pendaftaran_tanggal ON pendaftaran(tanggal_daftar);

-- Create view for published news
CREATE VIEW v_berita_published AS
SELECT id, judul, slug, konten, gambar, kategori, author, views, tanggal 
FROM berita 
WHERE status = 'published' 
ORDER BY tanggal DESC;

-- Create view for pending registrations
CREATE VIEW v_pendaftaran_pending AS
SELECT id, nama_santri, lembaga, email, telepon, tanggal_daftar 
FROM pendaftaran 
WHERE status = 'pending' 
ORDER BY tanggal_daftar DESC;
