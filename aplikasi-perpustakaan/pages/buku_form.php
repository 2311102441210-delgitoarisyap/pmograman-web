<?php
/** Tambah (tanpa ?id) dan Edit (?id=...) buku, termasuk upload sampul. */
require_once __DIR__ . '/../includes/fungsi.php';
wajib_login();

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$data = ['kategori_id' => 0, 'judul' => '', 'penulis' => '', 'penerbit' => '', 'tahun_terbit' => '', 'isbn' => '', 'stok' => 1, 'cover' => null];

if ($id > 0) {
    $ada = ambil_satu($db, 'SELECT * FROM buku WHERE id = ?', 'i', [$id]);
    if (!$ada) {
        flash('error', 'Buku tidak ditemukan.');
        redirect('pages/buku.php');
    }
    $data = $ada;
}
$daftarKategori = ambil_semua($db, 'SELECT id, nama_kategori FROM kategori ORDER BY nama_kategori');

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $data['kategori_id']  = (int) ($_POST['kategori_id'] ?? 0);
    $data['judul']        = trim($_POST['judul'] ?? '');
    $data['penulis']      = trim($_POST['penulis'] ?? '');
    $data['penerbit']     = trim($_POST['penerbit'] ?? '');
    $data['tahun_terbit'] = trim($_POST['tahun_terbit'] ?? '');
    $data['isbn']         = trim($_POST['isbn'] ?? '');
    $stokInput            = trim($_POST['stok'] ?? '');
    $data['stok']         = $stokInput;

    if (!ambil_satu($db, 'SELECT id FROM kategori WHERE id = ?', 'i', [$data['kategori_id']])) {
        $errors[] = 'Pilih kategori yang valid.';
    }
    if ($data['judul'] === '' || panjang($data['judul']) > 150) {
        $errors[] = 'Judul wajib diisi (maksimal 150 karakter).';
    }
    if ($data['penulis'] === '' || panjang($data['penulis']) > 100) {
        $errors[] = 'Penulis wajib diisi (maksimal 100 karakter).';
    }
    if (panjang($data['penerbit']) > 100) {
        $errors[] = 'Penerbit maksimal 100 karakter.';
    }
    if ($data['tahun_terbit'] !== '' && (!ctype_digit($data['tahun_terbit']) || $data['tahun_terbit'] < 1000 || $data['tahun_terbit'] > (int) date('Y') + 1)) {
        $errors[] = 'Tahun terbit tidak valid.';
    }
    if ($data['isbn'] !== '' && !preg_match('/^[0-9\-]{10,20}$/', $data['isbn'])) {
        $errors[] = 'ISBN hanya boleh berisi angka dan tanda hubung (10-20 karakter).';
    }
    if ($stokInput === '' || !ctype_digit($stokInput) || (int) $stokInput > 9999) {
        $errors[] = 'Stok harus berupa angka 0-9999.';
    }

    // Upload sampul (opsional) - validasi ekstensi, ukuran, dan isi file
    $coverBaru = null;
    if (!$errors) {
        [$coverBaru, $errUpload] = upload_gambar($_FILES['cover'] ?? null);
        if ($errUpload) {
            $errors[] = $errUpload;
        }
    }

    if (!$errors) {
        $tahun    = $data['tahun_terbit'] !== '' ? (int) $data['tahun_terbit'] : null;
        $penerbit = $data['penerbit'] !== '' ? $data['penerbit'] : null;
        $isbn     = $data['isbn'] !== '' ? $data['isbn'] : null;
        $stok     = (int) $stokInput;

        if ($id > 0) {
            $cover = $coverBaru ?? $data['cover'];
            query($db, 'UPDATE buku SET kategori_id=?, judul=?, penulis=?, penerbit=?, tahun_terbit=?, isbn=?, stok=?, cover=? WHERE id=?',
                  'isssisisi', [$data['kategori_id'], $data['judul'], $data['penulis'], $penerbit, $tahun, $isbn, $stok, $cover, $id]);
            if ($coverBaru !== null && $ada['cover']) {
                hapus_gambar($ada['cover']);          // buang sampul lama
            }
            flash('sukses', 'Data buku berhasil diperbarui.');
        } else {
            query($db, 'INSERT INTO buku (kategori_id, judul, penulis, penerbit, tahun_terbit, isbn, stok, cover) VALUES (?,?,?,?,?,?,?,?)',
                  'isssisis', [$data['kategori_id'], $data['judul'], $data['penulis'], $penerbit, $tahun, $isbn, $stok, $coverBaru]);
            flash('sukses', 'Buku berhasil ditambahkan.');
        }
        redirect('pages/buku.php');
    }
}

$judul = $id > 0 ? 'Edit buku' : 'Tambah buku';
$halaman = 'buku';
require __DIR__ . '/../includes/header.php';
?>
<section class="kartu form-lebar">
    <h1><?= e($judul) ?></h1>
    <?php if ($errors): ?>
        <div class="notifikasi notifikasi-error"><ul><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>
    <?php if (!$daftarKategori): ?>
        <div class="notifikasi notifikasi-info">Belum ada kategori. <a href="<?= e(url('pages/kategori_form.php')) ?>">Tambahkan kategori</a> terlebih dahulu.</div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int) $id ?>">
        <input type="hidden" name="MAX_FILE_SIZE" value="<?= UPLOAD_MAX_BYTE ?>">

        <div class="grid-form">
            <div class="bidang bidang-penuh">
                <label for="judul">Judul buku</label>
                <input type="text" id="judul" name="judul" value="<?= e($data['judul']) ?>" maxlength="150" required autofocus>
            </div>
            <div class="bidang">
                <label for="penulis">Penulis</label>
                <input type="text" id="penulis" name="penulis" value="<?= e($data['penulis']) ?>" maxlength="100" required>
            </div>
            <div class="bidang">
                <label for="penerbit">Penerbit</label>
                <input type="text" id="penerbit" name="penerbit" value="<?= e($data['penerbit']) ?>" maxlength="100">
            </div>
            <div class="bidang">
                <label for="kategori_id">Kategori</label>
                <select id="kategori_id" name="kategori_id" required>
                    <option value="0">Pilih kategori</option>
                    <?php foreach ($daftarKategori as $k): ?>
                        <option value="<?= (int) $k['id'] ?>" <?= (int) $data['kategori_id'] === (int) $k['id'] ? 'selected' : '' ?>><?= e($k['nama_kategori']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="bidang">
                <label for="tahun_terbit">Tahun terbit</label>
                <input type="number" id="tahun_terbit" name="tahun_terbit" value="<?= e($data['tahun_terbit']) ?>" min="1000" max="<?= (int) date('Y') + 1 ?>">
            </div>
            <div class="bidang">
                <label for="isbn">ISBN</label>
                <input type="text" id="isbn" name="isbn" value="<?= e($data['isbn']) ?>" maxlength="20">
            </div>
            <div class="bidang">
                <label for="stok">Stok tersedia</label>
                <input type="number" id="stok" name="stok" value="<?= e($data['stok']) ?>" min="0" max="9999" required>
            </div>
            <div class="bidang bidang-penuh">
                <label for="cover">Sampul buku</label>
                <?php if ($data['cover']): ?>
                    <img class="pratinjau" src="<?= e(url('assets/uploads/' . $data['cover'])) ?>" alt="Sampul saat ini">
                    <small>Pilih file baru hanya jika ingin mengganti sampul.</small>
                <?php endif; ?>
                <input type="file" id="cover" name="cover" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                <small>Format JPG, PNG, atau WEBP. Maksimal 2 MB.</small>
            </div>
        </div>

        <div class="aksi-form">
            <button type="submit" class="tombol">Simpan</button>
            <a class="tombol tombol-garis" href="<?= e(url('pages/buku.php')) ?>">Batal</a>
        </div>
    </form>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
