<?php
require_once __DIR__ . '/config/koneksi.php';

// Get article ID and slug from URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$slug = isset($_GET['slug']) ? clean_input($_GET['slug']) : '';

// Fetch article from database
$article = null;
if ($id > 0) {
    $stmt = $conn->prepare("SELECT * FROM berita WHERE id = ? AND status = 'published'");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $article = $result->fetch_assoc();
}

// If no article found, show 404
if (!$article) {
    $page_title = 'Artikel Tidak Ditemukan - RTSQ';
    require_once 'layout/header.php';
    echo '<div class="text-center py-20">';
    echo '<h1 class="text-4xl font-bold mb-4">Artikel Tidak Ditemukan</h1>';
    echo '<p class="text-slate-600 mb-8">Maaf, artikel yang Anda cari tidak tersedia.</p>';
    echo '<a href="berita.php" class="inline-flex items-center gap-2 bg-primary text-white px-6 py-3 rounded-lg hover:bg-primary/90 transition-colors">';
    echo '<span class="material-symbols-outlined">arrow_back</span> Kembali ke Berita';
    echo '</a>';
    echo '</div>';
    require_once 'layout/footer.php';
    exit;
}

$page_title = htmlspecialchars($article['judul']) . ' - RTSQ';
require_once 'layout/header.php';
?>

<!-- Breadcrumb -->
<nav class="mb-8">
    <ol class="flex items-center space-x-2 text-sm text-slate-600">
        <li><a href="index.php" class="hover:text-primary transition-colors">Home</a></li>
        <li><span class="material-symbols-outlined text-lg">chevron_right</span></li>
        <li><a href="berita.php" class="hover:text-primary transition-colors">Berita</a></li>
        <li><span class="material-symbols-outlined text-lg">chevron_right</span></li>
        <li class="text-slate-900 font-medium"><?php echo htmlspecialchars($article['judul']); ?></li>
    </ol>
</nav>

<!-- Hero Section -->
<section class="relative overflow-hidden pt-12 pb-20 lg:pt-20 lg:pb-32">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <div class="inline-flex items-center gap-2 rounded-full bg-primary/10 px-4 py-1.5 text-primary text-sm font-semibold mb-6">
                <span class="material-symbols-outlined text-sm">article</span>
                <?php echo htmlspecialchars($article['kategori']); ?>
            </div>
            <h1 class="text-4xl font-black leading-[1.1] tracking-tight text-slate-900 dark:text-slate-100 sm:text-5xl lg:text-6xl mb-6">
                <?php echo htmlspecialchars($article['judul']); ?>
            </h1>
            <div class="flex flex-wrap items-center justify-center gap-6 text-slate-600 dark:text-slate-400">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">person</span>
                    <span><?php echo htmlspecialchars($article['author']); ?></span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">calendar_today</span>
                    <span><?php echo format_date($article['tanggal']); ?></span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">visibility</span>
                    <span><?php echo number_format($article['views']); ?> views</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Article Image -->
<?php if (!empty($article['gambar'])): ?>
<section class="py-12">
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
        <img src="assets/img/<?php echo htmlspecialchars($article['gambar']); ?>" 
             class="w-full h-auto rounded-2xl shadow-lg"
             alt="<?php echo htmlspecialchars($article['judul']); ?>"
             onerror="this.src='https://via.placeholder.com/800x450/6e9966/ffffff?text=RTSQ'">
    </div>
</section>
<?php endif; ?>

<!-- Article Content -->
<section class="py-12">
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
        <div class="prose prose-lg max-w-none dark:prose-invert">
            <?php 
            // Display article content with proper formatting
            $content = nl2br(htmlspecialchars($article['konten']));
            
            // Convert URLs to clickable links
            $content = preg_replace(
                '/\b(?:https?|ftp):\/\/[-A-Z0-9+&@#\/%?=~_|!:,.;]*[-A-Z0-9+&@#\/%=~_|]/i',
                '<a href="$0" target="_blank" rel="noopener noreferrer" class="text-primary hover:underline">$0</a>',
                $content
            );
            
            echo $content;
            ?>
        </div>
    </div>
</section>

    <!-- Article Meta -->
<section class="py-12 border-t border-slate-200 dark:border-slate-800">
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-primary/20 flex items-center justify-center">
                    <span class="material-symbols-outlined text-primary">person</span>
                </div>
                <div>
                    <p class="font-semibold text-slate-900 dark:text-slate-100">
                        <?php echo htmlspecialchars($article['author']); ?>
                    </p>
                    <p class="text-sm text-slate-600 dark:text-slate-400">
                        Penulis · <?php echo format_date($article['tanggal']); ?>
                    </p>
                </div>
            </div>
            
            <!-- Social Share -->
            <div class="flex items-center gap-4">
                <span class="text-sm text-slate-600 dark:text-slate-400">Bagikan:</span>
                <div class="flex gap-2">
                    <button class="w-10 h-10 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center hover:bg-primary/10 transition-colors">
                        <span class="material-symbols-outlined text-sm">share</span>
                    </button>
                    <button class="w-10 h-10 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center hover:bg-primary/10 transition-colors">
                        <span class="material-symbols-outlined text-sm">link</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Articles -->
<?php
// Get related articles
$related_query = "SELECT id, judul, slug, gambar, kategori, tanggal FROM berita 
                 WHERE kategori = ? AND id != ? AND status = 'published' 
                 ORDER BY tanggal DESC LIMIT 3";
$stmt = $conn->prepare($related_query);
$stmt->bind_param("si", $article['kategori'], $article['id']);
$stmt->execute();
$related_articles = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

if (!empty($related_articles)):
?>
<section class="py-24 bg-white dark:bg-background-dark/50">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mb-16 text-center">
            <h2 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-slate-100 sm:text-4xl">Artikel Terkait</h2>
            <p class="mt-4 text-lg text-slate-600 dark:text-slate-400 max-w-2xl mx-auto">
                Artikel lainnya dalam kategori yang sama
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php foreach ($related_articles as $related): ?>
            <article class="group rounded-2xl border border-slate-100 dark:border-slate-800 overflow-hidden hover:border-primary/30 transition-all hover:shadow-xl">
                <?php if (!empty($related['gambar'])): ?>
                <div class="aspect-[16/9] overflow-hidden">
                    <img src="assets/img/<?php echo htmlspecialchars($related['gambar']); ?>" 
                         alt="<?php echo htmlspecialchars($related['judul']); ?>"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                         onerror="this.src='https://via.placeholder.com/400x225/6e9966/ffffff?text=RTSQ'">
                </div>
                <?php endif; ?>
                
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="inline-block px-3 py-1 bg-primary/10 text-primary text-xs font-bold rounded">
                            <?php echo htmlspecialchars($related['kategori']); ?>
                        </span>
                        <span class="text-xs text-slate-500">
                            <?php echo format_date($related['tanggal']); ?>
                        </span>
                    </div>
                    
                    <h3 class="font-bold text-slate-900 dark:text-slate-100 mb-3 line-clamp-2">
                        <a href="detail_berita.php?id=<?php echo $related['id']; ?>&slug=<?php echo htmlspecialchars($related['slug']); ?>" 
                           class="hover:text-primary transition-colors">
                            <?php echo htmlspecialchars($related['judul']); ?>
                        </a>
                    </h3>
                    
                    <a href="detail_berita.php?id=<?php echo $related['id']; ?>&slug=<?php echo htmlspecialchars($related['slug']); ?>" 
                       class="inline-flex items-center gap-2 text-primary font-bold text-sm group-hover:gap-3 transition-all">
                        Baca Selengkapnya 
                        <span class="material-symbols-outlined text-sm group-hover:translate-x-1 transition-transform">arrow_forward</span>
                    </a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- CTA Section -->
<section class="py-24 bg-primary/5">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-slate-100 sm:text-4xl">Tertarik dengan RTSQ?</h2>
        <p class="mt-4 text-lg text-slate-600 dark:text-slate-400 max-w-2xl mx-auto">
            Jelajahi lebih banyak informasi tentang program-program kami atau daftar sekarang untuk menjadi bagian dari keluarga RTSQ.
        </p>
        <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
            <button onclick="window.location.href='berita.php'" class="flex h-14 items-center justify-center rounded-xl bg-primary px-8 text-base font-bold text-white hover:shadow-xl transition-all">
                Baca Berita Lainnya
            </button>
            <button onclick="window.location.href='pendaftaran.php'" class="flex h-14 items-center justify-center rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 px-8 text-base font-bold hover:bg-slate-50 transition-all">
                Daftar Sekarang
            </button>
        </div>
    </div>
</section>

<?php 
// Update view count
$update_views = $conn->prepare("UPDATE berita SET views = COALESCE(views, 0) + 1 WHERE id = ?");
$update_views->bind_param("i", $article['id']);
$update_views->execute();

require_once 'layout/footer.php'; 
?>
