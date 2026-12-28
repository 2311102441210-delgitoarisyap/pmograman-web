<?php
require_once __DIR__ . '/../includes/fungsi.php';
wajib_login();

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$data = ['nomor_anggota' => '', 'nama' => '', 'email' => '', 'telepon' => '', 'alamat' => '', 'tgl_daftar' => date('Y-m-d')];

if ($id > 0) {
    $ada = ambil_satu($db, 'SELECT * FROM anggota WHERE id = ?', 'i', [$id]);
    if (!$ada) {
        flash('error', 'Anggota tidak ditemukan.');
        redirect('pages/anggota.php');
    }
    $data = $ada;
} else {
    // Saran nomor anggota berikutnya, contoh: AGT-0005
    $terakhir = ambil_satu($db, "SELECT MAX(CAST(SUBSTRING(nomor_anggota, 5) AS UNSIGNED)) AS n FROM anggota WHERE nomor_anggota LIKE 'AGT-%'");
    $data['nomor_anggota'] = sprintf('AGT-%04d', ((int) ($terakhir['n'] ?? 0)) + 1);
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    foreach (['nomor_anggota', 'nama', 'email', 'telepon', 'alamat', 'tgl_daftar'] as $f) {
        $data[$f] = trim($_POST[$f] ?? '');
    }

    if (!preg_match('/^[A-Za-z0-9\-]{3,20}$/', $data['nomor_anggota'])) {
        $errors[] = 'Nomor anggota 3-20 karakter (huruf, angka, tanda hubung).';
    }
    if ($data['nama'] === '' || panjang($data['nama']) > 100) {
        $errors[] = 'Nama wajib diisi (maksimal 100 karakter).';
    }
    if ($data['email'] !== '' && (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || panjang($data['email']) > 100)) {
        $errors[] = 'Format email tidak valid.';
    }
    if ($data['telepon'] !== '' && !preg_match('/^[0-9+\-\s]{6,20}$/', $data['telepon'])) {
        $errors[] = 'Nomor telepon hanya boleh berisi angka, spasi, + dan - (6-20 karakter).';
    }
    if (panjang($data['alamat']) > 255) {
        $errors[] = 'Alamat maksimal 255 karakter.';
    }
    $tglOk = DateTime::createFromFormat('Y-m-d', $data['tgl_daftar']);
    if (!$tglOk || $tglOk->format('Y-m-d') !== $data['tgl_daftar']) {
        $errors[] = 'Tanggal daftar tidak valid.';
    }
    if (!$errors && ambil_satu($db, 'SELECT id FROM anggota WHERE nomor_anggota = ? AND id <> ?', 'si', [$data['nomor_anggota'], $id])) {
        $errors[] = 'Nomor anggota sudah dipakai.';
    }

    if (!$errors) {
        $email   = $data['email'] !== '' ? $data['email'] : null;
        $telepon = $data['telepon'] !== '' ? $data['telepon'] : null;
        $alamat  = $data['alamat'] !== '' ? $data['alamat'] : null;
        if ($id > 0) {
            query($db, 'UPDATE anggota SET nomor_anggota=?, nama=?, email=?, telepon=?, alamat=?, tgl_daftar=? WHERE id=?',
                  'ssssssi', [$data['nomor_anggota'], $data['nama'], $email, $telepon, $alamat, $data['tgl_daftar'], $id]);
            flash('sukses', 'Data anggota berhasil diperbarui.');
        } else {
            query($db, 'INSERT INTO anggota (nomor_anggota, nama, email, telepon, alamat, tgl_daftar) VALUES (?,?,?,?,?,?)',
                  'ssssss', [$data['nomor_anggota'], $data['nama'], $email, $telepon, $alamat, $data['tgl_daftar']]);
            flash('sukses', 'Anggota berhasil ditambahkan.');
        }
        redirect('pages/anggota.php');
    }
}

$judul = $id > 0 ? 'Edit anggota' : 'Tambah anggota';
$halaman = 'anggota';
require __DIR__ . '/../includes/header.php';
?>
<section class="kartu form-lebar">
    <h1><?= e($judul) ?></h1>
    <?php if ($errors): ?>
        <div class="notifikasi notifikasi-error"><ul><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>
    <form method="post" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int) $id ?>">
        <div class="grid-form">
            <div class="bidang">
                <label for="nomor_anggota">Nomor anggota</label>
                <input type="text" id="nomor_anggota" name="nomor_anggota" value="<?= e($data['nomor_anggota']) ?>" maxlength="20" required>
            </div>
            <div class="bidang">
                <label for="tgl_daftar">Tanggal daftar</label>
                <input type="date" id="tgl_daftar" name="tgl_daftar" value="<?= e($data['tgl_daftar']) ?>" required>
            </div>
            <div class="bidang bidang-penuh">
                <label for="nama">Nama lengkap</label>
                <input type="text" id="nama" name="nama" value="<?= e($data['nama']) ?>" maxlength="100" required autofocus>
            </div>
            <div class="bidang">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= e($data['email']) ?>" maxlength="100">
            </div>
            <div class="bidang">
                <label for="telepon">Telepon</label>
                <input type="tel" id="telepon" name="telepon" value="<?= e($data['telepon']) ?>" maxlength="20">
            </div>
            <div class="bidang bidang-penuh">
                <label for="alamat">Alamat</label>
                <textarea id="alamat" name="alamat" rows="2" maxlength="255"><?= e($data['alamat']) ?></textarea>
            </div>
        </div>
        <div class="aksi-form">
            <button type="submit" class="tombol">Simpan</button>
            <a class="tombol tombol-garis" href="<?= e(url('pages/anggota.php')) ?>">Batal</a>
        </div>
    </form>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
