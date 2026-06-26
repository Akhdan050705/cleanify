<?php
session_start();
include_once('config/database.php');

// ERROR REPORTING (Opsional, untuk cek error)
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // PERBAIKAN UTAMA: Gunakan 'user_id' (bukan id_user) sesuai tracking.php
    if (!isset($_SESSION['user_id'])) {
        echo "<script>alert('Sesi habis. Silakan login ulang.'); window.location='login.php';</script>";
        exit();
    }

    $id_user = $_SESSION['user_id']; // Ambil ID dari session yang BENAR
    $nomor_order = $_POST['nomor_order'];
    $rating = $_POST['rating'];
    $komentar = $_POST['komentar'];

    // Validasi: Cek order dan status
    // Pastikan di database kolomnya 'id_user' (sesuaikan jika beda)
    $cek = $conn->prepare("SELECT status FROM pesanan WHERE nomor_order = ? AND id_user = ?");
    $cek->bind_param("si", $nomor_order, $id_user);
    $cek->execute();
    $result_cek = $cek->get_result();
    $data_pesanan = $result_cek->fetch_assoc();

    // Terima status 'Selesai' (Huruf besar atau kecil tidak masalah)
    if ($result_cek->num_rows > 0 && strtolower($data_pesanan['status']) == 'selesai') {
        
        // Simpan ke Tabel Ulasan
        $stmt = $conn->prepare("INSERT INTO ulasan (nomor_order, id_user, rating, komentar) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("siis", $nomor_order, $id_user, $rating, $komentar);
        
        if ($stmt->execute()) {
            // Sukses! Balik ke tracking.php
            header("Location: tracking.php?msg=review_success");
            exit();
        } else {
            echo "Gagal database: " . $conn->error;
        }
    } else {
        echo "<h1>Gagal!</h1>";
        echo "<p>Pesanan tidak ditemukan atau status belum Selesai.</p>";
        echo "<a href='tracking.php'>Kembali</a>";
    }
} else {
    header("Location: tracking.php");
}
?>