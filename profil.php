<?php
$page_title = 'Profil - RTSQ';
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
                    Tentang RTSQ
                </div>
                <h1 class="text-4xl font-black leading-[1.1] tracking-tight text-slate-900 dark:text-slate-100 sm:text-5xl lg:text-6xl">
                    Mengenal <span class="text-primary">Lebih Dekat</span> RTSQ
                </h1>
                <p class="text-lg leading-relaxed text-slate-600 dark:text-slate-400">
                    RTSQ - Rumah Tahsin Salman Qurani adalah lembaga pendidikan Islam modern yang berdiri dengan visi mencetak generasi Qur'ani unggul, berkarakter, dan siap menghadapi tantangan zaman.
                </p>
                <div class="flex flex-wrap gap-4">
                    <button onclick="window.location.href='pendaftaran.php'" class="flex h-14 items-center justify-center rounded-xl bg-primary px-8 text-base font-bold text-white hover:shadow-xl transition-all">
                        Daftar Sekarang
                    </button>
                    <button onclick="window.location.href='berita.php'" class="flex h-14 items-center justify-center rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 px-8 text-base font-bold hover:bg-slate-50 transition-all">
                        Lihat Kegiatan
                    </button>
                </div>
            </div>
            <div class="relative">
                <div class="aspect-[4/3] rounded-3xl overflow-hidden shadow-2xl shadow-primary/10 ring-8 ring-primary/5">
                    <div class="h-full w-full bg-cover bg-center" data-alt="Gedung utama RTSQ yang modern dan representatif" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBygJfqmvC9rgqd8jAz-_8FPhTxdcj-vSeurm_GiWXSwzHWjTMiIv8Hf0lTpA6fF2ryOcq1Q73XXT_R19nzB6EczedQd776v2Mj1HZvkv2eAMBp5WtmPuGq471zyeVKYuE7V2qfsaKVBsRElB-VBB48Op0kDin_K_HE_JN3CRi0WOvmZ3Nn8griWEAJ-uRxLt4JdrvLrltUJvNWpuAB4WLWtvDojGdEncSFS5MWW0t0qaB7Q6mfiHX5FSTMzbOYfzn8-SLsWXrtDhY');"></div>
                </div>
                <div class="absolute -bottom-6 -left-6 rounded-2xl bg-white dark:bg-slate-800 p-6 shadow-xl border border-primary/10 max-w-xs">
                    <div class="flex gap-4 items-center">
                        <div class="h-12 w-12 rounded-full bg-accent-gold/20 flex items-center justify-center text-accent-gold">
                            <span class="material-symbols-outlined">history_edu</span>
                        </div>
                        <div>
                            <p class="text-sm font-bold">15+ Tahun</p>
                            <p class="text-xs text-slate-500">Pengalaman Pendidikan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="py-24 bg-white dark:bg-background-dark/50">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mb-16 text-center">
            <h2 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-slate-100 sm:text-4xl">Tentang RTSQ</h2>
            <p class="mt-4 text-slate-600 dark:text-slate-400 max-w-2xl mx-auto">
                Lembaga pendidikan Islam modern dengan komitmen tinggi terhadap kualitas dan nilai-nilai kepesantrenan.
            </p>
        </div>
        <div class="prose prose-lg max-w-none dark:prose-invert text-slate-600 dark:text-slate-400 max-w-4xl mx-auto">
            <p class="mb-6">
                RTSQ - Rumah Tahsin Salman Qurani adalah lembaga pendidikan Islam modern yang berdiri dengan visi mencetak generasi Qur'ani yang unggul, berkarakter, dan siap menghadapi tantangan zaman. Didirikan atas dasar kecintaan kepada Al-Qur'an dan kepedulian terhadap masa depan generasi muslim.
            </p>
            <p class="mb-6">
                Dengan menggabungkan kurikulum pendidikan nasional yang berkualitas dengan nilai-nilai kepesantrenan yang luhur, RTSQ hadir sebagai solusi pendidikan holistik yang mengembangkan aspek intelektual, spiritual, dan sosial santri.
            </p>
            <p>
                Kami percaya bahwa pendidikan adalah investasi terbaik untuk masa depan, dan Al-Qur'an adalah sumber ilmu dan petunjuk yang akan membimbing generasi menuju kebahagiaan dunia dan akhirat.
            </p>
        </div>
    </div>
</section>

<!-- Vision & Mission -->
<section class="py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mb-16 text-center">
            <h2 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-slate-100 sm:text-4xl">Visi & Misi</h2>
            <p class="mt-4 text-slate-600 dark:text-slate-400 max-w-2xl mx-auto">
                Landasan filosofi yang menjadi panduan dalam setiap langkah kami mencetak generasi unggul.
            </p>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
            <div class="bg-gradient-to-br from-primary/10 to-primary/5 rounded-3xl p-8 lg:p-12">
                <div class="w-16 h-16 bg-primary rounded-2xl flex items-center justify-center mb-6">
                    <span class="material-symbols-outlined text-white text-3xl">visibility</span>
                </div>
                <h3 class="text-2xl font-bold text-slate-900 dark:text-slate-100 mb-6">Visi</h3>
                <p class="text-slate-700 dark:text-slate-300 leading-relaxed text-lg">
                    "Mewujudkan lembaga pendidikan Islam yang unggul dalam IPTEK dan IMTAK untuk melahirkan generasi pemimpin masa depan yang berakhlakul karimah dan berwawasan global."
                </p>
            </div>
            
            <div class="bg-gradient-to-br from-blue-500/10 to-blue-500/5 rounded-3xl p-8 lg:p-12">
                <div class="w-16 h-16 bg-blue-500 rounded-2xl flex items-center justify-center mb-6">
                    <span class="material-symbols-outlined text-white text-3xl">flag</span>
                </div>
                <h3 class="text-2xl font-bold text-slate-900 dark:text-slate-100 mb-6">Misi</h3>
                <div class="space-y-4">
                    <div class="flex items-start gap-4">
                        <div class="mt-1 h-6 w-6 flex-none items-center justify-center rounded-full bg-blue-500 text-white">
                            <span class="material-symbols-outlined text-sm">check</span>
                        </div>
                        <div>
                            <p class="text-slate-700 dark:text-slate-300">Menyelenggarakan pendidikan formal yang integratif dan berkualitas</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="mt-1 h-6 w-6 flex-none items-center justify-center rounded-full bg-blue-500 text-white">
                            <span class="material-symbols-outlined text-sm">check</span>
                        </div>
                        <div>
                            <p class="text-slate-700 dark:text-slate-300">Mengembangkan bakat dan minat santri melalui ekstrakurikuler beragam</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="mt-1 h-6 w-6 flex-none items-center justify-center rounded-full bg-blue-500 text-white">
                            <span class="material-symbols-outlined text-sm">check</span>
                        </div>
                        <div>
                            <p class="text-slate-700 dark:text-slate-300">Membangun lingkungan islami yang kondusif untuk pembentukan karakter</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="mt-1 h-6 w-6 flex-none items-center justify-center rounded-full bg-blue-500 text-white">
                            <span class="material-symbols-outlined text-sm">check</span>
                        </div>
                        <div>
                            <p class="text-slate-700 dark:text-slate-300">Menciptakan santri yang hafidz Quran dan mengamalkannya dalam kehidupan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Values -->
<section class="py-24 bg-white dark:bg-background-dark/50">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mb-16 text-center">
            <h2 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-slate-100 sm:text-4xl">Nilai-Nilai RTSQ</h2>
            <p class="mt-4 text-slate-600 dark:text-slate-400">
                Prinsip fundamental yang membentuk karakter dan budaya institusi kami.
            </p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="group rounded-2xl border border-slate-100 dark:border-slate-800 p-8 hover:border-primary/30 transition-all hover:shadow-xl text-center">
                <div class="mb-6 inline-flex h-14 w-14 items-center justify-center rounded-xl bg-primary/10 text-primary group-hover:bg-primary group-hover:text-white transition-colors mx-auto">
                    <span class="material-symbols-outlined text-3xl">auto_awesome</span>
                </div>
                <h4 class="font-bold text-slate-900 dark:text-slate-100 mb-2">Keunggulan</h4>
                <p class="text-sm text-slate-600 dark:text-slate-400">Berusaha untuk yang terbaik dalam semua aspek</p>
            </div>
            
            <div class="group rounded-2xl border border-slate-100 dark:border-slate-800 p-8 hover:border-primary/30 transition-all hover:shadow-xl text-center">
                <div class="mb-6 inline-flex h-14 w-14 items-center justify-center rounded-xl bg-primary/10 text-primary group-hover:bg-primary group-hover:text-white transition-colors mx-auto">
                    <span class="material-symbols-outlined text-3xl">favorite</span>
                </div>
                <h4 class="font-bold text-slate-900 dark:text-slate-100 mb-2">Cinta Al-Qur'an</h4>
                <p class="text-sm text-slate-600 dark:text-slate-400">Menjadikan Al-Qur'an sebagai pedoman hidup</p>
            </div>
            
            <div class="group rounded-2xl border border-slate-100 dark:border-slate-800 p-8 hover:border-primary/30 transition-all hover:shadow-xl text-center">
                <div class="mb-6 inline-flex h-14 w-14 items-center justify-center rounded-xl bg-primary/10 text-primary group-hover:bg-primary group-hover:text-white transition-colors mx-auto">
                    <span class="material-symbols-outlined text-3xl">diversity_1</span>
                </div>
                <h4 class="font-bold text-slate-900 dark:text-slate-100 mb-2">Karakter</h4>
                <p class="text-sm text-slate-600 dark:text-slate-400">Membentuk akhlakul karimah dalam setiap santri</p>
            </div>
            
            <div class="group rounded-2xl border border-slate-100 dark:border-slate-800 p-8 hover:border-primary/30 transition-all hover:shadow-xl text-center">
                <div class="mb-6 inline-flex h-14 w-14 items-center justify-center rounded-xl bg-primary/10 text-primary group-hover:bg-primary group-hover:text-white transition-colors mx-auto">
                    <span class="material-symbols-outlined text-3xl">public</span>
                </div>
                <h4 class="font-bold text-slate-900 dark:text-slate-100 mb-2">Wawasan Global</h4>
                <p class="text-sm text-slate-600 dark:text-slate-400">Mempersiapkan santri untuk tantangan global</p>
            </div>
        </div>
    </div>
</section>

<!-- Facilities -->
<section class="py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mb-16 text-center">
            <h2 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-slate-100 sm:text-4xl">Fasilitas</h2>
            <p class="mt-4 text-slate-600 dark:text-slate-400">
                Infrastruktur modern dan lengkap untuk mendukung proses pembelajaran yang optimal.
            </p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="group rounded-2xl border border-slate-100 dark:border-slate-800 p-8 hover:border-primary/30 transition-all hover:shadow-xl">
                <div class="mb-6 inline-flex h-14 w-14 items-center justify-center rounded-xl bg-primary/10 text-primary group-hover:bg-primary group-hover:text-white transition-colors">
                    <span class="material-symbols-outlined text-3xl">home</span>
                </div>
                <h3 class="text-xl font-bold text-slate-900 dark:text-slate-100 mb-3">Asrama Modern</h3>
                <p class="text-slate-600 dark:text-slate-400 text-sm">Fasilitas asrama yang nyaman dan bersih dengan pengawasan 24 jam untuk kenyamanan santri.</p>
            </div>
            
            <div class="group rounded-2xl border border-slate-100 dark:border-slate-800 p-8 hover:border-primary/30 transition-all hover:shadow-xl">
                <div class="mb-6 inline-flex h-14 w-14 items-center justify-center rounded-xl bg-primary/10 text-primary group-hover:bg-primary group-hover:text-white transition-colors">
                    <span class="material-symbols-outlined text-3xl">menu_book</span>
                </div>
                <h3 class="text-xl font-bold text-slate-900 dark:text-slate-100 mb-3">Perpustakaan</h3>
                <p class="text-slate-600 dark:text-slate-400 text-sm">Koleksi buku lengkap, ruang belajar nyaman, dan akses digital library untuk mendukung pembelajaran.</p>
            </div>
            
            <div class="group rounded-2xl border border-slate-100 dark:border-slate-800 p-8 hover:border-primary/30 transition-all hover:shadow-xl">
                <div class="mb-6 inline-flex h-14 w-14 items-center justify-center rounded-xl bg-primary/10 text-primary group-hover:bg-primary group-hover:text-white transition-colors">
                    <span class="material-symbols-outlined text-3xl">science</span>
                </div>
                <h3 class="text-xl font-bold text-slate-900 dark:text-slate-100 mb-3">Lab Komputer & Sains</h3>
                <p class="text-slate-600 dark:text-slate-400 text-sm">Laboratorium modern untuk mendukung pembelajaran sains dan teknologi informasi.</p>
            </div>
            
            <div class="group rounded-2xl border border-slate-100 dark:border-slate-800 p-8 hover:border-primary/30 transition-all hover:shadow-xl">
                <div class="mb-6 inline-flex h-14 w-14 items-center justify-center rounded-xl bg-primary/10 text-primary group-hover:bg-primary group-hover:text-white transition-colors">
                    <span class="material-symbols-outlined text-3xl">mosque</span>
                </div>
                <h3 class="text-xl font-bold text-slate-900 dark:text-slate-100 mb-3">Masjid & Musholla</h3>
                <p class="text-slate-600 dark:text-slate-400 text-sm">Fasilitas ibadah yang representatif untuk kegiatan spiritual dan pembelajaran agama.</p>
            </div>
            
            <div class="group rounded-2xl border border-slate-100 dark:border-slate-800 p-8 hover:border-primary/30 transition-all hover:shadow-xl">
                <div class="mb-6 inline-flex h-14 w-14 items-center justify-center rounded-xl bg-primary/10 text-primary group-hover:bg-primary group-hover:text-white transition-colors">
                    <span class="material-symbols-outlined text-3xl">sports_soccer</span>
                </div>
                <h3 class="text-xl font-bold text-slate-900 dark:text-slate-100 mb-3">Olahraga</h3>
                <p class="text-slate-600 dark:text-slate-400 text-sm">Lapangan olahraga multifungsi untuk mendukung kesehatan dan pengembangan bakat santri.</p>
            </div>
            
            <div class="group rounded-2xl border border-slate-100 dark:border-slate-800 p-8 hover:border-primary/30 transition-all hover:shadow-xl">
                <div class="mb-6 inline-flex h-14 w-14 items-center justify-center rounded-xl bg-primary/10 text-primary group-hover:bg-primary group-hover:text-white transition-colors">
                    <span class="material-symbols-outlined text-3xl">restaurant</span>
                </div>
                <h3 class="text-xl font-bold text-slate-900 dark:text-slate-100 mb-3">Kantin Sehat</h3>
                <p class="text-slate-600 dark:text-slate-400 text-sm">Menu makanan bergizi dan halal untuk memenuhi kebutuhan gizi santri sehari-hari.</p>
            </div>
        </div>
    </div>
</section>

<!-- Statistics -->
<section class="py-24 bg-gradient-to-r from-primary/10 to-primary/5">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mb-16 text-center">
            <h2 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-slate-100 sm:text-4xl">Prestasi & Statistik</h2>
            <p class="mt-4 text-slate-600 dark:text-slate-400">
                Bukti nyata komitmen kami terhadap kualitas pendidikan dan kesuksesan santri.
            </p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="text-center">
                <div class="text-5xl font-bold text-primary mb-4">500+</div>
                <p class="text-slate-700 dark:text-slate-300 font-medium">Santri Aktif</p>
            </div>
            <div class="text-center">
                <div class="text-5xl font-bold text-primary mb-4">50+</div>
                <p class="text-slate-700 dark:text-slate-300 font-medium">Pengajar Profesional</p>
            </div>
            <div class="text-center">
                <div class="text-5xl font-bold text-primary mb-4">15+</div>
                <p class="text-slate-700 dark:text-slate-300 font-medium">Tahun Pengalaman</p>
            </div>
            <div class="text-center">
                <div class="text-5xl font-bold text-primary mb-4">100%</div>
                <p class="text-slate-700 dark:text-slate-300 font-medium">Kelulusan</p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Info -->
<section class="py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mb-16 text-center">
            <h2 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-slate-100 sm:text-4xl">Hubungi Kami</h2>
            <p class="mt-4 text-slate-600 dark:text-slate-400">
                Kami siap membantu menjawab pertanyaan dan memberikan informasi yang Anda butuhkan.
            </p>
        </div>
        <div class="bg-white dark:bg-slate-800 rounded-3xl p-8 lg:p-12 shadow-lg">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <div>
                    <h3 class="text-xl font-bold text-slate-900 dark:text-slate-100 mb-8">Informasi Kontak</h3>
                    <div class="space-y-6">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center">
                                <span class="material-symbols-outlined text-primary text-xl">location_on</span>
                            </div>
                            <div>
                                <p class="font-medium text-slate-900 dark:text-slate-100">Alamat</p>
                                <p class="text-slate-600 dark:text-slate-400">Dsn.Brobot, RT.01/RW.03, Dusun I, Tambaksogra, Kec. Sumbang</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center">
                                <span class="material-symbols-outlined text-primary text-xl">call</span>
                            </div>
                            <div>
                                <p class="font-medium text-slate-900 dark:text-slate-100">Telepon</p>
                                <p class="text-slate-600 dark:text-slate-400">0813-1636-4038</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center">
                                <span class="material-symbols-outlined text-primary text-xl">mail</span>
                            </div>
                            <div>
                                <p class="font-medium text-slate-900 dark:text-slate-100">Email</p>
                                <p class="text-slate-600 dark:text-slate-400">info@rtsq.sch.id</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div>
                    <h3 class="text-xl font-bold text-slate-900 dark:text-slate-100 mb-8">Jam Operasional</h3>
                    <div class="space-y-4">
                        <div class="flex justify-between py-3 border-b border-slate-200 dark:border-slate-700">
                            <span class="text-slate-600 dark:text-slate-400">Senin - Jumat</span>
                            <span class="font-medium text-slate-900 dark:text-slate-100">07:00 - 17:00</span>
                        </div>
                        <div class="flex justify-between py-3 border-b border-slate-200 dark:border-slate-700">
                            <span class="text-slate-600 dark:text-slate-400">Sabtu</span>
                            <span class="font-medium text-slate-900 dark:text-slate-100">07:00 - 12:00</span>
                        </div>
                        <div class="flex justify-between py-3">
                            <span class="text-slate-600 dark:text-slate-400">Minggu</span>
                            <span class="font-medium text-slate-900 dark:text-slate-100">Libur</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-24 bg-primary/5">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-slate-100 sm:text-4xl">Bergabung dengan Keluarga RTSQ</h2>
        <p class="mt-4 text-lg text-slate-600 dark:text-slate-400 max-w-2xl mx-auto">
            Mari wujudkan impian putra-putri Anda menjadi generasi Qur'ani yang unggul, berkarakter, dan siap menghadapi masa depan.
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
