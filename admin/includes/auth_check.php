<?php
// Atur durasi sesi di sini juga agar konsisten (3 Jam = 10800 detik)
$timeout_duration = 10800; 

ini_set('session.gc_maxlifetime', $timeout_duration);
session_set_cookie_params($timeout_duration);

session_start();

// 1. Cek apakah sudah login
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: login.php?pesan=belum_login");
    exit;
}

// 2. Cek Timeout (Auto Logout jika tidak aktif > 3 jam)
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $timeout_duration) {
    // Sesi kadaluarsa
    session_unset();     
    session_destroy();   
    header("Location: login.php?pesan=session_expired");
    exit;
}

// 3. Update waktu aktivitas terakhir (agar sesi diperpanjang jika aktif klik menu)
$_SESSION['last_activity'] = time();
?>