<?php
/** Satu file untuk Tambah (tanpa ?id) dan Edit (?id=...) kategori. */
require_once __DIR__ . '/../includes/fungsi.php';
wajib_login();

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$data = ['nama_kategori' => '', 'deskripsi' => ''];

if ($id > 0) {
    $ada = ambil_satu($db, 'SELECT * FROM kategori WHERE id = ?', 'i', [$id]);
    if (!$ada) {
        flash('error', 'Kategori tidak ditemukan.');
        redirect('pages/kategori.php');
    }
    $data = $ada;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $data['nama_kategori'] = trim($_POST['nama_kategori'] ?? '');
    $data['deskripsi']     = trim($_POST['deskripsi'] ?? '');

    if ($data['nama_kategori'] === '' || panjang($data['nama_kategori']) > 60) {
        $errors[] = 'Nama kategori wajib diisi (maksimal 60 karakter).';
    }
    if (panjang($data['deskripsi']) > 255) {
        $errors[] = 'Deskripsi maksimal 255 karakter.';
    }
    if (!$errors) {
        $kembar = ambil_satu($db, 'SELECT id FROM kategori WHERE nama_kategori = ? AND id <> ?', 'si', [$data['nama_kategori'], $id]);
        if ($kembar) {
            $errors[] = 'Nama kategori sudah ada.';
        }
    }
    if (!$errors) {
        $deskripsi = $data['deskripsi'] !== '' ? $data['deskripsi'] : null;
        if ($id > 0) {
            query($db, 'UPDATE kategori SET nama_kategori = ?, deskripsi = ? WHERE id = ?', 'ssi', [$data['nama_kategori'], $deskripsi, $id]);
            flash('sukses', 'Kategori berhasil diperbarui.');
        } else {
            query($db, 'INSERT INTO kategori (nama_kategori, deskripsi) VALUES (?, ?)', 'ss', [$data['nama_kategori'], $deskripsi]);
            flash('sukses', 'Kategori berhasil ditambahkan.');
        }
        redirect('pages/kategori.php');
    }
}

$judul = $id > 0 ? 'Edit kategori' : 'Tambah kategori';
$halaman = 'kategori';
require __DIR__ . '/../includes/header.php';
?>
<section class="kartu form-sempit">
    <h1><?= e($judul) ?></h1>
    <?php if ($errors): ?>
        <div class="notifikasi notifikasi-error"><ul><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>
    <form method="post" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int) $id ?>">
        <div class="bidang">
            <label for="nama_kategori">Nama kategori</label>
            <input type="text" id="nama_kategori" name="nama_kategori" value="<?= e($data['nama_kategori']) ?>" maxlength="60" required autofocus>
        </div>
        <div class="bidang">
            <label for="deskripsi">Deskripsi (opsional)</label>
            <textarea id="deskripsi" name="deskripsi" rows="3" maxlength="255"><?= e($data['deskripsi']) ?></textarea>
        </div>
        <div class="aksi-form">
            <button type="submit" class="tombol">Simpan</button>
            <a class="tombol tombol-garis" href="<?= e(url('pages/kategori.php')) ?>">Batal</a>
        </div>
    </form>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
