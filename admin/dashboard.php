<?php
require_once __DIR__ . '/../config/koneksi.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

// Get statistics
$total_berita = $conn->query("SELECT COUNT(*) as count FROM berita")->fetch_assoc()['count'];
$total_pendaftaran = $conn->query("SELECT COUNT(*) as count FROM pendaftaran")->fetch_assoc()['count'];
$pendaftar_pending = $conn->query("SELECT COUNT(*) as count FROM pendaftaran WHERE status = 'pending'")->fetch_assoc()['count'];

// Get recent registrations
$recent_registrations = $conn->query("SELECT * FROM pendaftaran ORDER BY tanggal_daftar DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);

// Get recent news
$recent_news = $conn->query("SELECT * FROM berita ORDER BY tanggal DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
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
    <title>Dashboard - Admin RTSQ</title>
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
                <a href="dashboard.php" class="block px-4 py-2 text-sm font-medium text-white bg-primary">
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
                <a href="pengaturan.php" class="block px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">
                    <span class="material-symbols-outlined text-lg align-middle mr-2">settings</span>
                    Pengaturan
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-8">
            <!-- Page Title -->
            <div class="mb-8">
                <h1 class="text-2xl font-bold text-slate-900">Dashboard</h1>
                <p class="text-slate-600">Ringkasan data dan aktivitas terkini</p>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-primary/10 rounded-lg">
                            <span class="material-symbols-outlined text-primary text-2xl">article</span>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-slate-600">Total Berita</p>
                            <p class="text-2xl font-bold text-slate-900"><?php echo $total_berita; ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-blue-100 rounded-lg">
                            <span class="material-symbols-outlined text-blue-600 text-2xl">people</span>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-slate-600">Total Pendaftar</p>
                            <p class="text-2xl font-bold text-slate-900"><?php echo $total_pendaftaran; ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-yellow-100 rounded-lg">
                            <span class="material-symbols-outlined text-yellow-600 text-2xl">pending</span>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-slate-600">Menunggu Verifikasi</p>
                            <p class="text-2xl font-bold text-slate-900"><?php echo $pendaftar_pending; ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Recent Registrations -->
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b">
                        <h2 class="text-lg font-semibold text-slate-900">Pendaftaran Terbaru</h2>
                    </div>
                    <div class="p-6">
                        <?php if (empty($recent_registrations)): ?>
                            <p class="text-slate-500 text-center py-4">Belum ada pendaftaran</p>
                        <?php else: ?>
                            <div class="space-y-4">
                                <?php foreach ($recent_registrations as $reg): ?>
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="font-medium text-slate-900"><?php echo htmlspecialchars($reg['nama_santri']); ?></p>
                                            <p class="text-sm text-slate-500"><?php echo htmlspecialchars($reg['lembaga']); ?> • <?php echo format_date($reg['tanggal_daftar']); ?></p>
                                        </div>
                                        <span class="px-2 py-1 text-xs font-medium rounded-full <?php echo $reg['status'] == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800'; ?>">
                                            <?php echo ucfirst($reg['status']); ?>
                                        </span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Recent News -->
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b">
                        <h2 class="text-lg font-semibold text-slate-900">Berita Terbaru</h2>
                    </div>
                    <div class="p-6">
                        <?php if (empty($recent_news)): ?>
                            <p class="text-slate-500 text-center py-4">Belum ada berita</p>
                        <?php else: ?>
                            <div class="space-y-4">
                                <?php foreach ($recent_news as $news): ?>
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="font-medium text-slate-900"><?php echo htmlspecialchars($news['judul']); ?></p>
                                            <p class="text-sm text-slate-500"><?php echo format_date($news['tanggal']); ?></p>
                                        </div>
                                        <span class="px-2 py-1 text-xs font-medium rounded-full bg-primary/10 text-primary">
                                            <?php echo htmlspecialchars($news['kategori']); ?>
                                        </span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
