<?php
require_once __DIR__ . '/../includes/fungsi.php';
wajib_tamu();

$username = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $user = ambil_satu($db, 'SELECT id, nama_lengkap, password FROM users WHERE username = ?', 's', [$username]);
        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);               // cegah session fixation
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['nama']    = $user['nama_lengkap'];
            flash('sukses', 'Selamat datang, ' . $user['nama_lengkap'] . '!');
            redirect('pages/dashboard.php');
        }
        $error = 'Username atau password salah.';
    }
}

$judul = 'Masuk';
$halaman = 'login';
require __DIR__ . '/../includes/header.php';
?>
<section class="kartu form-sempit">
    <h1>Masuk ke akun petugas</h1>
    <?php if ($error): ?><div class="notifikasi notifikasi-error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" novalidate>
        <?= csrf_field() ?>
        <div class="bidang">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?= e($username) ?>" autocomplete="username" required autofocus>
        </div>
        <div class="bidang">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" autocomplete="current-password" required>
        </div>
        <button type="submit" class="tombol tombol-penuh">Masuk</button>
    </form>
    <p class="catatan">Belum punya akun? <a href="<?= e(url('auth/register.php')) ?>">Daftar di sini</a>.</p>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
