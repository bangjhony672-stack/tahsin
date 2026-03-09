<?php
require_once __DIR__ . '/../config/koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#6e9966",
                        "background-light": "#f7f7f7",
                        "background-dark": "#181b17",
                        "accent-gold": "#d4af37",
                    },
                    fontFamily: {
                        "display": ["Inter", "sans-serif"]
                    },
                    borderRadius: {"DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px"},
                },
            },
        }
    </script>
    <title><?php echo isset($page_title) ? $page_title : 'RTSQ - Rumah Tahsin Salman Qurani'; ?></title>
</head>
<body class="font-display bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100">

<!-- Top Navigation Bar -->
<header class="sticky top-0 z-50 w-full border-b border-primary/10 bg-background-light/80 dark:bg-background-dark/80 backdrop-blur-md">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-20 items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary text-white">
                    <span class="material-symbols-outlined text-2xl">mosque</span>
                </div>
                <span class="text-xl font-bold tracking-tight text-primary">RTSQ</span>
            </div>
            <nav class="hidden md:flex items-center gap-8">
                <a class="text-sm font-semibold hover:text-primary transition-colors <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'text-primary' : ''; ?>" href="index.php">Home</a>
                <a class="text-sm font-semibold hover:text-primary transition-colors" href="program.php">Program</a>
                <a class="text-sm font-semibold hover:text-primary transition-colors" href="kurikulum.php">Kurikulum</a>
                <a class="text-sm font-semibold hover:text-primary transition-colors <?php echo basename($_SERVER['PHP_SELF']) == 'berita.php' || basename($_SERVER['PHP_SELF']) == 'detail_berita.php' ? 'text-primary' : ''; ?>" href="berita.php">Berita</a>
                <a class="text-sm font-semibold hover:text-primary transition-colors" href="profil.php">Profil</a>
            </nav>
            <div class="flex items-center gap-4">
                <button onclick="window.location.href='pendaftaran.php'" class="hidden sm:flex items-center justify-center rounded-lg bg-primary px-6 py-2.5 text-sm font-bold text-white hover:bg-primary/90 transition-all shadow-lg shadow-primary/20">
                    Daftar Sekarang
                </button>
                <button class="md:hidden text-slate-900 dark:text-slate-100">
                    <span class="material-symbols-outlined">menu</span>
                </button>
            </div>
        </div>
    </div>
</header>
<main>
