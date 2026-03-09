<?php
require_once __DIR__ . '/../config/koneksi.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

// Handle settings update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $site_name = clean_input($_POST['site_name'] ?? '');
    $site_description = clean_input($_POST['site_description'] ?? '');
    $contact_email = clean_input($_POST['contact_email'] ?? '');
    $contact_phone = clean_input($_POST['contact_phone'] ?? '');
    $contact_address = clean_input($_POST['contact_address'] ?? '');
    
    // Update settings in database (create settings table if not exists)
    $conn->query("CREATE TABLE IF NOT EXISTS settings (
        id INT PRIMARY KEY AUTO_INCREMENT,
        setting_key VARCHAR(100) UNIQUE,
        setting_value TEXT,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");
    
    // Update each setting
    $settings = [
        'site_name' => $site_name,
        'site_description' => $site_description,
        'contact_email' => $contact_email,
        'contact_phone' => $contact_phone,
        'contact_address' => $contact_address
    ];
    
    foreach ($settings as $key => $value) {
        $stmt = $conn->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
        $stmt->bind_param("sss", $key, $value, $value);
        $stmt->execute();
    }
    
    $success_message = "Pengaturan berhasil diperbarui!";
}

// Get current settings
$settings = [];
$result = $conn->query("SELECT setting_key, setting_value FROM settings");
while ($row = $result->fetch_assoc()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

// Default values
$site_name = $settings['site_name'] ?? 'RTS Q - Rumah Tahsin Salman Qurani';
$site_description = $settings['site_description'] ?? 'Lembaga pendidikan Islam modern yang berkomitmen mencetak generasi Qur\'ani unggul';
$contact_email = $settings['contact_email'] ?? 'info@rtsq.sch.id';
$contact_phone = $settings['contact_phone'] ?? '0813-1636-4038';
$contact_address = $settings['contact_address'] ?? 'Dsn.Brobot, RT.01/RW.03, Dusun I, Tambaksogra, Kec. Sumbang';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        "primary": "#6e9966",
                    },
                    fontFamily: {
                        "display": ["Inter", "sans-serif"]
                    },
                },
            },
        }
    </script>
    <title>Pengaturan - Admin RTSQ</title>
</head>
<body class="bg-slate-50 font-display">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center">
                            <span class="material-symbols-outlined text-white text-lg">mosque</span>
                        </div>
                    </div>
                    <h1 class="ml-3 text-xl font-semibold text-slate-900">Admin RTSQ</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-slate-600">Selamat datang, <?php echo htmlspecialchars($_SESSION['admin_nama']); ?></span>
                    <a href="logout.php" class="text-sm text-red-600 hover:text-red-800">Logout</a>
                </div>
            </div>
        </div>
    </header>

    <div class="flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-white shadow-sm h-screen sticky top-0">
            <nav class="mt-8">
                <a href="dashboard.php" class="block px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">
                    <span class="material-symbols-outlined text-lg align-middle mr-2">dashboard</span>
                    Dashboard
                </a>
                <a href="tambah_berita.php" class="block px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">
                    <span class="material-symbols-outlined text-lg align-middle mr-2">add_circle</span>
                    Tambah Berita
                </a>
                <a href="pendaftaran.php" class="block px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">
                    <span class="material-symbols-outlined text-lg align-middle mr-2">people</span>
                    Pendaftaran
                </a>
                <a href="pengaturan.php" class="block px-4 py-2 text-sm font-medium text-white bg-primary">
                    <span class="material-symbols-outlined text-lg align-middle mr-2">settings</span>
                    Pengaturan
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-8">
            <!-- Page Title -->
            <div class="mb-8">
                <h1 class="text-2xl font-bold text-slate-900">Pengaturan</h1>
                <p class="text-slate-600">Kelola pengaturan situs web</p>
            </div>

            <!-- Success Message -->
            <?php if (isset($success_message)): ?>
            <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                <?php echo $success_message; ?>
            </div>
            <?php endif; ?>

            <!-- Settings Form -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-slate-200">
                    <h2 class="text-lg font-semibold text-slate-900">Pengaturan Umum</h2>
                </div>
                
                <form method="POST" class="p-6 space-y-6">
                    <!-- Site Information -->
                    <div class="space-y-4">
                        <h3 class="text-lg font-medium text-slate-900">Informasi Situs</h3>
                        
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Nama Situs</label>
                            <input type="text" name="site_name" value="<?php echo htmlspecialchars($site_name); ?>"
                                   class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Deskripsi Situs</label>
                            <textarea name="site_description" rows="3"
                                      class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"><?php echo htmlspecialchars($site_description); ?></textarea>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div class="space-y-4">
                        <h3 class="text-lg font-medium text-slate-900">Informasi Kontak</h3>
                        
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Email Kontak</label>
                            <input type="email" name="contact_email" value="<?php echo htmlspecialchars($contact_email); ?>"
                                   class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Telepon</label>
                            <input type="tel" name="contact_phone" value="<?php echo htmlspecialchars($contact_phone); ?>"
                                   class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Alamat</label>
                            <textarea name="contact_address" rows="2"
                                      class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"><?php echo htmlspecialchars($contact_address); ?></textarea>
                        </div>
                    </div>

                    <!-- System Information -->
                    <div class="space-y-4">
                        <h3 class="text-lg font-medium text-slate-900">Informasi Sistem</h3>
                        
                        <div class="bg-slate-50 p-4 rounded-lg">
                            <div class="grid grid-cols-2 gap-4 text-sm">
                                <div>
                                    <span class="font-medium text-slate-700">PHP Version:</span>
                                    <span class="text-slate-600"><?php echo PHP_VERSION; ?></span>
                                </div>
                                <div>
                                    <span class="font-medium text-slate-700">MySQL Version:</span>
                                    <span class="text-slate-600"><?php echo $conn->server_info; ?></span>
                                </div>
                                <div>
                                    <span class="font-medium text-slate-700">Server Time:</span>
                                    <span class="text-slate-600"><?php echo date('Y-m-d H:i:s'); ?></span>
                                </div>
                                <div>
                                    <span class="font-medium text-slate-700">Admin Session:</span>
                                    <span class="text-slate-600"><?php echo $_SESSION['admin_nama']; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-4">
                        <button type="submit" class="bg-primary text-white px-6 py-2 rounded-lg font-medium hover:bg-primary/90 transition-colors">
                            Simpan Pengaturan
                        </button>
                    </div>
                </form>
            </div>

            <!-- Database Statistics -->
            <div class="mt-8 bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-slate-200">
                    <h2 class="text-lg font-semibold text-slate-900">Statistik Database</h2>
                </div>
                
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                        <div>
                            <div class="text-sm text-slate-600">Total Berita</div>
                            <div class="text-2xl font-bold text-slate-900">
                                <?php echo $conn->query("SELECT COUNT(*) as count FROM berita")->fetch_assoc()['count']; ?>
                            </div>
                        </div>
                        
                        <div>
                            <div class="text-sm text-slate-600">Total Pendaftar</div>
                            <div class="text-2xl font-bold text-slate-900">
                                <?php echo $conn->query("SELECT COUNT(*) as count FROM pendaftaran")->fetch_assoc()['count']; ?>
                            </div>
                        </div>
                        
                        <div>
                            <div class="text-sm text-slate-600">Total Admin</div>
                            <div class="text-2xl font-bold text-slate-900">
                                <?php echo $conn->query("SELECT COUNT(*) as count FROM admin")->fetch_assoc()['count']; ?>
                            </div>
                        </div>
                        
                        <div>
                            <div class="text-sm text-slate-600">Database Size</div>
                            <div class="text-2xl font-bold text-slate-900">
                                <?php
                                $size = $conn->query("SELECT ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) AS size FROM information_schema.tables WHERE table_schema = 'rtsq_db'")->fetch_assoc();
                                echo $size['size'] ?? 0 . ' MB';
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
