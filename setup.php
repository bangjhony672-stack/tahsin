<?php
require_once 'config/koneksi.php';

echo "<h1>Setup Database RTSQ</h1>";

try {
    // Create database if not exists
    $conn->query("CREATE DATABASE IF NOT EXISTS rtsq_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $conn->select_db('rtsq_db');
    
    echo "<p>✅ Database 'rtsq_db' berhasil dibuat/dipilih</p>";
    
    // Create admin table
    $sql_admin = "CREATE TABLE IF NOT EXISTS admin (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        nama VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->query($sql_admin);
    echo "<p>✅ Tabel 'admin' berhasil dibuat</p>";
    
    // Create berita table
    $sql_berita = "CREATE TABLE IF NOT EXISTS berita (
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
    )";
    $conn->query($sql_berita);
    echo "<p>✅ Tabel 'berita' berhasil dibuat</p>";
    
    // Create pendaftaran table
    $sql_pendaftaran = "CREATE TABLE IF NOT EXISTS pendaftaran (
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
    )";
    $conn->query($sql_pendaftaran);
    echo "<p>✅ Tabel 'pendaftaran' berhasil dibuat</p>";
    
    // Create newsletter table
    $sql_newsletter = "CREATE TABLE IF NOT EXISTS newsletter (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(100) UNIQUE NOT NULL,
        status ENUM('active', 'unsubscribed') DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->query($sql_newsletter);
    echo "<p>✅ Tabel 'newsletter' berhasil dibuat</p>";
    
    // Insert default admin user
    $admin_username = 'admin';
    $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
    $admin_nama = 'Administrator';
    $admin_email = 'admin@rtsq.sch.id';
    
    // Check if admin already exists
    $check_admin = $conn->prepare("SELECT id FROM admin WHERE username = ?");
    $check_admin->bind_param("s", $admin_username);
    $check_admin->execute();
    
    if ($check_admin->get_result()->num_rows === 0) {
        $insert_admin = $conn->prepare("INSERT INTO admin (username, password, nama, email) VALUES (?, ?, ?, ?)");
        $insert_admin->bind_param("ssss", $admin_username, $admin_password, $admin_nama, $admin_email);
        $insert_admin->execute();
        echo "<p>✅ Admin user berhasil dibuat</p>";
        echo "<p><strong>Username:</strong> admin</p>";
        echo "<p><strong>Password:</strong> admin123</p>";
    } else {
        echo "<p>ℹ️ Admin user sudah ada</p>";
    }
    
    // Insert sample news
    $sample_news = [
        [
            'judul' => 'Penyaluran Bantuan Sembako Ramadhan',
            'slug' => 'penyaluran-bantuan-sembako-ramadhan',
            'konten' => 'RTSQ kembali menyalurkan bantuan paket sembako kepada masyarakat di sekitar lingkungan sekolah sebagai bagian dari program Ramadhan Berbagi tahun ini.',
            'kategori' => 'kegiatan',
            'author' => 'Admin RTSQ',
            'tanggal' => '2024-05-12 10:00:00'
        ],
        [
            'judul' => 'Siswa RTSQ Raih Medali Emas OSN',
            'slug' => 'siswa-rtsq-raih-medali-emas-osn',
            'konten' => 'Alhamdulillah, salah satu santri kami berhasil mengharumkan nama sekolah dengan meraih medali emas pada Olimpiade Sains Nasional tingkat provinsi.',
            'kategori' => 'prestasi',
            'author' => 'Admin RTSQ',
            'tanggal' => '2024-05-10 14:30:00'
        ],
        [
            'judul' => 'Penerapan Kurikulum Merdeka 2024',
            'slug' => 'penerapan-kurikulum-merdeka-2024',
            'konten' => 'Dalam upaya meningkatkan kualitas pendidikan, RTSQ mulai mengadopsi kurikulum merdeka yang disesuaikan dengan nilai-nilai kepesantrenan.',
            'kategori' => 'kurikulum',
            'author' => 'Admin RTSQ',
            'tanggal' => '2024-05-08 09:15:00'
        ]
    ];
    
    foreach ($sample_news as $news) {
        $check_news = $conn->prepare("SELECT id FROM berita WHERE slug = ?");
        $check_news->bind_param("s", $news['slug']);
        $check_news->execute();
        
        if ($check_news->get_result()->num_rows === 0) {
            $insert_news = $conn->prepare("INSERT INTO berita (judul, slug, konten, kategori, author, status, tanggal) VALUES (?, ?, ?, ?, ?, 'published', ?)");
            $insert_news->bind_param("ssssss", $news['judul'], $news['slug'], $news['konten'], $news['kategori'], $news['author'], $news['tanggal']);
            $insert_news->execute();
        }
    }
    echo "<p>✅ Sample berita berhasil dimasukkan</p>";
    
    echo "<h2>✅ Setup Database Selesai!</h2>";
    echo "<p><a href='admin/login.php'>Klik di sini untuk login ke admin panel</a></p>";
    echo "<p><a href='index.php'>Klik di sini untuk melihat website</a></p>";
    
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
    echo "<p>Pastikan MySQL sudah berjalan dan konfigurasi database di config/koneksi.php benar.</p>";
}
?>
