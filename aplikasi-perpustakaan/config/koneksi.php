<?php
/**
 * Konfigurasi koneksi database (mysqli).
 * Sesuaikan nilai di bawah dengan pengaturan XAMPP/Laragon Anda.
 */
const DB_HOST = 'localhost';
const DB_USER = 'root';
const DB_PASS = '';            // default XAMPP/Laragon: kosong
const DB_NAME = 'perpustakaan';

// Jika aplikasi dibuka dari subfolder dan link tidak sesuai, isi manual.
// Contoh: '/project-web'. Biarkan null agar terdeteksi otomatis.
const BASE_URL_MANUAL = null;

// Laporkan error mysqli sebagai exception agar mudah ditangani (try/catch)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $db->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    exit('Koneksi database gagal. Pastikan MySQL aktif dan database "'
        . DB_NAME . '" sudah diimpor dari database.sql.');
}
