<?php
require_once __DIR__ . '/../includes/fungsi.php';

// Hapus seluruh data session lalu mulai session baru untuk pesan
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}
session_destroy();

session_start();
flash('sukses', 'Anda telah keluar.');
redirect('auth/login.php');
