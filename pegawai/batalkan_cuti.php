<?php
// FILE: batalkan_cuti.php
session_start();
include_once('../config/database.php');

// 1. CEK LOGIN (Sesuai logic dashboard)
// Kita cek kedua kemungkinan variabel session agar aman
if (!isset($_SESSION['id_pegawai']) && !isset($_SESSION['pegawai_logged_in'])) {
    // Jika tidak ada session sama sekali, tendang ke login
    header("Location: login.php");
    exit();
}

// 2. PROSES PEMBATALAN
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_libur'])) {
    $id_libur = $_POST['id_libur'];
    
    // Validasi: Pastikan id_libur tidak kosong
    if(!empty($id_libur)){
        // Hapus data cuti berdasarkan ID
        $stmt = $conn->prepare("DELETE FROM pegawai_libur WHERE id_libur = ?");
        $stmt->bind_param("i", $id_libur);
        
        if ($stmt->execute()) {
            // Berhasil
            header("Location: dashboard.php?msg=cuti_batal");
            exit();
        } else {
            // Gagal Query
            echo "<script>alert('Gagal menghapus data dari database.'); window.location='dashboard.php';</script>";
        }
    } else {
        echo "<script>alert('ID Cuti tidak ditemukan.'); window.location='dashboard.php';</script>";
    }
} else {
    // Jika ditembak langsung lewat URL (bukan dari tombol)
    header("Location: dashboard.php");
    exit();
}
?>