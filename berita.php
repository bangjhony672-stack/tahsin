<?php
$page_title = 'Berita & Artikel - RTSQ';
require_once 'layout/header.php';

// Debug: Check database connection
error_log("Berita page loaded - Database connection: " . ($conn ? "OK" : "FAILED"));

// Build query based on filters
$sql = "SELECT id, judul, konten, gambar, tanggal, kategori, slug FROM berita WHERE 1=1";
$params = [];
$types = "";

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $sql .= " AND judul LIKE ?";
    $params[] = "%" . $_GET['search'] . "%";
    $types .= "s";
}

if (isset($_GET['category']) && !empty($_GET['category'])) {
    $sql .= " AND kategori = ?";
    $params[] = $_GET['category'];
    $types .= "s";
}

// Add published filter
$sql .= " AND status = 'published'";

$sql .= " ORDER BY tanggal DESC";

// Debug: Log query
error_log("Query: " . $sql);
error_log("Params: " . print_r($params, true));

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// Debug: Log result count
error_log("Result count: " . $result->num_rows);

?>

<!-- Hero Section -->
<section class="relative overflow-hidden pt-12 pb-20 lg:pt-20 lg:pb-32">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <div class="inline-flex items-center gap-2 rounded-full bg-primary/10 px-4 py-1.5 text-primary text-sm font-semibold mb-6">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-primary"></span>
                </span>
                Berita & Artikel Terkini
            </div>
            <h1 class="text-4xl font-black leading-[1.1] tracking-tight text-slate-900 dark:text-slate-100 sm:text-5xl lg:text-6xl mb-6">
                Update <span class="text-primary">Terbaru</span> dari RTSQ
            </h1>
            <p class="text-lg leading-relaxed text-slate-600 dark:text-slate-400 max-w-2xl mx-auto">
                Temukan update terbaru seputar kegiatan santri, prestasi sekolah, dan informasi kurikulum di RTSQ.
            </p>
        </div>
    </div>
</section>

<!-- Search and Filter Bar -->
<section class="py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">
            <div class="w-full lg:max-w-md">
                <form method="GET" class="relative flex h-14 w-full items-stretch rounded-xl bg-white dark:bg-slate-800 shadow-lg border border-slate-200 dark:border-slate-700">
                    <div class="flex items-center justify-center pl-4 text-slate-400">
                        <span class="material-symbols-outlined">search</span>
                    </div>
                    <input class="w-full border-none bg-transparent px-4 text-base focus:ring-0 placeholder:text-slate-400" placeholder="Cari judul berita atau artikel..." type="text" name="search" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                </form>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="berita.php" class="inline-flex items-center rounded-full <?php echo !isset($_GET['category']) ? 'bg-primary text-white' : 'bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300'; ?> px-6 py-3 text-sm font-medium transition-all hover:bg-primary/10 hover:border-primary/30">
                    Semua
                </a>
                <a href="berita.php?category=kegiatan" class="inline-flex items-center rounded-full <?php echo isset($_GET['category']) && $_GET['category'] == 'kegiatan' ? 'bg-primary text-white' : 'bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300'; ?> px-6 py-3 text-sm font-medium transition-all hover:bg-primary/10 hover:border-primary/30">
                    Kegiatan
                </a>
                <a href="berita.php?category=prestasi" class="inline-flex items-center rounded-full <?php echo isset($_GET['category']) && $_GET['category'] == 'prestasi' ? 'bg-primary text-white' : 'bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300'; ?> px-6 py-3 text-sm font-medium transition-all hover:bg-primary/10 hover:border-primary/30">
                    Prestasi
                </a>
                <a href="berita.php?category=kurikulum" class="inline-flex items-center rounded-full <?php echo isset($_GET['category']) && $_GET['category'] == 'kurikulum' ? 'bg-primary text-white' : 'bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300'; ?> px-6 py-3 text-sm font-medium transition-all hover:bg-primary/10 hover:border-primary/30">
                    Kurikulum
                </a>
                <a href="berita.php?category=opini" class="inline-flex items-center rounded-full <?php echo isset($_GET['category']) && $_GET['category'] == 'opini' ? 'bg-primary text-white' : 'bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300'; ?> px-6 py-3 text-sm font-medium transition-all hover:bg-primary/10 hover:border-primary/30">
                    Opini
                </a>
            </div>
        </div>
    </div>
</section>

<!-- News Grid -->
<section class="py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
    <?php
    // Build query based on filters
    $sql = "SELECT id, judul, konten, gambar, tanggal, kategori, slug FROM berita WHERE 1=1";
    $params = [];
    $types = "";
    
    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $sql .= " AND judul LIKE ?";
        $params[] = "%" . $_GET['search'] . "%";
        $types .= "s";
    }
    
    if (isset($_GET['category']) && !empty($_GET['category'])) {
        $sql .= " AND kategori = ?";
        $params[] = $_GET['category'];
        $types .= "s";
    }
    
    $sql .= " ORDER BY tanggal DESC";
    
    $stmt = $conn->prepare($sql);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo '<article class="group rounded-2xl border border-slate-100 dark:border-slate-800 overflow-hidden hover:border-primary/30 transition-all hover:shadow-xl">';
            echo '<div class="aspect-video overflow-hidden">';
            echo '<img class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105" data-alt="' . htmlspecialchars($row['judul']) . '" src="assets/img/' . htmlspecialchars($row['gambar']) . '" onerror="this.src=\'https://via.placeholder.com/400x300/6e9966/ffffff?text=RTSQ\'">';
            echo '</div>';
            echo '<div class="p-6">';
            echo '<div class="flex items-center gap-2 mb-4">';
            echo '<span class="inline-block px-3 py-1 bg-primary/10 text-primary text-xs font-bold rounded">' . htmlspecialchars(ucfirst($row['kategori'])) . '</span>';
            echo '<span class="text-xs text-slate-500">' . format_date($row['tanggal']) . '</span>';
            echo '</div>';
            echo '<h3 class="text-xl font-bold text-slate-900 dark:text-slate-100 mb-3">' . htmlspecialchars($row['judul']) . '</h3>';
            echo '<p class="text-slate-600 dark:text-slate-400 text-sm mb-4 line-clamp-3">' . htmlspecialchars(substr(strip_tags($row['konten']), 0, 150)) . '...</p>';
            echo '<a class="inline-flex items-center gap-2 text-primary font-bold text-sm group-hover:gap-3 transition-all" href="detail_berita.php?id=' . $row['id'] . '&slug=' . $row['slug'] . '">';
            echo 'Baca Selengkapnya';
            echo '<span class="material-symbols-outlined text-sm group-hover:translate-x-1 transition-transform">arrow_forward</span>';
            echo '</a>';
            echo '</div>';
            echo '</article>';
        }
    } else {
        // Display placeholder articles if database is empty
        $placeholder_articles = [
            [
                'judul' => 'Penyaluran Bantuan Sembako Ramadhan',
                'konten' => 'RTSQ kembali menyalurkan bantuan paket sembako kepada masyarakat di sekitar lingkungan sekolah sebagai bagian dari program Ramadhan Berbagi tahun ini.',
                'kategori' => 'kegiatan',
                'tanggal' => '2024-05-12',
                'gambar' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDJxwEZbYEXyyF9vcoAjcdxVrO5SW_yjU8XziFlM0R1CBqTES9CpW1dO6sRLpHZ0BWq7B81rIkF5oV20x_5AyM8CtV5HKcahm1-0Y_d7VcnxiIlouk2onJG7QJ4EaWh_KIwzqKj1-JQGtVMOC4YOR6etePnZDkoDWInHuIYWnu5RUm1nFYVaSf4n1sgOOSk6avTeSPHTfInG2uPS3gNR12BV72T0MZjv1yrz5OjwwzbRfZYLGaVSd1TYDbj-iuFFMI1tqZAfyAlQfY'
            ],
            [
                'judul' => 'Siswa RTSQ Raih Medali Emas OSN',
                'konten' => 'Alhamdulillah, salah satu santri kami berhasil mengharumkan nama sekolah dengan meraih medali emas pada Olimpiade Sains Nasional tingkat provinsi.',
                'kategori' => 'prestasi',
                'tanggal' => '2024-05-10',
                'gambar' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCoiRz-GpW3g1umz33r5RYvvrT43pT2HGpJ-ZF4PwTBMo0_qAcUS12Kx9nxWr1vs5PNJqnarWklaAfbWaoGAy6knoW35AHdzZaBSpoICclI_-FXQi5l5AeI5A6O6FYKx-94i0DjTeq2YvFs72yIamzF7dEHmpB2JOqlZ5qv4ZzTDX0_IDViV831ocd52FlDMAMMlJh4R16lof-IDj4WhdTp07BjkYkTJEc4xSShR3K-1BdMiM9CkxGMcTkMPF4oj_NQJOPvK_igP5E'
            ],
            [
                'judul' => 'Penerapan Kurikulum Merdeka 2024',
                'konten' => 'Dalam upaya meningkatkan kualitas pendidikan, RTSQ mulai mengadopsi kurikulum merdeka yang disesuaikan dengan nilai-nilai kepesantrenan.',
                'kategori' => 'kurikulum',
                'tanggal' => '2024-05-08',
                'gambar' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCPDrMCU4d6xDok0PVKmND6urmlwfx4YcrKNiir27nql0fgqSBY4KK0WxSXnVZn_yLonAq7d902p6XqmoHpAWuLdC5-mU0j3xJqHAnszLU8E_4d7NtfkKog9N19ZWzIC-ugJk0XRG570Vs-H6ewQj97oTLC3EZ15uxePqDxiGxZ83gXiEFN6JCh0oMwSYqUsxzW6tywxoR6U5yHw3VdpTsg8MjdlqGdmVxSGEQl_vq831hQr2iZ8DMwqjMVrBXrnJRBO9a2BysA4M'
            ]
        ];
        
        foreach ($placeholder_articles as $article) {
            echo '<article class="group rounded-2xl border border-slate-100 dark:border-slate-800 overflow-hidden hover:border-primary/30 transition-all hover:shadow-xl">';
            echo '<div class="aspect-video overflow-hidden">';
            echo '<img class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105" data-alt="' . htmlspecialchars($article['judul']) . '" src="' . $article['gambar'] . '" onerror="this.src=\'https://via.placeholder.com/400x300/6e9966/ffffff?text=RTSQ\'">';
            echo '</div>';
            echo '<div class="p-6">';
            echo '<div class="flex items-center gap-2 mb-4">';
            echo '<span class="inline-block px-3 py-1 bg-primary/10 text-primary text-xs font-bold rounded">' . htmlspecialchars(ucfirst($article['kategori'])) . '</span>';
            echo '<span class="text-xs text-slate-500">' . format_date($article['tanggal']) . '</span>';
            echo '</div>';
            echo '<h3 class="text-xl font-bold text-slate-900 dark:text-slate-100 mb-3">' . htmlspecialchars($article['judul']) . '</h3>';
            echo '<p class="text-slate-600 dark:text-slate-400 text-sm mb-4 line-clamp-3">' . htmlspecialchars(substr(strip_tags($article['konten']), 0, 150)) . '...</p>';
            echo '<a class="inline-flex items-center gap-2 text-primary font-bold text-sm group-hover:gap-3 transition-all" href="detail_berita.php?id=1&slug=' . slugify($article['judul']) . '">';
            echo 'Baca Selengkapnya';
            echo '<span class="material-symbols-outlined text-sm group-hover:translate-x-1 transition-transform">arrow_forward</span>';
            echo '</a>';
            echo '</div>';
            echo '</article>';
        }
    }
    ?>
        </div>
    </div>
</section>
                <!-- Pagination/Load More -->
<section class="py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 text-center">
        <button class="inline-flex items-center gap-2 rounded-xl bg-primary px-8 py-4 font-bold text-white shadow-lg shadow-primary/30 transition-all hover:scale-105 active:scale-95">
            Muat Lebih Banyak
            <span class="material-symbols-outlined">expand_more</span>
        </button>
    </div>
</section>

<!-- Newsletter Subscription -->
<section class="py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-3xl bg-primary p-12 lg:p-16">
            <div class="relative z-10 flex flex-col items-center text-center">
                <h2 class="text-3xl font-black text-white md:text-4xl mb-6">Tetap Terhubung dengan Kami</h2>
                <p class="max-w-2xl text-lg text-white/80 mb-10">
                    Dapatkan berita dan artikel pilihan langsung di email Anda. Jadilah yang pertama tahu tentang kegiatan kami.
                </p>
                <form class="flex w-full max-w-md flex-col gap-4 sm:flex-row" method="POST" action="newsletter.php">
                    <input class="w-full flex-1 rounded-xl border-none bg-white/10 px-6 py-4 text-white placeholder:text-white/60 focus:ring-2 focus:ring-white/50" placeholder="Alamat email Anda" required="" type="email" name="email">
                    <button class="rounded-xl bg-white px-8 py-4 font-bold text-primary transition-all hover:bg-slate-100" type="submit">Berlangganan</button>
                </form>
            </div>
            <!-- Abstract Decorative Patterns -->
            <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-white/10 blur-3xl"></div>
            <div class="absolute -left-20 -bottom-20 h-64 w-64 rounded-full bg-black/10 blur-3xl"></div>
        </div>
    </div>
</section>

<?php require_once 'layout/footer.php'; ?>
