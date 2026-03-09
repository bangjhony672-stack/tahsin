<?php
require_once __DIR__ . '/../config/koneksi.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Debug: Log submission
    error_log("=== FORM SUBMISSION START ===");
    error_log("POST data: " . print_r($_POST, true));
    error_log("FILES data: " . print_r($_FILES, true));
    error_log("Session data: " . print_r($_SESSION, true));
    
    $judul = clean_input($_POST['judul'] ?? '');
    $konten = $_POST['konten'] ?? '';
    $kategori = clean_input($_POST['kategori'] ?? '');
    $author = clean_input($_POST['author'] ?? $_SESSION['admin_nama']);
    $status = clean_input($_POST['status'] ?? 'draft');
    
    error_log("Cleaned data - Judul: '$judul', Kategori: '$kategori', Author: '$author', Status: '$status'");
    
    $errors = [];
    
    if (empty($judul)) $errors[] = "Judul harus diisi";
    if (empty($konten)) $errors[] = "Konten harus diisi";
    if (empty($kategori)) $errors[] = "Kategori harus dipilih";
    
    error_log("Validation errors: " . implode(", ", $errors));
    
    // Handle image upload
    $gambar = '';
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        error_log("Image upload detected");
        $allowed_types = ['image/jpeg', 'image/png', 'image/webp'];
        $max_size = 2 * 1024 * 1024; // 2MB
        
        if (!in_array($_FILES['gambar']['type'], $allowed_types)) {
            $errors[] = "Format gambar tidak valid. Gunakan JPG, PNG, atau WebP.";
            error_log("Invalid image type: " . $_FILES['gambar']['type']);
        } elseif ($_FILES['gambar']['size'] > $max_size) {
            $errors[] = "Ukuran gambar maksimal 2MB.";
            error_log("Image too large: " . $_FILES['gambar']['size']);
        } else {
            $upload_dir = '../assets/img/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
                error_log("Created upload directory: $upload_dir");
            }
            
            $filename = time() . '_' . basename($_FILES['gambar']['name']);
            $target_file = $upload_dir . $filename;
            
            if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target_file)) {
                $gambar = $filename;
                error_log("Image uploaded successfully: $filename");
            } else {
                $errors[] = "Gagal mengupload gambar.";
                error_log("Image upload failed");
            }
        }
    }
    
    if (empty($errors)) {
        error_log("No validation errors, proceeding with database insertion");
        $tanggal = date('Y-m-d H:i:s');
        $slug = slugify($judul);
        
        error_log("Prepared data - Tanggal: $tanggal, Slug: $slug");
        
        $stmt = $conn->prepare("INSERT INTO berita (judul, konten, gambar, kategori, author, status, tanggal, slug) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssss", $judul, $konten, $gambar, $kategori, $author, $status, $tanggal, $slug);
        
        if ($stmt->execute()) {
            $success_message = "Berita berhasil ditambahkan!";
            $insert_id = $conn->insert_id;
            error_log("Berita inserted successfully with ID: $insert_id");
            // Clear form data
            $_POST = [];
        } else {
            $errors[] = "Terjadi kesalahan saat menyimpan berita.";
            error_log("Database error: " . $stmt->error);
        }
    } else {
        error_log("Validation failed, not inserting to database");
    }
    
    error_log("=== FORM SUBMISSION END ===");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.0/classic/ckeditor.js"></script>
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
    <title>Tambah Berita - Admin RTSQ</title>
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
                <a href="tambah_berita.php" class="block px-4 py-2 text-sm font-medium text-white bg-primary">
                    <span class="material-symbols-outlined text-lg align-middle mr-2">add_circle</span>
                    Tambah Berita
                </a>
                <a href="#" class="block px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">
                    <span class="material-symbols-outlined text-lg align-middle mr-2">people</span>
                    Pendaftaran
                </a>
                <a href="#" class="block px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">
                    <span class="material-symbols-outlined text-lg align-middle mr-2">settings</span>
                    Pengaturan
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-8">
            <!-- Page Title -->
            <div class="mb-8">
                <h1 class="text-2xl font-bold text-slate-900">Tambah Berita Baru</h1>
                <p class="text-slate-600">Buat dan publikasikan berita terbaru</p>
            </div>

            <!-- Success/Error Messages -->
            <?php if (isset($success_message)): ?>
            <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                <?php echo $success_message; ?>
            </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
            <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                <ul class="list-disc list-inside">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <!-- Form -->
            <div class="bg-white rounded-lg shadow">
                <form method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <!-- Main Content -->
                        <div class="lg:col-span-2 space-y-6">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Judul Berita</label>
                                <input name="judul" type="text" required
                                       class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                                       placeholder="Masukkan judul berita"
                                       value="<?php echo isset($_POST['judul']) ? htmlspecialchars($_POST['judul']) : ''; ?>">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Konten Berita</label>
                                <textarea name="konten" id="editor" rows="15" required
                                          class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                                          placeholder="Tulis konten berita di sini..."><?php echo isset($_POST['konten']) ? htmlspecialchars($_POST['konten']) : ''; ?></textarea>
                            </div>
                        </div>

                        <!-- Sidebar -->
                        <div class="space-y-6">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Kategori</label>
                                <select name="kategori" required
                                        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                                    <option value="">Pilih Kategori</option>
                                    <option value="kegiatan" <?php echo (isset($_POST['kategori']) && $_POST['kategori'] == 'kegiatan') ? 'selected' : ''; ?>>Kegiatan</option>
                                    <option value="prestasi" <?php echo (isset($_POST['kategori']) && $_POST['kategori'] == 'prestasi') ? 'selected' : ''; ?>>Prestasi</option>
                                    <option value="kurikulum" <?php echo (isset($_POST['kategori']) && $_POST['kategori'] == 'kurikulum') ? 'selected' : ''; ?>>Kurikulum</option>
                                    <option value="opini" <?php echo (isset($_POST['kategori']) && $_POST['kategori'] == 'opini') ? 'selected' : ''; ?>>Opini</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Penulis</label>
                                <input name="author" type="text" required
                                       class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                                       value="<?php echo isset($_POST['author']) ? htmlspecialchars($_POST['author']) : htmlspecialchars($_SESSION['admin_nama']); ?>">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Gambar Utama</label>
                                <input name="gambar" type="file" accept="image/*"
                                       class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                                <p class="text-xs text-slate-500 mt-1">Format: JPG, PNG, WebP. Maksimal 2MB</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Status</label>
                                <select name="status" required
                                        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                                    <option value="draft" <?php echo (isset($_POST['status']) && $_POST['status'] == 'draft') ? 'selected' : ''; ?>>Draft</option>
                                    <option value="published" <?php echo (isset($_POST['status']) && $_POST['status'] == 'published') ? 'selected' : ''; ?>>Terbit</option>
                                </select>
                            </div>

                            <div class="pt-4 space-y-3">
                                <button type="submit" 
                                        class="w-full bg-primary text-white py-3 px-4 rounded-lg font-medium hover:bg-primary/90 transition-colors">
                                    Simpan Berita
                                </button>
                                <a href="dashboard.php" 
                                   class="w-full bg-slate-200 text-slate-700 py-3 px-4 rounded-lg font-medium hover:bg-slate-300 transition-colors block text-center">
                                    Batal
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
        let editor;
        
        // Initialize CKEditor
        ClassicEditor
            .create(document.querySelector('#editor'), {
                toolbar: {
                    items: [
                        'heading', '|',
                        'bold', 'italic', 'link', '|',
                        'bulletedList', 'numberedList', '|',
                        'outdent', 'indent', '|',
                        'imageUpload', 'blockQuote', 'insertTable', '|',
                        'undo', 'redo'
                    ]
                },
                image: {
                    toolbar: [
                        'imageTextAlternative', 'imageStyle:full', 'imageStyle:side'
                    ]
                }
            })
            .then(newEditor => {
                editor = newEditor;
                console.log('CKEditor initialized successfully');
            })
            .catch(error => {
                console.error('CKEditor initialization error:', error);
            });

        // Debug form submission
        document.querySelector('form').addEventListener('submit', function(e) {
            console.log('Form submitted');
            console.log('Judul:', document.querySelector('input[name="judul"]').value);
            console.log('Kategori:', document.querySelector('select[name="kategori"]').value);
            console.log('Konten:', editor ? editor.getData() : 'Editor not initialized');
            
            // Sync CKEditor content to textarea before submission
            if (editor) {
                const content = editor.getData();
                document.querySelector('#editor').value = content;
                console.log('Synced content:', content);
            }
        });
    </script>
</body>
</html>
