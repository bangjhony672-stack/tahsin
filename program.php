<?php
$page_title = 'Program Pendidikan - RTSQ';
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
                    Program Pendidikan Unggulan
                </div>
                <h1 class="text-4xl font-black leading-[1.1] tracking-tight text-slate-900 dark:text-slate-100 sm:text-5xl lg:text-6xl">
                    Jenjang Pendidikan <span class="text-primary">Lengkap</span> untuk Masa Depan
                </h1>
                <p class="text-lg leading-relaxed text-slate-600 dark:text-slate-400">
                    RTSQ menawarkan berbagai program pendidikan unggulan dari SD hingga SMA dengan kurikulum integratif yang menggabungkan keunggulan akademik dan nilai-nilai kepesantrenan.
                </p>
                <div class="flex flex-wrap gap-4">
                    <button onclick="window.location.href='pendaftaran.php'" class="flex h-14 items-center justify-center rounded-xl bg-primary px-8 text-base font-bold text-white hover:shadow-xl transition-all">
                        Daftar Sekarang
                    </button>
                    <button onclick="window.location.href='kurikulum.php'" class="flex h-14 items-center justify-center rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 px-8 text-base font-bold hover:bg-slate-50 transition-all">
                        Lihat Kurikulum
                    </button>
                </div>
            </div>
            <div class="relative">
                <div class="aspect-[4/3] rounded-3xl overflow-hidden shadow-2xl shadow-primary/10 ring-8 ring-primary/5">
                    <div class="h-full w-full bg-cover bg-center" data-alt="Santri belajar di kelas modern" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuAYlSNy2EeEx7z7Nv-t75FIxllNj66w2p7jv31keo669nJLOaTF_Gc5ktjy44w06GKATWVlUk3SJ_gZ5sQoNdgPWyHX45tI-Khy8B0YJ7rykbjNv5GxQmSiVkq4BDNM861OjjjacsRBg6hQE5yWOi-HvmE1xT4OuCuVW0DvrIKDnMcGnAI-ig_sKN2SzYShy8xHdSyJcO07o672qlAICIlf2pOENckr7A6JsHZBQJZx3nbYWGTuK7_-w0ipeXqb9NBzKwPzGDwW5oc');"></div>
                </div>
                <div class="absolute -bottom-6 -left-6 rounded-2xl bg-white dark:bg-slate-800 p-6 shadow-xl border border-primary/10 max-w-xs">
                    <div class="flex gap-4 items-center">
                        <div class="h-12 w-12 rounded-full bg-accent-gold/20 flex items-center justify-center text-accent-gold">
                            <span class="material-symbols-outlined">school</span>
                        </div>
                        <div>
                            <p class="text-sm font-bold">Terakreditasi A</p>
                            <p class="text-xs text-slate-500">Semua Jenjang Pendidikan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Programs Section -->
<section class="py-24 bg-white dark:bg-background-dark/50">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mb-16 text-center">
            <h2 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-slate-100 sm:text-4xl">Jenjang Pendidikan</h2>
            <p class="mt-4 text-slate-600 dark:text-slate-400">Tersedia berbagai pilihan jenjang pendidikan sesuai dengan kebutuhan putra-putri Anda.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="overflow-hidden rounded-2xl bg-white dark:bg-slate-800 shadow-sm hover:shadow-xl transition-all border border-slate-100 dark:border-slate-700">
                <div class="h-48 w-full bg-cover bg-center" data-alt="Anak-anak sekolah dasar sedang berdiskusi" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuAYlSNy2EeEx7z7Nv-t75FIxllNj66w2p7jv31keo669nJLOaTF_Gc5ktjy44w06GKATWVlUk3SJ_gZ5sQoNdgPWyHX45tI-Khy8B0YJ7rykbjNv5GxQmSiVkq4BDNM861OjjjacsRBg6hQE5yWOi-HvmE1xT4OuCuVW0DvrIKDnMcGnAI-ig_sKN2SzYShy8xHdSyJcO07o672qlAICIlf2pOENckr7A6JsHZBQJZx3nbYWGTuK7_-w0ipeXqb9NBzKwPzGDwW5oc');"></div>
                <div class="p-8">
                    <span class="inline-block px-3 py-1 bg-primary/10 text-primary text-xs font-bold rounded mb-4">SD ISLAM</span>
                    <h3 class="text-xl font-bold mb-4">SD Baitussalam</h3>
                    <p class="text-slate-600 dark:text-slate-400 mb-6 text-sm">Fokus pada pembiasaan ibadah harian dan dasar-dasar baca tulis Al-Qur'an sejak dini.</p>
                    <ul class="space-y-2 mb-6 text-sm text-slate-600 dark:text-slate-400">
                        <li class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary text-sm">check_circle</span>
                            Kurikulum Nasional + Tahfidz
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary text-sm">check_circle</span>
                            Pembiasaan ibadah 5 waktu
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary text-sm">check_circle</span>
                            Ekstrakurikuler Islami
                        </li>
                    </ul>
                    <a class="text-primary font-bold text-sm inline-flex items-center gap-2 group" href="pendaftaran.php">
                        Daftar Sekarang <span class="material-symbols-outlined text-sm group-hover:translate-x-1 transition-transform">arrow_forward</span>
                    </a>
                </div>
            </div>
            <div class="overflow-hidden rounded-2xl bg-white dark:bg-slate-800 shadow-sm hover:shadow-xl transition-all border border-slate-100 dark:border-slate-700">
                <div class="h-48 w-full bg-cover bg-center" data-alt="Siswa SMP di laboratorium sains" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDtbHeHIuJQSsbwaJj_8sWzpI4X16B4ngDamMwTpAw-bGWKTTB3cmCEy8UbgsD6c10Z7Ulzxz_kjJZupu0va0Oqwy7Yb8sYaJ24rLqGTbbv0oVwr6cP3l93mjYpQbSVs865vEWHZ56PGIvqYvo79dwqHkPjz-VBb7UuH9mgKudFnqGKtF3H2I6-cx5O5okH_oyEnzT478yodZVZUdFuNqRVdPdJqJLHDkc_FsR_yGqSaVohi07HuMiD4vFJ39vZllPjLB6HoymDkRg');"></div>
                <div class="p-8">
                    <span class="inline-block px-3 py-1 bg-primary/10 text-primary text-xs font-bold rounded mb-4">SMP ISLAM</span>
                    <h3 class="text-xl font-bold mb-4">SMP Baitussalam</h3>
                    <p class="text-slate-600 dark:text-slate-400 mb-6 text-sm">Penguatan tahfidz dan pembinaan karakter remaja di lingkungan yang terjaga.</p>
                    <ul class="space-y-2 mb-6 text-sm text-slate-600 dark:text-slate-400">
                        <li class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary text-sm">check_circle</span>
                            Kurikulum Merdeka + Islam
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary text-sm">check_circle</span>
                            Target 3 Juz Tahfidz
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary text-sm">check_circle</span>
                            Leadership Training
                        </li>
                    </ul>
                    <a class="text-primary font-bold text-sm inline-flex items-center gap-2 group" href="pendaftaran.php">
                        Daftar Sekarang <span class="material-symbols-outlined text-sm group-hover:translate-x-1 transition-transform">arrow_forward</span>
                    </a>
                </div>
            </div>
            <div class="overflow-hidden rounded-2xl bg-white dark:bg-slate-800 shadow-sm hover:shadow-xl transition-all border border-slate-100 dark:border-slate-700">
                <div class="h-48 w-full bg-cover bg-center" data-alt="Mahasiswa SMA di perpustakaan" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuArYoPBpvgSucF4OlLpSj2pJr7UvPrE0XvV8Pfg2jrubxFz_Zru2DD1TAx9ob0utobEcbOF5Y9ySH6zseXQRIx0Wp4hTpTRf19bBfo4chzUxVZS_V4TLTnfMG3Xpi2ECEpDiO-80cpZrasPpRZZLqXnRkiYe9JL20b2w90kMd8oaTtMav3KNbOEx8usqE8NbMf6ZiR_dFVbaRDXfSwt4dkQLcpTuXkOZltrgXH9OY2ADjwmCKJkGLnJf-QLqtHdt0Ewv1NItGN84a8');"></div>
                <div class="p-8">
                    <span class="inline-block px-3 py-1 bg-primary/10 text-primary text-xs font-bold rounded mb-4">SMA ISLAM</span>
                    <h3 class="text-xl font-bold mb-4">SMA Baitussalam</h3>
                    <p class="text-slate-600 dark:text-slate-400 mb-6 text-sm">Persiapan masuk PTN favorit dan penguasaan bahasa asing secara aktif (Arab & Inggris).</p>
                    <ul class="space-y-2 mb-6 text-sm text-slate-600 dark:text-slate-400">
                        <li class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary text-sm">check_circle</span>
                            Bimbingan PTN
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary text-sm">check_circle</span>
                            Bahasa Arab & Inggris Aktif
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary text-sm">check_circle</span>
                            Tahfidz 5 Juz
                        </li>
                    </ul>
                    <a class="text-primary font-bold text-sm inline-flex items-center gap-2 group" href="pendaftaran.php">
                        Daftar Sekarang <span class="material-symbols-outlined text-sm group-hover:translate-x-1 transition-transform">arrow_forward</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mb-16 text-center">
            <h2 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-slate-100 sm:text-4xl">Program Unggulan</h2>
            <p class="mt-4 text-slate-600 dark:text-slate-400">Program-program khusus untuk mengembangkan potensi santri secara maksimal.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="group rounded-2xl border border-slate-100 dark:border-slate-800 p-8 hover:border-primary/30 transition-all hover:shadow-xl text-center">
                <div class="mb-6 inline-flex h-14 w-14 items-center justify-center rounded-xl bg-primary/10 text-primary group-hover:bg-primary group-hover:text-white transition-colors mx-auto">
                    <span class="material-symbols-outlined text-3xl">psychology</span>
                </div>
                <h3 class="text-xl font-bold mb-3">Tahfidz Quran</h3>
                <p class="text-slate-600 dark:text-slate-400 leading-relaxed text-sm">Program hafalan Al-Qur'an dengan metode UMMI yang terstruktur dan target yang jelas.</p>
            </div>
            <div class="group rounded-2xl border border-slate-100 dark:border-slate-800 p-8 hover:border-primary/30 transition-all hover:shadow-xl text-center">
                <div class="mb-6 inline-flex h-14 w-14 items-center justify-center rounded-xl bg-primary/10 text-primary group-hover:bg-primary group-hover:text-white transition-colors mx-auto">
                    <span class="material-symbols-outlined text-3xl">language</span>
                </div>
                <h3 class="text-xl font-bold mb-3">Bilingual Program</h3>
                <p class="text-slate-600 dark:text-slate-400 leading-relaxed text-sm">Penguasaan bahasa Arab dan Inggris secara aktif untuk persiapan global.</p>
            </div>
            <div class="group rounded-2xl border border-slate-100 dark:border-slate-800 p-8 hover:border-primary/30 transition-all hover:shadow-xl text-center">
                <div class="mb-6 inline-flex h-14 w-14 items-center justify-center rounded-xl bg-primary/10 text-primary group-hover:bg-primary group-hover:text-white transition-colors mx-auto">
                    <span class="material-symbols-outlined text-3xl">computer</span>
                </div>
                <h3 class="text-xl font-bold mb-3">Digital Literacy</h3>
                <p class="text-slate-600 dark:text-slate-400 leading-relaxed text-sm">Keterampilan teknologi informasi dan programming untuk era digital.</p>
            </div>
            <div class="group rounded-2xl border border-slate-100 dark:border-slate-800 p-8 hover:border-primary/30 transition-all hover:shadow-xl text-center">
                <div class="mb-6 inline-flex h-14 w-14 items-center justify-center rounded-xl bg-primary/10 text-primary group-hover:bg-primary group-hover:text-white transition-colors mx-auto">
                    <span class="material-symbols-outlined text-3xl">sports_soccer</span>
                </div>
                <h3 class="text-xl font-bold mb-3">Olahraga & Seni</h3>
                <p class="text-slate-600 dark:text-slate-400 leading-relaxed text-sm">Pengembangan bakat olahraga dan seni untuk keseimbangan jasmani dan rohani.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-24 bg-primary/5">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-slate-100 sm:text-4xl">Siap Bergabung dengan RTSQ?</h2>
        <p class="mt-4 text-lg text-slate-600 dark:text-slate-400 max-w-2xl mx-auto">
            Mari wujudkan impian putra-putri Anda menjadi generasi Qur'ani yang unggul dan berkarakter.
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
