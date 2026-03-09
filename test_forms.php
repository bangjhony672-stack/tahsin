<?php
require_once 'config/koneksi.php';

// Test database connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "✅ Database connection successful<br>";
}

// Test if tables exist
$tables = ['berita', 'pendaftaran', 'admin'];
foreach ($tables as $table) {
    $result = $conn->query("SHOW TABLES LIKE '$table'");
    if ($result->num_rows > 0) {
        echo "✅ Table '$table' exists<br>";
    } else {
        echo "❌ Table '$table' does not exist<br>";
    }
}

// Test session
session_start();
echo "✅ Session started<br>";

// Test form submission simulation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "✅ POST data received<br>";
    echo "POST data: " . json_encode($_POST) . "<br>";
} else {
    echo "ℹ️ No POST data received<br>";
}

// Test file upload
if (isset($_FILES['test'])) {
    echo "✅ File upload working<br>";
} else {
    echo "ℹ️ No file uploaded<br>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Test</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-8">
    <div class="max-w-md mx-auto">
        <h1 class="text-2xl font-bold mb-4">Form Test</h1>
        
        <!-- Test Registration Form -->
        <form method="POST" action="test_forms.php" class="space-y-4 bg-white p-6 rounded-lg shadow">
            <h2 class="text-lg font-semibold">Test Registration Form</h2>
            <input type="text" name="test_name" placeholder="Name" class="w-full p-2 border rounded">
            <input type="email" name="test_email" placeholder="Email" class="w-full p-2 border rounded">
            <button type="submit" class="w-full bg-blue-500 text-white p-2 rounded hover:bg-blue-600">
                Submit Test
            </button>
        </form>
        
        <!-- Test File Upload -->
        <form method="POST" action="test_forms.php" enctype="multipart/form-data" class="mt-6 space-y-4 bg-white p-6 rounded-lg shadow">
            <h2 class="text-lg font-semibold">Test File Upload</h2>
            <input type="text" name="judul" placeholder="Judul" class="w-full p-2 border rounded">
            <input type="file" name="test" class="w-full p-2 border rounded">
            <button type="submit" class="w-full bg-green-500 text-white p-2 rounded hover:bg-green-600">
                Upload Test
            </button>
        </form>
    </div>
</body>
</html>
