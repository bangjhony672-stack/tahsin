<?php
$page_title = 'Pendaftaran Santri Baru - RTSQ';
require_once 'layout/header.php';

// Debug: Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<!-- DEBUG: Form submitted with " . count($_POST) . " fields -->";
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Clean and validate input
    $nama_sekolah = clean_input($_POST['nama_sekolah'] ?? '');
    $lembaga = clean_input($_POST['lembaga'] ?? '');
    $tingkatan = clean_input($_POST['tingkatan'] ?? '');
    $nama_santri = clean_input($_POST['nama_santri'] ?? '');
    $jenis_kelamin = clean_input($_POST['jenis_kelamin'] ?? '');
    $email = clean_input($_POST['email'] ?? '');
    $telepon = clean_input($_POST['telepon'] ?? '');
    $telepon_ibu = clean_input($_POST['telepon_ibu'] ?? '');
    $username = clean_input($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    
    $errors = [];
    
    // Validation
    if (empty($nama_sekolah)) $errors[] = "Nama sekolah harus dipilih";
    if (empty($lembaga)) $errors[] = "Lembaga harus dipilih";
    if (empty($tingkatan)) $errors[] = "Tingkatan harus dipilih";
    if (empty($nama_santri)) $errors[] = "Nama santri harus diisi";
    if (empty($jenis_kelamin)) $errors[] = "Jenis kelamin harus dipilih";
    if (empty($email)) $errors[] = "Email harus diisi";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Format email tidak valid";
    if (empty($telepon)) $errors[] = "Nomor telepon harus diisi";
    if (empty($username)) $errors[] = "Username harus diisi";
    if (strlen($password) < 8) $errors[] = "Password minimal 8 karakter";
    if ($password !== $password_confirm) $errors[] = "Password dan konfirmasi tidak cocok";
    
    // Check if username already exists
    if (empty($errors)) {
        $check_stmt = $conn->prepare("SELECT id FROM pendaftaran WHERE username = ?");
        $check_stmt->bind_param("s", $username);
        $check_stmt->execute();
        if ($check_stmt->get_result()->num_rows > 0) {
            $errors[] = "Username sudah digunakan";
        }
    }
    
    // If no errors, save to database
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $tanggal_daftar = date('Y-m-d H:i:s');
        $status = 'pending';
        
        $stmt = $conn->prepare("INSERT INTO pendaftaran (nama_sekolah, lembaga, tingkatan, nama_santri, jenis_kelamin, email, telepon, telepon_ibu, username, password, tanggal_daftar, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssssssss", $nama_sekolah, $lembaga, $tingkatan, $nama_santri, $jenis_kelamin, $email, $telepon, $telepon_ibu, $username, $hashed_password, $tanggal_daftar, $status);
        
        if ($stmt->execute()) {
            $success_message = "Pendaftaran berhasil! Kami akan menghubungi Anda segera.";
            // Clear form data
            $_POST = [];
        } else {
            $errors[] = "Terjadi kesalahan saat menyimpan data. Silakan coba lagi.";
        }
    }
}
?>

<style>
    .form-select-icon {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236e9966' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
        background-position: right 0.5rem center;
        background-repeat: no-repeat;
        background-size: 1.5em 1.5em;
        padding-right: 2.5rem;
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
    }
</style>

<!-- Hero Section -->
<section class="relative overflow-hidden pt-12 pb-20 lg:pt-20 lg:pb-32">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <div class="inline-flex items-center gap-2 rounded-full bg-primary/10 px-4 py-1.5 text-primary text-sm font-semibold mb-6">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-primary"></span>
                </span>
                Penerimaan Santri Baru 2026/2027
            </div>
            <h1 class="text-4xl font-black leading-[1.1] tracking-tight text-slate-900 dark:text-slate-100 sm:text-5xl lg:text-6xl mb-6">
                Daftar <span class="text-primary">Sekarang</span> untuk Masa Depan
            </h1>
            <p class="text-lg leading-relaxed text-slate-600 dark:text-slate-400 max-w-2xl mx-auto">
                Penerimaan Santri Baru (PSB) - Isi formulir pendaftaran dengan lengkap untuk bergabung dengan keluarga RTSQ.
            </p>
        </div>
    </div>
</section>

<!-- Registration Form Section -->
<section class="py-24">
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
        <!-- Success/Error Messages -->
        <?php if (isset($success_message)): ?>
        <div class="mb-8 p-6 bg-green-100 border border-green-400 text-green-700 rounded-2xl">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-2xl">check_circle</span>
                <div>
                    <p class="font-bold">Pendaftaran Berhasil!</p>
                    <p><?php echo $success_message; ?></p>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
        <div class="mb-8 p-6 bg-red-100 border border-red-400 text-red-700 rounded-2xl">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-2xl">error</span>
                <div>
                    <p class="font-bold">Terjadi Kesalahan:</p>
                    <ul class="list-disc list-inside mt-2">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo $error; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <form method="POST" class="space-y-8 rounded-3xl bg-white dark:bg-slate-800 p-8 lg:p-12 shadow-xl shadow-primary/5 border border-slate-100 dark:border-slate-700">
    <!-- Section: Informasi Sekolah -->
    <div class="space-y-6">
        <div class="flex items-center gap-2 border-b border-primary/10 pb-2">
            <span class="material-symbols-outlined text-primary">school</span>
            <h3 class="text-lg font-bold">Informasi Institusi</h3>
        </div>
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
            <div class="flex flex-col gap-2">
                <label class="text-sm font-semibold">Nama Sekolah</label>
                <select name="nama_sekolah" class="form-select-icon h-12 w-full rounded-lg border-slate-200 bg-slate-50 px-4 focus:border-primary focus:ring-primary dark:border-slate-700 dark:bg-slate-800" required>
                    <option value="">Pilih Sekolah</option>
                    <option value="pesantren_utama" <?php echo (isset($_POST['nama_sekolah']) && $_POST['nama_sekolah'] == 'pesantren_utama') ? 'selected' : ''; ?>>RTSQ Utama</option>
                    <option value="pesantren_cabang" <?php echo (isset($_POST['nama_sekolah']) && $_POST['nama_sekolah'] == 'pesantren_cabang') ? 'selected' : ''; ?>>RTSQ Cabang</option>
                </select>
            </div>
            <div class="flex flex-col gap-2">
                <label class="text-sm font-semibold">Lembaga</label>
                <select name="lembaga" class="form-select-icon h-12 w-full rounded-lg border-slate-200 bg-slate-50 px-4 focus:border-primary focus:ring-primary dark:border-slate-700 dark:bg-slate-800" required>
                    <option value="">Pilih Lembaga</option>
                    <option value="madrasah" <?php echo (isset($_POST['lembaga']) && $_POST['lembaga'] == 'madrasah') ? 'selected' : ''; ?>>Madrasah Aliyah</option>
                    <option value="smp" <?php echo (isset($_POST['lembaga']) && $_POST['lembaga'] == 'smp') ? 'selected' : ''; ?>>SMP IT</option>
                    <option value="sd" <?php echo (isset($_POST['lembaga']) && $_POST['lembaga'] == 'sd') ? 'selected' : ''; ?>>SD IT</option>
                    <option value="tahfidz" <?php echo (isset($_POST['lembaga']) && $_POST['lembaga'] == 'tahfidz') ? 'selected' : ''; ?>>Tahfidz Quran</option>
                </select>
            </div>
            <div class="flex flex-col gap-2 sm:col-span-2">
                <label class="text-sm font-semibold">Tingkatan</label>
                <select name="tingkatan" class="form-select-icon h-12 w-full rounded-lg border-slate-200 bg-slate-50 px-4 focus:border-primary focus:ring-primary dark:border-slate-700 dark:bg-slate-800" required>
                    <option value="">Pilih Tingkatan</option>
                    <option value="regular" <?php echo (isset($_POST['tingkatan']) && $_POST['tingkatan'] == 'regular') ? 'selected' : ''; ?>>Reguler</option>
                    <option value="intensive" <?php echo (isset($_POST['tingkatan']) && $_POST['tingkatan'] == 'intensive') ? 'selected' : ''; ?>>Intensif</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Section: Data Diri -->
    <div class="space-y-6">
        <div class="flex items-center gap-2 border-b border-primary/10 pb-2">
            <span class="material-symbols-outlined text-primary">person</span>
            <h3 class="text-lg font-bold">Data Calon Santri</h3>
        </div>
        <div class="grid grid-cols-1 gap-6">
            <div class="flex flex-col gap-2">
                <label class="text-sm font-semibold">Nama Calon Santri (Sesuai Akta Kelahiran)</label>
                <input name="nama_santri" class="h-12 w-full rounded-lg border-slate-200 bg-slate-50 px-4 focus:border-primary focus:ring-primary dark:border-slate-700 dark:bg-slate-800" placeholder="Masukkan nama lengkap" type="text" value="<?php echo isset($_POST['nama_santri']) ? htmlspecialchars($_POST['nama_santri']) : ''; ?>" required>
            </div>
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div class="flex flex-col gap-2">
                    <label class="text-sm font-semibold">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select-icon h-12 w-full rounded-lg border-slate-200 bg-slate-50 px-4 focus:border-primary focus:ring-primary dark:border-slate-700 dark:bg-slate-800" required>
                        <option value="">Pilih Jenis Kelamin</option>
                        <option value="L" <?php echo (isset($_POST['jenis_kelamin']) && $_POST['jenis_kelamin'] == 'L') ? 'selected' : ''; ?>>Laki-laki</option>
                        <option value="P" <?php echo (isset($_POST['jenis_kelamin']) && $_POST['jenis_kelamin'] == 'P') ? 'selected' : ''; ?>>Perempuan</option>
                    </select>
                </div>
                <div class="flex flex-col gap-2">
                    <label class="text-sm font-semibold">Email Aktif</label>
                    <input name="email" class="h-12 w-full rounded-lg border-slate-200 bg-slate-50 px-4 focus:border-primary focus:ring-primary dark:border-slate-700 dark:bg-slate-800" placeholder="contoh@email.com" type="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                </div>
            </div>
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div class="flex flex-col gap-2">
                    <label class="text-sm font-semibold">Telepon Aktif / WhatsApp</label>
                    <input name="telepon" class="h-12 w-full rounded-lg border-slate-200 bg-slate-50 px-4 focus:border-primary focus:ring-primary dark:border-slate-700 dark:bg-slate-800" placeholder="08xxxxxxxxxx" type="tel" value="<?php echo isset($_POST['telepon']) ? htmlspecialchars($_POST['telepon']) : ''; ?>" required>
                    <p class="text-xs text-slate-500 italic">Pastikan nomor terhubung dengan WhatsApp</p>
                </div>
                <div class="flex flex-col gap-2">
                    <label class="text-sm font-semibold">No Telepon Ibu</label>
                    <input name="telepon_ibu" class="h-12 w-full rounded-lg border-slate-200 bg-slate-50 px-4 focus:border-primary focus:ring-primary dark:border-slate-700 dark:bg-slate-800" placeholder="08xxxxxxxxxx" type="tel" value="<?php echo isset($_POST['telepon_ibu']) ? htmlspecialchars($_POST['telepon_ibu']) : ''; ?>" required>
                    <p class="text-xs text-slate-500 italic">Gunakan nomor aktif untuk koordinasi</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Section: Akun -->
    <div class="space-y-6">
        <div class="flex items-center gap-2 border-b border-primary/10 pb-2">
            <span class="material-symbols-outlined text-primary">lock</span>
            <h3 class="text-lg font-bold">Informasi Akun</h3>
        </div>
        <div class="grid grid-cols-1 gap-6">
            <div class="flex flex-col gap-2">
                <label class="text-sm font-semibold">Username</label>
                <input name="username" class="h-12 w-full rounded-lg border-slate-200 bg-slate-50 px-4 focus:border-primary focus:ring-primary dark:border-slate-700 dark:bg-slate-800" placeholder="Buat username unik" type="text" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" required>
            </div>
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div class="flex flex-col gap-2">
                    <label class="text-sm font-semibold">Password</label>
                    <input name="password" class="h-12 w-full rounded-lg border-slate-200 bg-slate-50 px-4 focus:border-primary focus:ring-primary dark:border-slate-700 dark:bg-slate-800" placeholder="Minimal 8 karakter" type="password" required>
                </div>
                <div class="flex flex-col gap-2">
                    <label class="text-sm font-semibold">Konfirmasi Password</label>
                    <input name="password_confirm" class="h-12 w-full rounded-lg border-slate-200 bg-slate-50 px-4 focus:border-primary focus:ring-primary dark:border-slate-700 dark:bg-slate-800" placeholder="Ulangi password" type="password" required>
                </div>
            </div>
        </div>
    </div>

    <div class="pt-8">
        <button type="submit" class="w-full h-14 rounded-xl bg-primary text-white font-bold text-lg hover:bg-primary/90 shadow-lg shadow-primary/20 transition-all active:scale-[0.98]">
            Daftar Sekarang
        </button>
    </div>
</form>
    </div>
</section>

<?php require_once 'layout/footer.php'; ?>

<script>
// Debug form submission
document.querySelector('form').addEventListener('submit', function(e) {
    console.log('Registration form submitted');
    console.log('Form data:', new FormData(this));
    
    // Validate required fields before submission
    const requiredFields = ['nama_sekolah', 'lembaga', 'tingkatan', 'nama_santri', 'jenis_kelamin', 'email', 'telepon', 'username', 'password', 'password_confirm'];
    let isValid = true;
    
    requiredFields.forEach(fieldName => {
        const field = document.querySelector(`[name="${fieldName}"]`);
        if (!field.value.trim()) {
            console.error(`Field ${fieldName} is empty`);
            isValid = false;
        }
    });
    
    if (!isValid) {
        e.preventDefault();
        alert('Mohon lengkapi semua field yang wajib diisi!');
    }
});

// Debug field changes
document.querySelectorAll('input, select').forEach(field => {
    field.addEventListener('change', function() {
        console.log(`Field ${this.name} changed to:`, this.value);
    });
});
</script>
