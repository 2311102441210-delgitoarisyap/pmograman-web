<?php
require_once __DIR__ . '/../includes/fungsi.php';
wajib_tamu();

$data = ['nama_lengkap' => '', 'username' => ''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $data['nama_lengkap'] = trim($_POST['nama_lengkap'] ?? '');
    $data['username']     = trim($_POST['username'] ?? '');
    $password  = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';

    if ($data['nama_lengkap'] === '' || panjang($data['nama_lengkap']) > 100) {
        $errors[] = 'Nama lengkap wajib diisi (maksimal 100 karakter).';
    }
    if (!preg_match('/^[A-Za-z0-9_]{4,30}$/', $data['username'])) {
        $errors[] = 'Username 4-30 karakter, hanya huruf, angka, dan garis bawah.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Password minimal 6 karakter.';
    }
    if ($password !== $konfirmasi) {
        $errors[] = 'Konfirmasi password tidak sama.';
    }
    if (!$errors && ambil_satu($db, 'SELECT id FROM users WHERE username = ?', 's', [$data['username']])) {
        $errors[] = 'Username sudah dipakai. Pilih username lain.';
    }

    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);   // enkripsi password
        query($db, 'INSERT INTO users (nama_lengkap, username, password) VALUES (?, ?, ?)',
              'sss', [$data['nama_lengkap'], $data['username'], $hash]);
        flash('sukses', 'Registrasi berhasil. Silakan masuk.');
        redirect('auth/login.php');
    }
}

$judul = 'Daftar';
$halaman = 'register';
require __DIR__ . '/../includes/header.php';
?>
<section class="kartu form-sempit">
    <h1>Buat akun petugas</h1>
    <?php if ($errors): ?>
        <div class="notifikasi notifikasi-error">
            <ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
        </div>
    <?php endif; ?>
    <form method="post" novalidate>
        <?= csrf_field() ?>
        <div class="bidang">
            <label for="nama_lengkap">Nama lengkap</label>
            <input type="text" id="nama_lengkap" name="nama_lengkap" value="<?= e($data['nama_lengkap']) ?>" maxlength="100" required>
        </div>
        <div class="bidang">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?= e($data['username']) ?>" maxlength="30" autocomplete="username" required>
            <small>4-30 karakter: huruf, angka, atau garis bawah.</small>
        </div>
        <div class="bidang">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" autocomplete="new-password" required>
            <small>Minimal 6 karakter.</small>
        </div>
        <div class="bidang">
            <label for="konfirmasi">Ulangi password</label>
            <input type="password" id="konfirmasi" name="konfirmasi" autocomplete="new-password" required>
        </div>
        <button type="submit" class="tombol tombol-penuh">Daftar</button>
    </form>
    <p class="catatan">Sudah punya akun? <a href="<?= e(url('auth/login.php')) ?>">Masuk</a>.</p>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
