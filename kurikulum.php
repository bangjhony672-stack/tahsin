<?php
$page_title = 'Kurikulum - RTSQ';
require_once 'layout/header.php';
?>

<!-- Hero Section -->
<section class="relative overflow-hidden pt-12 pb-20 lg:pt-20 lg:pb-32">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div class="flex flex-col gap-8">
                <div class="inline-flex items-center gap-2 rounded-full bg-primary/10 px-4 py-1.5 text-primary text-sm font-semibold">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-primary"></span>
                    </span>
                    Kurikulum Integratif Modern
                </div>
                <h1 class="text-4xl font-black leading-[1.1] tracking-tight text-slate-900 dark:text-slate-100 sm:text-5xl lg:text-6xl">
                    Kurikulum <span class="text-primary">Seimbang</span> untuk Generasi Qur'ani
                </h1>
                <p class="text-lg leading-relaxed text-slate-600 dark:text-slate-400">
                    Kurikulum integratif RTSQ menggabungkan pendidikan nasional dengan nilai-nilai kepesantrenan untuk mencetak generasi yang seimbang secara intelektual, spiritual, dan sosial.
                </p>
                <div class="flex flex-wrap gap-4">
                    <button onclick="window.location.href='pendaftaran.php'" class="flex h-14 items-center justify-center rounded-xl bg-primary px-8 text-base font-bold text-white hover:shadow-xl transition-all">
                        Daftar Sekarang
                    </button>
                    <button onclick="window.location.href='program.php'" class="flex h-14 items-center justify-center rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 px-8 text-base font-bold hover:bg-slate-50 transition-all">
                        Lihat Program
                    </button>
                </div>
            </div>
            <div class="relative">
                <div class="aspect-[4/3] rounded-3xl overflow-hidden shadow-2xl shadow-primary/10 ring-8 ring-primary/5">
                    <div class="h-full w-full bg-cover bg-center" data-alt="Kelas modern dengan teknologi pembelajaran" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCPDrMCU4d6xDok0PVKmND6urmlwfx4YcrKNiir27nql0fgqSBY4KK0WxSXnVZn_yLonAq7d902p6XqmoHpAWuLdC5-mU0j3xJqHAnszLU8E_4d7NtfkKog9N19ZWzIC-ugJk0XRG570Vs-H6ewQj97oTLC3EZ15uxePqDxiGxZ83gXiEFN6JCh0oMwSYqUsxzW6tywxoR6U5yHw3VdpTsg8MjdlqGdmVxSGEQl_vq831hQr2iZ8DMwqjMVrBXrnJRBO9a2BysA4M');"></div>
                </div>
                <div class="absolute -bottom-6 -left-6 rounded-2xl bg-white dark:bg-slate-800 p-6 shadow-xl border border-primary/10 max-w-xs">
                    <div class="flex gap-4 items-center">
                        <div class="h-12 w-12 rounded-full bg-accent-gold/20 flex items-center justify-center text-accent-gold">
                            <span class="material-symbols-outlined">menu_book</span>
                        </div>
                        <div>
                            <p class="text-sm font-bold">Kurikulum Merdeka</p>
                            <p class="text-xs text-slate-500">Tersertifikasi Kemendikbudristek</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Curriculum Overview -->
<section class="py-24 bg-white dark:bg-background-dark/50">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mb-16 text-center">
            <h2 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-slate-100 sm:text-4xl">Integrasi Kurikulum</h2>
            <p class="mt-4 text-slate-600 dark:text-slate-400">Menggabungkan keunggulan pendidikan nasional dengan nilai-nilai kepesantrenan.</p>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div>
                <h3 class="text-2xl font-bold text-slate-900 dark:text-slate-100 mb-8">Kurikulum Nasional</h3>
                <div class="space-y-6">
                    <div class="group rounded-2xl border border-slate-100 dark:border-slate-800 p-6 hover:border-primary/30 transition-all hover:shadow-xl">
                        <div class="flex items-start gap-4">
                            <div class="mt-1 h-6 w-6 flex-none items-center justify-center rounded-full bg-primary text-white">
                                <span class="material-symbols-outlined text-sm">check</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-lg">Kurikulum Merdeka</h4>
                                <p class="text-slate-600 dark:text-slate-400">Mengikuti kurikulum terbaru dari Kemendikbudristek dengan pembelajaran berdiferensiasi</p>
                            </div>
                        </div>
                    </div>
                    <div class="group rounded-2xl border border-slate-100 dark:border-slate-800 p-6 hover:border-primary/30 transition-all hover:shadow-xl">
                        <div class="flex items-start gap-4">
                            <div class="mt-1 h-6 w-6 flex-none items-center justify-center rounded-full bg-primary text-white">
                                <span class="material-symbols-outlined text-sm">check</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-lg">Standar Nasional Pendidikan</h4>
                                <p class="text-slate-600 dark:text-slate-400">Memenuhi SNP dan akreditasi nasional untuk jaminan kualitas</p>
                            </div>
                        </div>
                    </div>
                    <div class="group rounded-2xl border border-slate-100 dark:border-slate-800 p-6 hover:border-primary/30 transition-all hover:shadow-xl">
                        <div class="flex items-start gap-4">
                            <div class="mt-1 h-6 w-6 flex-none items-center justify-center rounded-full bg-primary text-white">
                                <span class="material-symbols-outlined text-sm">check</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-lg">Pembelajaran Berdiferensiasi</h4>
                                <p class="text-slate-600 dark:text-slate-400">Menyesuaikan dengan kebutuhan dan minat setiap santri</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div>
                <h3 class="text-2xl font-bold text-slate-900 dark:text-slate-100 mb-8">Nilai Kepesantrenan</h3>
                <div class="space-y-6">
                    <div class="group rounded-2xl border border-slate-100 dark:border-slate-800 p-6 hover:border-primary/30 transition-all hover:shadow-xl">
                        <div class="flex items-start gap-4">
                            <div class="mt-1 h-6 w-6 flex-none items-center justify-center rounded-full bg-primary text-white">
                                <span class="material-symbols-outlined text-sm">check</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-lg">Tahfidz Al-Qur'an</h4>
                                <p class="text-slate-600 dark:text-slate-400">Program hafalan dengan metode UMMI dan target yang jelas</p>
                            </div>
                        </div>
                    </div>
                    <div class="group rounded-2xl border border-slate-100 dark:border-slate-800 p-6 hover:border-primary/30 transition-all hover:shadow-xl">
                        <div class="flex items-start gap-4">
                            <div class="mt-1 h-6 w-6 flex-none items-center justify-center rounded-full bg-primary text-white">
                                <span class="material-symbols-outlined text-sm">check</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-lg">Kitab Kuning</h4>
                                <p class="text-slate-600 dark:text-slate-400">Pembelajaran kitab klasik dan fiqih untuk pemahaman Islam mendalam</p>
                            </div>
                        </div>
                    </div>
                    <div class="group rounded-2xl border border-slate-100 dark:border-slate-800 p-6 hover:border-primary/30 transition-all hover:shadow-xl">
                        <div class="flex items-start gap-4">
                            <div class="mt-1 h-6 w-6 flex-none items-center justify-center rounded-full bg-primary text-white">
                                <span class="material-symbols-outlined text-sm">check</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-lg">Pembiasaan Ibadah</h4>
                                <p class="text-slate-600 dark:text-slate-400">Sholat berjamaah dan amalan harian yang terstruktur</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Subject Areas -->
<section class="py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mb-16 text-center">
            <h2 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-slate-100 sm:text-4xl">Mata Pelajaran</h2>
            <p class="mt-4 text-slate-600 dark:text-slate-400">Komponen pembelajaran lengkap untuk pengembangan holistik santri.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="group rounded-2xl border border-slate-100 dark:border-slate-800 p-8 hover:border-primary/30 transition-all hover:shadow-xl text-center">
                <div class="mb-6 inline-flex h-14 w-14 items-center justify-center rounded-xl bg-primary/10 text-primary group-hover:bg-primary group-hover:text-white transition-colors mx-auto">
                    <span class="material-symbols-outlined text-3xl">science</span>
                </div>
                <h3 class="text-xl font-bold mb-4">Sains & Teknologi</h3>
                <ul class="space-y-2 text-sm text-slate-600 dark:text-slate-400">
                    <li>• Matematika</li>
                    <li>• Fisika</li>
                    <li>• Kimia</li>
                    <li>• Biologi</li>
                    <li>• TIK & Programming</li>
                </ul>
            </div>
            
            <div class="group rounded-2xl border border-slate-100 dark:border-slate-800 p-8 hover:border-primary/30 transition-all hover:shadow-xl text-center">
                <div class="mb-6 inline-flex h-14 w-14 items-center justify-center rounded-xl bg-primary/10 text-primary group-hover:bg-primary group-hover:text-white transition-colors mx-auto">
                    <span class="material-symbols-outlined text-3xl">language</span>
                </div>
                <h3 class="text-xl font-bold mb-4">Bahasa & Sastra</h3>
                <ul class="space-y-2 text-sm text-slate-600 dark:text-slate-400">
                    <li>• Bahasa Indonesia</li>
                    <li>• Bahasa Inggris</li>
                    <li>• Bahasa Arab</li>
                    <li>• Sastra</li>
                    <li>• Public Speaking</li>
                </ul>
            </div>
            
            <div class="group rounded-2xl border border-slate-100 dark:border-slate-800 p-8 hover:border-primary/30 transition-all hover:shadow-xl text-center">
                <div class="mb-6 inline-flex h-14 w-14 items-center justify-center rounded-xl bg-primary/10 text-primary group-hover:bg-primary group-hover:text-white transition-colors mx-auto">
                    <span class="material-symbols-outlined text-3xl">mosque</span>
                </div>
                <h3 class="text-xl font-bold mb-4">Keagamaan</h3>
                <ul class="space-y-2 text-sm text-slate-600 dark:text-slate-400">
                    <li>• Al-Qur'an & Hadits</li>
                    <li>• Aqidah Akhlak</li>
                    <li>• Fiqih</li>
                    <li>• Sejarah Islam</li>
                    <li>• Tahfidz Quran</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Learning Approach -->
<section class="py-24 bg-white dark:bg-background-dark/50">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mb-16 text-center">
            <h2 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-slate-100 sm:text-4xl">Pendekatan Pembelajaran</h2>
            <p class="mt-4 text-slate-600 dark:text-slate-400">Metode pembelajaran modern yang efektif dan menyenangkan.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="group rounded-2xl border border-slate-100 dark:border-slate-800 p-8 hover:border-primary/30 transition-all hover:shadow-xl text-center">
                <div class="mb-6 inline-flex h-14 w-14 items-center justify-center rounded-xl bg-primary/10 text-primary group-hover:bg-primary group-hover:text-white transition-colors mx-auto">
                    <span class="material-symbols-outlined text-3xl">groups</span>
                </div>
                <h4 class="font-bold text-slate-900 dark:text-slate-100 mb-2">Cooperative Learning</h4>
                <p class="text-sm text-slate-600 dark:text-slate-400">Belajar kolaboratif dalam kelompok</p>
            </div>
            
            <div class="group rounded-2xl border border-slate-100 dark:border-slate-800 p-8 hover:border-primary/30 transition-all hover:shadow-xl text-center">
                <div class="mb-6 inline-flex h-14 w-14 items-center justify-center rounded-xl bg-primary/10 text-primary group-hover:bg-primary group-hover:text-white transition-colors mx-auto">
                    <span class="material-symbols-outlined text-3xl">psychology</span>
                </div>
                <h4 class="font-bold text-slate-900 dark:text-slate-100 mb-2">Problem Based</h4>
                <p class="text-sm text-slate-600 dark:text-slate-400">Pemecahan masalah nyata</p>
            </div>
            
            <div class="group rounded-2xl border border-slate-100 dark:border-slate-800 p-8 hover:border-primary/30 transition-all hover:shadow-xl text-center">
                <div class="mb-6 inline-flex h-14 w-14 items-center justify-center rounded-xl bg-primary/10 text-primary group-hover:bg-primary group-hover:text-white transition-colors mx-auto">
                    <span class="material-symbols-outlined text-3xl">explore</span>
                </div>
                <h4 class="font-bold text-slate-900 dark:text-slate-100 mb-2">Experiential</h4>
                <p class="text-sm text-slate-600 dark:text-slate-400">Pembelajaran berbasis pengalaman</p>
            </div>
            
            <div class="group rounded-2xl border border-slate-100 dark:border-slate-800 p-8 hover:border-primary/30 transition-all hover:shadow-xl text-center">
                <div class="mb-6 inline-flex h-14 w-14 items-center justify-center rounded-xl bg-primary/10 text-primary group-hover:bg-primary group-hover:text-white transition-colors mx-auto">
                    <span class="material-symbols-outlined text-3xl">self_improvement</span>
                </div>
                <h4 class="font-bold text-slate-900 dark:text-slate-100 mb-2">Character Building</h4>
                <p class="text-sm text-slate-600 dark:text-slate-400">Pembentukan karakter islami</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-24 bg-primary/5">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-slate-100 sm:text-4xl">Kurikulum Terintegrasi untuk Masa Depan</h2>
        <p class="mt-4 text-lg text-slate-600 dark:text-slate-400 max-w-2xl mx-auto">
            Dengan kurikulum yang seimbang, kami memastikan santri siap menghadapi tantangan dunia modern tanpa meninggalkan nilai-nilai islam.
        </p>
        <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
            <button onclick="window.location.href='pendaftaran.php'" class="flex h-14 items-center justify-center rounded-xl bg-primary px-8 text-base font-bold text-white hover:shadow-xl transition-all">
                Daftar Sekarang
            </button>
            <button onclick="window.location.href='berita.php'" class="flex h-14 items-center justify-center rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 px-8 text-base font-bold hover:bg-slate-50 transition-all">
                Lihat Kegiatan
            </button>
        </div>
    </div>
</section>

<?php require_once 'layout/footer.php'; ?>
