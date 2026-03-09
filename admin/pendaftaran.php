<?php
require_once __DIR__ . '/../config/koneksi.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

// Handle actions
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    
    if ($action === 'approve' && $id > 0) {
        $stmt = $conn->prepare("UPDATE pendaftaran SET status = 'approved' WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        header('Location: pendaftaran.php?success=approved');
        exit;
    } elseif ($action === 'reject' && $id > 0) {
        $stmt = $conn->prepare("UPDATE pendaftaran SET status = 'rejected' WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        header('Location: pendaftaran.php?success=rejected');
        exit;
    } elseif ($action === 'delete' && $id > 0) {
        $stmt = $conn->prepare("DELETE FROM pendaftaran WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        header('Location: pendaftaran.php?success=deleted');
        exit;
    }
}

// Get all registrations with pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;

$total_registrations = $conn->query("SELECT COUNT(*) as count FROM pendaftaran")->fetch_assoc()['count'];
$total_pages = ceil($total_registrations / $per_page);

$registrations = $conn->query("SELECT * FROM pendaftaran ORDER BY tanggal_daftar DESC LIMIT $offset, $per_page")->fetch_all(MYSQLI_ASSOC);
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
    <title>Pendaftaran - Admin RTSQ</title>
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
                <a href="pendaftaran.php" class="block px-4 py-2 text-sm font-medium text-white bg-primary">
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
                <h1 class="text-2xl font-bold text-slate-900">Data Pendaftaran</h1>
                <p class="text-slate-600">Kelola data pendaftaran santri baru</p>
            </div>

            <!-- Success Message -->
            <?php if (isset($_GET['success'])): ?>
            <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                <?php
                if ($_GET['success'] === 'approved') echo 'Pendaftaran berhasil disetujui!';
                elseif ($_GET['success'] === 'rejected') echo 'Pendaftaran berhasil ditolak!';
                elseif ($_GET['success'] === 'deleted') echo 'Data berhasil dihapus!';
                ?>
            </div>
            <?php endif; ?>

            <!-- Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                            <span class="material-symbols-outlined text-blue-600 text-xl">people</span>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-slate-600">Total Pendaftar</p>
                            <p class="text-2xl font-bold text-slate-900"><?php echo $total_registrations; ?></p>
                        </div>
                    </div>
                </div>
                
                <?php
                $pending = $conn->query("SELECT COUNT(*) as count FROM pendaftaran WHERE status = 'pending'")->fetch_assoc()['count'];
                $approved = $conn->query("SELECT COUNT(*) as count FROM pendaftaran WHERE status = 'approved'")->fetch_assoc()['count'];
                $rejected = $conn->query("SELECT COUNT(*) as count FROM pendaftaran WHERE status = 'rejected'")->fetch_assoc()['count'];
                ?>
                
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                            <span class="material-symbols-outlined text-yellow-600 text-xl">pending</span>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-slate-600">Menunggu</p>
                            <p class="text-2xl font-bold text-slate-900"><?php echo $pending; ?></p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                            <span class="material-symbols-outlined text-green-600 text-xl">check_circle</span>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-slate-600">Disetujui</p>
                            <p class="text-2xl font-bold text-slate-900"><?php echo $approved; ?></p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                            <span class="material-symbols-outlined text-red-600 text-xl">cancel</span>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-slate-600">Ditolak</p>
                            <p class="text-2xl font-bold text-slate-900"><?php echo $rejected; ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Registrations Table -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200">
                    <h2 class="text-lg font-semibold text-slate-900">Daftar Pendaftar</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Nama</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Sekolah</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Tanggal</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-slate-200">
                            <?php foreach ($registrations as $reg): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-slate-900"><?php echo htmlspecialchars($reg['nama_santri']); ?></div>
                                    <div class="text-sm text-slate-500"><?php echo htmlspecialchars($reg['username']); ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-slate-900"><?php echo htmlspecialchars($reg['nama_sekolah']); ?></div>
                                    <div class="text-sm text-slate-500"><?php echo htmlspecialchars($reg['lembaga']); ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-slate-900"><?php echo htmlspecialchars($reg['email']); ?></div>
                                    <div class="text-sm text-slate-500"><?php echo htmlspecialchars($reg['telepon']); ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                                    <?php echo date('d M Y', strtotime($reg['tanggal_daftar'])); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php
                                    $status_color = [
                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                        'approved' => 'bg-green-100 text-green-800',
                                        'rejected' => 'bg-red-100 text-red-800'
                                    ];
                                    $status_text = [
                                        'pending' => 'Menunggu',
                                        'approved' => 'Disetujui',
                                        'rejected' => 'Ditolak'
                                    ];
                                    ?>
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo $status_color[$reg['status']]; ?>">
                                        <?php echo $status_text[$reg['status']]; ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <?php if ($reg['status'] === 'pending'): ?>
                                        <a href="?action=approve&id=<?php echo $reg['id']; ?>" class="text-green-600 hover:text-green-900 mr-3">Setujui</a>
                                        <a href="?action=reject&id=<?php echo $reg['id']; ?>" class="text-red-600 hover:text-red-900">Tolak</a>
                                    <?php endif; ?>
                                    <a href="?action=delete&id=<?php echo $reg['id']; ?>" class="text-red-600 hover:text-red-900" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                <div class="px-6 py-4 border-t border-slate-200">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-slate-700">
                            Menampilkan <?php echo $offset + 1; ?> hingga <?php echo min($offset + $per_page, $total_registrations); ?> dari <?php echo $total_registrations; ?> hasil
                        </div>
                        <div class="flex space-x-2">
                            <?php if ($page > 1): ?>
                                <a href="?page=<?php echo $page - 1; ?>" class="px-3 py-1 border border-slate-300 rounded-md text-sm hover:bg-slate-50">Previous</a>
                            <?php endif; ?>
                            
                            <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                                <a href="?page=<?php echo $i; ?>" class="px-3 py-1 border <?php echo $i == $page ? 'bg-primary text-white border-primary' : 'border-slate-300 hover:bg-slate-50'; ?> rounded-md text-sm"><?php echo $i; ?></a>
                            <?php endfor; ?>
                            
                            <?php if ($page < $total_pages): ?>
                                <a href="?page=<?php echo $page + 1; ?>" class="px-3 py-1 border border-slate-300 rounded-md text-sm hover:bg-slate-50">Next</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
