<?php
session_start();

$_SESSION = [];

// Hapus cookie session (PHPSESSID) di browser
// session_destroy() hanya menghapus data session di server, tidak di browser
// sedangkan cookie di browser harus dihapus sendiri
if (ini_get("session.use_cookies")) {                       // Cek apakah session menggunakan cookie
    $p = session_get_cookie_params();                       // Ambil parameter cookie session
    setcookie(
        session_name(),                                     // Nama cookie, biasanya PHPSESSID
        '',                                                 // isi cookie dikosongkan
        time() - 42000,                                     // waktu kadaluarsa di-set ke masa lalu
        $p["path"],                                         // path harus sama dengan cookie session sebelumnya
        $p["domain"],                                       // domain harus sama dengan cookie session sebelumnya
        $p["secure"],                                       // true jika cookie hanya dikirim via HTTPS
        $p["httponly"]                                      // true jika cookie tidak bisa diakses via JavaScript (hanya HTTP)
    );
}

session_destroy();
header("Location: login.php");
exit;
?>