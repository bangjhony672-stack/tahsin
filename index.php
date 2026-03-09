<?php
$page_title = 'RTSQ - Rumah Tahsin Salman Qurani';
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
                    Penerimaan Santri Baru 2026/2027
                </div>
                <h1 class="text-4xl font-black leading-[1.1] tracking-tight text-slate-900 dark:text-slate-100 sm:text-5xl lg:text-6xl">
                    Membentuk Generasi <span class="text-primary">Qur'ani</span> yang Unggul dan Berkarakter
                </h1>
                <p class="text-lg leading-relaxed text-slate-600 dark:text-slate-400">
                    RTSQ - Rumah Tahsin Salman Qurani - Pendidikan Berkualitas, Spiritual, dan Berwawasan Global untuk melahirkan pemimpin masa depan yang berakhlakul karimah.
                </p>
                <div class="flex flex-wrap gap-4">
                    <button onclick="window.location.href='pendaftaran.php'" class="flex h-14 items-center justify-center rounded-xl bg-primary px-8 text-base font-bold text-white hover:shadow-xl transition-all">
                        Daftar Sekarang
                    </button>
                    <button onclick="window.location.href='profil.php'" class="flex h-14 items-center justify-center rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 px-8 text-base font-bold hover:bg-slate-50 transition-all">
                        Lihat Profil
                    </button>
                </div>
            </div>
            <div class="relative">
                <div class="aspect-[4/3] rounded-3xl overflow-hidden shadow-2xl shadow-primary/10 ring-8 ring-primary/5">
                    <div class="h-full w-full bg-cover bg-center" data-alt="Santri belajar di lingkungan kampus yang asri dan tenang" style="background-image: url('assets/img/home.jpeg');"></div>
                </div>
                <div class="absolute -bottom-6 -left-6 rounded-2xl bg-white dark:bg-slate-800 p-6 shadow-xl border border-primary/10 max-w-xs">
                    <div class="flex gap-4 items-center">
                        <div class="h-12 w-12 rounded-full bg-accent-gold/20 flex items-center justify-center text-accent-gold">
                            <span class="material-symbols-outlined">stars</span>
                        </div>
                        <div>
                            <p class="text-sm font-bold">Metode UMMI</p>
                            <p class="text-xs text-slate-500">Standar Nasional Pendidikan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-24 bg-white dark:bg-background-dark/50">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mb-16 text-center">
            <h2 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-slate-100 sm:text-4xl">Keunggulan Pendidikan Kami</h2>
            <p class="mt-4 text-slate-600 dark:text-slate-400">Kurikulum terpadu untuk keseimbangan duniawi dan ukhrawi.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="group rounded-2xl border border-slate-100 dark:border-slate-800 p-8 hover:border-primary/30 transition-all hover:shadow-xl">
                <div class="mb-6 inline-flex h-14 w-14 items-center justify-center rounded-xl bg-primary/10 text-primary group-hover:bg-primary group-hover:text-white transition-colors">
                    <span class="material-symbols-outlined text-3xl">menu_book</span>
                </div>
                <h3 class="text-xl font-bold mb-3">Kurikulum Nasional & Internasional</h3>
                <p class="text-slate-600 dark:text-slate-400 leading-relaxed">Integrasi kurikulum modern berstandar global dengan nilai-nilai luhur keislaman yang kontekstual.</p>
            </div>
            <div class="group rounded-2xl border border-slate-100 dark:border-slate-800 p-8 hover:border-primary/30 transition-all hover:shadow-xl">
                <div class="mb-6 inline-flex h-14 w-14 items-center justify-center rounded-xl bg-primary/10 text-primary group-hover:bg-primary group-hover:text-white transition-colors">
                    <span class="material-symbols-outlined text-3xl">auto_stories</span>
                </div>
                <h3 class="text-xl font-bold mb-3">Tahfidz Al-Qur'an</h3>
                <p class="text-slate-600 dark:text-slate-400 leading-relaxed">Program hafalan Al-Qur'an intensif dengan metode mutqin, mencetak hafidz yang faham makna.</p>
            </div>
            <div class="group rounded-2xl border border-slate-100 dark:border-slate-800 p-8 hover:border-primary/30 transition-all hover:shadow-xl">
                <div class="mb-6 inline-flex h-14 w-14 items-center justify-center rounded-xl bg-primary/10 text-primary group-hover:bg-primary group-hover:text-white transition-colors">
                    <span class="material-symbols-outlined text-3xl">diversity_1</span>
                </div>
                <h3 class="text-xl font-bold mb-3">Character Building</h3>
                <p class="text-slate-600 dark:text-slate-400 leading-relaxed">Pembentukan akhlakul karimah, kemandirian, dan jiwa kepemimpinan melalui disiplin pesantren.</p>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div class="order-2 lg:order-1">
                <div class="aspect-video lg:aspect-square rounded-3xl overflow-hidden shadow-2xl">
                    <div class="h-full w-full bg-cover bg-center" data-alt="Gedung asrama dan fasilitas modern pesantren" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDEzRpR-mIlt3mcqoh2fgfBgW-ZtMqGJZchwZkViNI1aMOO5u20-6xRTGWBDQGoFPURrTOVJGj9TlHjjLOXUKFBFsBHJF9PjIeAdgmuBL_Gm8k7KYNH7jUL9QS7JvAqE57flSrNGh-VPrB6B7lhOjEU8UE3n7_1cBh_RsXIAIGepPvZFAkcTPgV5OsbPKmiN9WBDQqxDc-BkeFe9MgP2Aj1ExPlNnowSVIEvx-SPy3DLhyEwMRr-iVGYffIW7uRMkMzrv3z4zxOfD0');"></div>
                </div>
            </div>
            <div class="order-1 lg:order-2 flex flex-col gap-6">
                <h2 class="text-3xl font-bold tracking-tight sm:text-4xl text-slate-900 dark:text-slate-100">Mewujudkan Lembaga Pendidikan Islam Modern yang Unggul</h2>
                <div class="space-y-4">
                    <div class="flex gap-4">
                        <div class="mt-1 h-6 w-6 flex-none items-center justify-center rounded-full bg-primary text-white">
                            <span class="material-symbols-outlined text-sm">check</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-lg">Visi</h4>
                            <p class="text-slate-600 dark:text-slate-400">Mewujudkan lembaga pendidikan Islam yang unggul dalam IPTEK dan IMTAK untuk melahirkan generasi pemimpin masa depan.</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="mt-1 h-6 w-6 flex-none items-center justify-center rounded-full bg-primary text-white">
                            <span class="material-symbols-outlined text-sm">check</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-lg">Misi</h4>
                            <p class="text-slate-600 dark:text-slate-400">Menyelenggarakan pendidikan formal yang integratif, mengembangkan bakat minat santri, serta membangun lingkungan yang islami.</p>
                        </div>
                    </div>
                </div>
                <div class="mt-4 pt-6 border-t border-slate-200 dark:border-slate-800">
                    <p class="italic text-slate-500">"Sebaik-baik orang di antara kalian adalah yang belajar Al-Qur'an dan mengajarkannya.."</p>
                    <p class="mt-2 font-bold">— HR. Bukhari</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Programs Section -->
<section class="py-24 bg-primary/5">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mb-16 text-center max-w-2xl mx-auto">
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
                    <a class="text-primary font-bold text-sm inline-flex items-center gap-2 group" href="program.php">
                        Selengkapnya <span class="material-symbols-outlined text-sm group-hover:translate-x-1 transition-transform">arrow_forward</span>
                    </a>
                </div>
            </div>
            <div class="overflow-hidden rounded-2xl bg-white dark:bg-slate-800 shadow-sm hover:shadow-xl transition-all border border-slate-100 dark:border-slate-700">
                <div class="h-48 w-full bg-cover bg-center" data-alt="Siswa SMP di laboratorium sains" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDtbHeHIuJQSsbwaJj_8sWzpI4X16B4ngDamMwTpAw-bGWKTTB3cmCEy8UbgsD6c10Z7Ulzxz_kjJZupu0va0Oqwy7Yb8sYaJ24rLqGTbbv0oVwr6cP3l93mjYpQbSVs865vEWHZ56PGIvqYvo79dwqHkPjz-VBb7UuH9mgKudFnqGKtF3H2I6-cx5O5okH_oyEnzT478yodZVZUdFuNqRVdPdJqJLHDkc_FsR_yGqSaVohi07HuMiD4vFJ39vZllPjLB6HoymDkRg');"></div>
                <div class="p-8">
                    <span class="inline-block px-3 py-1 bg-primary/10 text-primary text-xs font-bold rounded mb-4">SMP ISLAM</span>
                    <h3 class="text-xl font-bold mb-4">SMP Baitussalam</h3>
                    <p class="text-slate-600 dark:text-slate-400 mb-6 text-sm">Penguatan tahfidz dan pembinaan karakter remaja di lingkungan yang terjaga.</p>
                    <a class="text-primary font-bold text-sm inline-flex items-center gap-2 group" href="program.php">
                        Selengkapnya <span class="material-symbols-outlined text-sm group-hover:translate-x-1 transition-transform">arrow_forward</span>
                    </a>
                </div>
            </div>
            <div class="overflow-hidden rounded-2xl bg-white dark:bg-slate-800 shadow-sm hover:shadow-xl transition-all border border-slate-100 dark:border-slate-700">
                <div class="h-48 w-full bg-cover bg-center" data-alt="Mahasiswa SMA di perpustakaan" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuArYoPBpvgSucF4OlLpSj2pJr7UvPrE0XvV8Pfg2jrubxFz_Zru2DD1TAx9ob0utobEcbOF5Y9ySH6zseXQRIx0Wp4hTpTRf19bBfo4chzUxVZS_V4TLTnfMG3Xpi2ECEpDiO-80cpZrasPpRZZLqXnRkiYe9JL20b2w90kMd8oaTtMav3KNbOEx8usqE8NbMf6ZiR_dFVbaRDXfSwt4dkQLcpTuXkOZltrgXH9OY2ADjwmCKJkGLnJf-QLqtHdt0Ewv1NItGN84a8');"></div>
                <div class="p-8">
                    <span class="inline-block px-3 py-1 bg-primary/10 text-primary text-xs font-bold rounded mb-4">SMA ISLAM</span>
                    <h3 class="text-xl font-bold mb-4">SMA Baitussalam</h3>
                    <p class="text-slate-600 dark:text-slate-400 mb-6 text-sm">Persiapan masuk PTN favorit dan penguasaan bahasa asing secara aktif (Arab & Inggris).</p>
                    <a class="text-primary font-bold text-sm inline-flex items-center gap-2 group" href="program.php">
                        Selengkapnya <span class="material-symbols-outlined text-sm group-hover:translate-x-1 transition-transform">arrow_forward</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- News/Blog Section -->
<section class="py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
            <div>
                <h2 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-slate-100">Berita & Artikel</h2>
                <p class="mt-2 text-slate-600 dark:text-slate-400">Update terbaru kegiatan dan prestasi santri Baitussalam.</p>
            </div>
            <button onclick="window.location.href='berita.php'" class="text-primary font-bold border-b-2 border-primary hover:text-primary/70 hover:border-primary/70 transition-all">
                Lihat Semua Berita
            </button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php
            // Query to get latest 4 news articles
            $sql = "SELECT id, judul, gambar, tanggal, slug FROM berita ORDER BY tanggal DESC LIMIT 4";
            $result = $conn->query($sql);
            
            if ($result && $result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo '<div class="group cursor-pointer" onclick="window.location.href=\'detail_berita.php?id=' . $row['id'] . '&slug=' . $row['slug'] . '\'">';
                    echo '<div class="relative mb-4 aspect-video rounded-xl overflow-hidden">';
                    echo '<div class="h-full w-full bg-cover bg-center transition-transform duration-500 group-hover:scale-110" data-alt="' . htmlspecialchars($row['judul']) . '" style="background-image: url(\'assets/img/' . htmlspecialchars($row['gambar']) . '\');"></div>';
                    echo '</div>';
                    echo '<p class="text-xs text-slate-500 mb-2 font-medium">' . format_date($row['tanggal']) . '</p>';
                    echo '<h4 class="font-bold text-slate-900 dark:text-slate-100 group-hover:text-primary transition-colors">' . htmlspecialchars($row['judul']) . '</h4>';
                    echo '</div>';
                }
            } else {
                // Display placeholder news items if database is empty
                $placeholder_news = [
                    ['judul' => 'Santri Baitussalam Raih Juara 1 Tahfidz Nasional', 'tanggal' => '2023-10-12', 'gambar' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAkg0gWKflzovYByxXCufSN6nDzWxPJ4FgDaclTvX7HlwoJLCR7Da7KN898Pku_3Nxy03kGVz5gnaGiC1lw9DN_3YvJuYKETNSPGMduIgR249X8a_uW6oo6RvusMSJ8UA-XGw__04C1zFeq778rP3UsQtfPVIjzGt0wRJ-pNMC1beehhPSd3_nm9qci7_U0QVX8dlIWEo8qaLX1zvDmG-soMMdO44M9Kl1vFArzIn-WhqHZhxZKAzu8vHojas5PkX1O3Q7VcuwAQ4Y'],
                    ['judul' => 'Seminar Parenting: Mendidik Anak di Era Digital', 'tanggal' => '2023-10-08', 'gambar' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCTRpMtUbx1SsCbzDnj7fJDeBvLVz0rZjzruu9vYAlbIePHb3MEuQkt2wtmGgZ9AWYvPyd2PLMfsSZffxV_UFSp8-pPm6gQlZVig-vRIQhlCna5nuVvUdsfpxiJUD_inD3m4R-1jmtgl0knjFahLr7V1IOmtQH78TInGlU6Vy0C4DBsHHCkSjZTv2Wgg2CNU4OmPdCq3FWr9s8OxlTCD6QQirRAX6vCIfBi7fixSAPU4OzNlCwZuxnMo91xy9RX7xJvbIARMvCobVw'],
                    ['judul' => 'Bakti Sosial Santri di Lingkungan Sekitar Kampus', 'tanggal' => '2023-10-05', 'gambar' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDn8MHQyDu0y6uhQuTcp9VnBspoEvZYDyj7H1t8RIcmy8BgS7fMQfoub9GlF1PHoSvDjz5YFbfAgQIWmr-ZMhLVe-VTSUgWeaYJu8ORDI-0et9Y2g-ZAViIc31DCeP8pEfVgXxZJz6Qwds37cfY3A3TNyB32ADRdNAvrsPQe8ygrl4Uwd8Z4BlHx03ELPn8gIsLInDkUAl_T0XYLYZl6a8GLKaVeLX5J1Suh8DyN6T8Tp0jKnf0l-qkHoVw-F0S3judre1DCEtg48k'],
                    ['judul' => 'Peningkatan Kualitas Guru Melalui Workshop Internasional', 'tanggal' => '2023-10-01', 'gambar' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuC7-fB4E-iDEYXDVtY5r5eq2T8WyhiaaQT7LfXW5B_Tj_Kf7JfeNF6LcyWcg2KVYaEr3eBKGCD-aNmNuAvs6Xhh1T5ZJds6eXgOZIhzr7rcMf_IIcYkGYAIFouj2ZxxJahKt-EUQsV5Zlgp0ZNy_hBI489nBP_IlEDh-FddHuXnbSjfBeAjKBYdbiyGxFgXU2Xh_5DINc3gm8uSv_0oyXDBJTxPqryHRpUcI6aEPSOEagLnzsfevBMCxE5l1kHD06pabc7_6wvxYb4']
                ];
                
                foreach ($placeholder_news as $news) {
                    echo '<div class="group cursor-pointer">';
                    echo '<div class="relative mb-4 aspect-video rounded-xl overflow-hidden">';
                    echo '<div class="h-full w-full bg-cover bg-center transition-transform duration-500 group-hover:scale-110" data-alt="' . htmlspecialchars($news['judul']) . '" style="background-image: url(\'' . $news['gambar'] . '\');"></div>';
                    echo '</div>';
                    echo '<p class="text-xs text-slate-500 mb-2 font-medium">' . format_date($news['tanggal']) . '</p>';
                    echo '<h4 class="font-bold text-slate-900 dark:text-slate-100 group-hover:text-primary transition-colors">' . htmlspecialchars($news['judul']) . '</h4>';
                    echo '</div>';
                }
            }
            ?>
        </div>
    </div>
</section>

<?php require_once 'layout/footer.php'; ?>
