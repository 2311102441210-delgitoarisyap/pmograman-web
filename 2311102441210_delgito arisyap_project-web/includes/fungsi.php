<?php
/**
 * Fungsi bantu yang dipakai di seluruh halaman:
 * session, URL, escape XSS, flash message, CSRF, dan upload gambar.
 */
require_once __DIR__ . '/../config/koneksi.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* ---------- URL dasar (agar link benar dari folder mana pun) ---------- */
if (BASE_URL_MANUAL !== null) {
    define('BASE_URL', rtrim(BASE_URL_MANUAL, '/'));
} else {
    $root = str_replace('\\', '/', (string) realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
    $proj = str_replace('\\', '/', (string) realpath(__DIR__ . '/..'));
    define('BASE_URL', rtrim((string) substr($proj, strlen($root)), '/'));
}

function url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

/* ---------- Pencegahan XSS ---------- */
function e($teks): string
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

/** Panjang teks dalam karakter (tidak bergantung pada ekstensi mbstring). */
function panjang(string $teks): int
{
    return function_exists('mb_strlen') ? mb_strlen($teks, 'UTF-8') : (int) preg_match_all('/./us', $teks);
}

/* ---------- Autentikasi berbasis session ---------- */
function sudah_login(): bool
{
    return isset($_SESSION['user_id']);
}

function wajib_login(): void
{
    if (!sudah_login()) {
        flash('error', 'Silakan login terlebih dahulu.');
        redirect('auth/login.php');
    }
}

function wajib_tamu(): void
{
    if (sudah_login()) {
        redirect('pages/dashboard.php');
    }
}

/* ---------- Flash message (pesan satu kali tampil) ---------- */
function flash(string $tipe, string $pesan): void
{
    $_SESSION['flash'][] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function ambil_flash(): array
{
    $pesan = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $pesan;
}

/* ---------- Token CSRF untuk semua form POST ---------- */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function cek_csrf(): void
{
    $kirim = $_POST['csrf'] ?? '';
    if (!is_string($kirim) || !hash_equals($_SESSION['csrf'] ?? '', $kirim)) {
        http_response_code(419);
        exit('Permintaan tidak valid (token CSRF salah). Muat ulang halaman lalu coba lagi.');
    }
}

function wajib_post(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Metode tidak diizinkan.');
    }
    cek_csrf();
}

/* ---------- Query dengan Prepared Statement ---------- */
/**
 * Menjalankan query ber-parameter dan mengembalikan mysqli_stmt.
 * Contoh: $stmt = query($db, "SELECT * FROM buku WHERE id = ?", 'i', [$id]);
 */
function query(mysqli $db, string $sql, string $tipe = '', array $param = []): mysqli_stmt
{
    $stmt = $db->prepare($sql);
    if ($tipe !== '') {
        $stmt->bind_param($tipe, ...$param);
    }
    $stmt->execute();
    return $stmt;
}

function ambil_semua(mysqli $db, string $sql, string $tipe = '', array $param = []): array
{
    return query($db, $sql, $tipe, $param)->get_result()->fetch_all(MYSQLI_ASSOC);
}

function ambil_satu(mysqli $db, string $sql, string $tipe = '', array $param = []): ?array
{
    $baris = query($db, $sql, $tipe, $param)->get_result()->fetch_assoc();
    return $baris ?: null;
}

/* ---------- Upload gambar dengan validasi ---------- */
const UPLOAD_DIR      = __DIR__ . '/../assets/uploads/';
const UPLOAD_MAX_BYTE = 2 * 1024 * 1024;           // 2 MB
const UPLOAD_EKSTENSI = ['jpg', 'jpeg', 'png', 'webp'];
const UPLOAD_MIME     = ['image/jpeg', 'image/png', 'image/webp'];

/**
 * Validasi + simpan gambar.
 * @return array [nama_file|null, pesan_error|null]
 *         nama_file null & error null => tidak ada file yang diunggah.
 */
function upload_gambar(?array $file): array
{
    if ($file === null || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return [null, null];
    }
    if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
        return [null, 'Ukuran file melebihi batas server. Maksimal 2 MB.'];
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return [null, 'Upload gagal (kode ' . (int) $file['error'] . '). Silakan coba lagi.'];
    }
    if ($file['size'] > UPLOAD_MAX_BYTE) {
        return [null, 'Ukuran gambar maksimal 2 MB.'];
    }

    $ekstensi = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ekstensi, UPLOAD_EKSTENSI, true)) {
        return [null, 'Format gambar harus JPG, JPEG, PNG, atau WEBP.'];
    }

    // Cek isi file sebenarnya (bukan hanya ekstensi)
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!in_array($mime, UPLOAD_MIME, true) || @getimagesize($file['tmp_name']) === false) {
        return [null, 'File yang diunggah bukan gambar yang valid.'];
    }

    // Nama acak mencegah tabrakan nama & eksekusi file berbahaya
    $namaBaru = bin2hex(random_bytes(10)) . '.' . $ekstensi;
    if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $namaBaru)) {
        return [null, 'Gagal menyimpan file. Periksa izin folder assets/uploads.'];
    }
    return [$namaBaru, null];
}

function hapus_gambar(?string $nama): void
{
    if ($nama && preg_match('/^[a-f0-9]{20}\.(jpg|jpeg|png|webp)$/', $nama)) {
        $path = UPLOAD_DIR . $nama;
        if (is_file($path)) {
            unlink($path);
        }
    }
}

/* ---------- Format tampilan ---------- */
const BULAN = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

function tgl(?string $tanggal): string
{
    if (!$tanggal) {
        return '-';
    }
    [$y, $m, $d] = explode('-', $tanggal);
    return (int) $d . ' ' . BULAN[(int) $m] . ' ' . $y;
}

function rupiah(int $angka): string
{
    return 'Rp' . number_format($angka, 0, ',', '.');
}

const DENDA_PER_HARI = 1000;

/** Hitung hari keterlambatan antara jatuh tempo dan tanggal acuan. */
function hari_terlambat(string $jatuhTempo, ?string $acuan = null): int
{
    $acuan = $acuan ?: date('Y-m-d');
    $selisih = (strtotime($acuan) - strtotime($jatuhTempo)) / 86400;
    return max(0, (int) floor($selisih));
}
