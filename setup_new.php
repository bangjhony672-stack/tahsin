<?php
require_once 'config/koneksi.php';

echo "<!DOCTYPE html>
<html>
<head>
    <title>Setup RTSQ</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
        .success { color: green; }
        .error { color: red; }
        .info { color: blue; }
        button { padding: 10px 20px; background: #6e9966; color: white; border: none; cursor: pointer; margin: 10px 5px; }
    </style>
</head>
<body>
    <h1>🏫 Setup Database RTSQ</h1>";

try {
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
    echo "<p class='success'>✅ Tabel admin berhasil dibuat</p>";
    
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
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->query($sql_berita);
    echo "<p class='success'>✅ Tabel berita berhasil dibuat</p>";
    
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
    echo "<p class='success'>✅ Tabel pendaftaran berhasil dibuat</p>";
    
    // Insert or update admin user
    $admin_username = 'admin';
    $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
    $admin_nama = 'Administrator';
    $admin_email = 'admin@rtsq.sch.id';
    
    // Delete existing admin if any
    $conn->query("DELETE FROM admin WHERE username = 'admin'");
    
    // Insert new admin
    $insert_admin = $conn->prepare("INSERT INTO admin (username, password, nama, email) VALUES (?, ?, ?, ?)");
    $insert_admin->bind_param("ssss", $admin_username, $admin_password, $admin_nama, $admin_email);
    $insert_admin->execute();
    echo "<p class='success'>✅ Admin user berhasil dibuat/diperbarui</p>";
    
    // Insert sample news
    $conn->query("DELETE FROM berita WHERE slug IN ('penyaluran-bantuan-sembako-ramadhan', 'siswa-rtsq-raih-medali-emas-osn', 'penerapan-kurikulum-merdeka-2024')");
    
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
        $insert_news = $conn->prepare("INSERT INTO berita (judul, slug, konten, kategori, author, status, tanggal) VALUES (?, ?, ?, ?, ?, 'published', ?)");
        $insert_news->bind_param("ssssss", $news['judul'], $news['slug'], $news['konten'], $news['kategori'], $news['author'], $news['tanggal']);
        $insert_news->execute();
    }
    echo "<p class='success'>✅ Sample berita berhasil dimasukkan</p>";
    
    echo "<div class='info'>
        <h2>✅ Setup Database Selesai!</h2>
        <p><strong>Login Admin:</strong></p>
        <ul>
            <li>Username: <code>admin</code></li>
            <li>Password: <code>admin123</code></li>
        </ul>
        <p><a href='admin/login.php'><button>🔐 Login Admin Panel</button></a></p>
        <p><a href='index.php'><button>🏠 Lihat Website</button></a></p>
    </div>";
    
} catch (Exception $e) {
    echo "<p class='error'>❌ Error: " . $e->getMessage() . "</p>";
    echo "<p class='error'>Pastikan MySQL sudah berjalan dan user 'root'@'localhost' ada.</p>";
}

echo "</body></html>";
?>
