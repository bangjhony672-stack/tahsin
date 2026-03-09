<?php
session_start();
require_once 'config/koneksi.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    echo "<p style='color: red'>❌ Admin not logged in. Please <a href='admin/login.php'>login</a> first.</p>";
    exit;
}

echo "<h1>Test Tambah Berita Form</h1>";

// Test session
echo "<p>Admin Session: " . $_SESSION['admin_nama'] . " (ID: " . $_SESSION['admin_id'] . ")</p>";

// Test form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<h2>POST Data Received:</h2>";
    echo "<pre>" . print_r($_POST, true) . "</pre>";
    
    echo "<h2>FILES Data:</h2>";
    echo "<pre>" . print_r($_FILES, true) . "</pre>";
    
    // Test database insertion
    $judul = clean_input($_POST['judul'] ?? 'Test Judul');
    $konten = $_POST['konten'] ?? 'Test konten berita';
    $kategori = clean_input($_POST['kategori'] ?? 'kegiatan');
    $author = clean_input($_POST['author'] ?? $_SESSION['admin_nama']);
    $status = clean_input($_POST['status'] ?? 'published');
    $slug = slugify($judul);
    $tanggal = date('Y-m-d H:i:s');
    
    echo "<h3>Processed Data:</h3>";
    echo "<p>Judul: $judul</p>";
    echo "<p>Kategori: $kategori</p>";
    echo "<p>Author: $author</p>";
    echo "<p>Status: $status</p>";
    echo "<p>Slug: $slug</p>";
    echo "<p>Konten length: " . strlen($konten) . " characters</p>";
    
    // Test database insertion
    $stmt = $conn->prepare("INSERT INTO berita (judul, konten, kategori, author, status, tanggal, slug) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $judul, $konten, $kategori, $author, $status, $tanggal, $slug);
    
    if ($stmt->execute()) {
        echo "<p style='color: green; font-weight: bold;'>✅ Berita berhasil disimpan dengan ID: " . $conn->insert_id . "</p>";
        echo "<p><a href='berita.php'>Lihat berita di halaman publik</a></p>";
    } else {
        echo "<p style='color: red; font-weight: bold;'>❌ Gagal menyimpan: " . $stmt->error . "</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Test Tambah Berita</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, textarea, select { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
        button { background: #6e9966; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #5a7d55; }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
    </style>
</head>
<body>
    <h2>Form Tambah Berita Test</h2>
    
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="judul">Judul Berita:</label>
            <input type="text" id="judul" name="judul" required placeholder="Masukkan judul berita">
        </div>
        
        <div class="form-group">
            <label for="konten">Konten Berita:</label>
            <textarea id="konten" name="konten" rows="10" required placeholder="Tulis konten berita di sini..."></textarea>
        </div>
        
        <div class="form-group">
            <label for="kategori">Kategori:</label>
            <select id="kategori" name="kategori" required>
                <option value="">Pilih Kategori</option>
                <option value="kegiatan">Kegiatan</option>
                <option value="prestasi">Prestasi</option>
                <option value="kurikulum">Kurikulum</option>
                <option value="opini">Opini</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="author">Penulis:</label>
            <input type="text" id="author" name="author" value="<?php echo htmlspecialchars($_SESSION['admin_nama']); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="status">Status:</label>
            <select id="status" name="status" required>
                <option value="draft">Draft</option>
                <option value="published" selected>Terbit</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="gambar">Gambar (opsional):</label>
            <input type="file" id="gambar" name="gambar" accept="image/*">
        </div>
        
        <button type="submit">Simpan Berita Test</button>
    </form>
    
    <p><a href="admin/dashboard.php">Kembali ke Dashboard</a></p>
</body>
</html>
