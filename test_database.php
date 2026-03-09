<?php
require_once 'config/koneksi.php';

// Test database connection
echo "<h1>Database Test</h1>";

if ($conn->connect_error) {
    echo "<p style='color: red'>❌ Connection failed: " . $conn->connect_error . "</p>";
} else {
    echo "<p style='color: green'>✅ Database connection successful</p>";
}

// Check if berita table exists
$result = $conn->query("SHOW TABLES LIKE 'berita'");
if ($result->num_rows > 0) {
    echo "<p style='color: green'>✅ Table 'berita' exists</p>";
    
    // Check table structure
    $structure = $conn->query("DESCRIBE berita");
    echo "<h2>Table Structure:</h2>";
    echo "<table border='1'><tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
    while ($row = $structure->fetch_assoc()) {
        echo "<tr><td>{$row['Field']}</td><td>{$row['Type']}</td><td>{$row['Null']}</td><td>{$row['Key']}</td></tr>";
    }
    echo "</table>";
    
    // Count records
    $count = $conn->query("SELECT COUNT(*) as count FROM berita")->fetch_assoc()['count'];
    echo "<p>Total records in berita table: <strong>$count</strong></p>";
    
    // Show recent records
    if ($count > 0) {
        echo "<h2>Recent Records:</h2>";
        $recent = $conn->query("SELECT id, judul, kategori, status, tanggal FROM berita ORDER BY tanggal DESC LIMIT 5");
        echo "<table border='1'><tr><th>ID</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Tanggal</th></tr>";
        while ($row = $recent->fetch_assoc()) {
            echo "<tr><td>{$row['id']}</td><td>{$row['judul']}</td><td>{$row['kategori']}</td><td>{$row['status']}</td><td>{$row['tanggal']}</td></tr>";
        }
        echo "</table>";
    }
} else {
    echo "<p style='color: red'>❌ Table 'berita' does not exist</p>";
    echo "<p>Creating table...</p>";
    
    // Create table
    $create_table = "CREATE TABLE berita (
        id INT PRIMARY KEY AUTO_INCREMENT,
        judul VARCHAR(255) NOT NULL,
        konten TEXT NOT NULL,
        gambar VARCHAR(255),
        kategori VARCHAR(50) NOT NULL,
        author VARCHAR(100) NOT NULL,
        status ENUM('draft', 'published') DEFAULT 'draft',
        tanggal DATETIME NOT NULL,
        slug VARCHAR(255) UNIQUE,
        views INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($create_table)) {
        echo "<p style='color: green'>✅ Table 'berita' created successfully</p>";
        
        // Insert sample data
        $sample_data = [
            [
                'judul' => 'Berita Test 1',
                'konten' => 'Ini adalah konten berita test pertama.',
                'kategori' => 'kegiatan',
                'author' => 'Admin',
                'status' => 'published',
                'tanggal' => date('Y-m-d H:i:s'),
                'slug' => 'berita-test-1'
            ],
            [
                'judul' => 'Berita Test 2',
                'konten' => 'Ini adalah konten berita test kedua.',
                'kategori' => 'prestasi',
                'author' => 'Admin',
                'status' => 'published',
                'tanggal' => date('Y-m-d H:i:s', strtotime('-1 day')),
                'slug' => 'berita-test-2'
            ]
        ];
        
        foreach ($sample_data as $data) {
            $stmt = $conn->prepare("INSERT INTO berita (judul, konten, kategori, author, status, tanggal, slug) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssss", $data['judul'], $data['konten'], $data['kategori'], $data['author'], $data['status'], $data['tanggal'], $data['slug']);
            $stmt->execute();
        }
        
        echo "<p style='color: green'>✅ Sample data inserted</p>";
    } else {
        echo "<p style='color: red'>❌ Failed to create table: " . $conn->error . "</p>";
    }
}

// Test query
echo "<h2>Test Query:</h2>";
$test_query = "SELECT id, judul, kategori, status FROM berita WHERE status = 'published' ORDER BY tanggal DESC LIMIT 3";
$result = $conn->query($test_query);

if ($result && $result->num_rows > 0) {
    echo "<p style='color: green'>✅ Query successful - Found {$result->num_rows} published articles</p>";
    while ($row = $result->fetch_assoc()) {
        echo "<p>- {$row['judul']} ({$row['kategori']})</p>";
    }
} else {
    echo "<p style='color: orange'>⚠️ No published articles found or query failed</p>";
}

echo "<p><a href='berita.php'>Go to Berita Page</a></p>";
echo "<p><a href='admin/login.php'>Go to Admin Login</a></p>";
?>
