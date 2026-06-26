<?php
// Mulai session
session_start();

// Sertakan file koneksi database
include_once('../config/database.php');

// Cek apakah data dikirim dari form (method POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Ambil data dari form
    $username = $_POST['username'];
    $password = $_POST['password'];

    // 1. Ambil data admin dari database berdasarkan username
    // Gunakan prepared statements untuk keamanan!
    $stmt = $conn->prepare("SELECT id_admin, username, password FROM admin WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        // Username ditemukan, ambil datanya
        $admin = $result->fetch_assoc();

        // 2. Verifikasi password
        // CATATAN PENTING:
        // Gunakan password_verify() jika password di database Anda di-hash.
        // Jika Anda belum hash, GANTI bagian ini.
        // Untuk sekarang, kita asumsikan perbandingan teks biasa (TIDAK AMAN untuk produksi)
        
        // --- CONTOH AMAN (Gunakan ini nanti) ---
        // if (password_verify($password, $admin['password'])) {
        
        // --- CONTOH TIDAK AMAN (Hanya untuk tes awal) ---
        if ($password === $admin['password']) {
            
            // Password benar! Buat session untuk admin
            $_SESSION["admin_logged_in"] = true;
            $_SESSION["id_admin"] = $admin['id_admin'];
            $_SESSION["username"] = $admin['username'];

            // Arahkan ke dashboard
            header("location: dashboard.php");
            exit;

        } else {
            // Password salah
            $_SESSION["login_error"] = "Password yang Anda masukkan salah.";
            header("location: login.php");
            exit;
        }
    } else {
        // Username tidak ditemukan
        $_SESSION["login_error"] = "Username tidak ditemukan.";
        header("location: login.php");
        exit;
    }

    $stmt->close();
    $conn->close();

} else {
    // Jika ada yang mencoba mengakses file ini secara langsung
    header("location: login.php");
    exit;
}
?>