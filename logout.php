<?php
require_once __DIR__ . '/awal.php';

// 1. Kosongkan semua data session
$_SESSION = [];

// 2. Hapus cookie session (PHPSESSID) di browser
if (ini_get("session.use_cookies")) {
    $p = session_get_cookie_params();
    setcookie(session_name(), "", time() - 3600, $p["path"], $p["domain"], $p["secure"], $p["httponly"]);
}

// 3. Hancurkan session di server
session_destroy();

// 4. Mulai session baru hanya untuk menampilkan flash message
session_start();
aturFlash("Anda sudah logout.");

// Cookie "ingat_username" sengaja dibiarkan agar form login terisi otomatis
pindahKe("login.php");
