<?php
session_start();
include_once('config/database.php');

// Cek Login
if (!isset($_SESSION['user_logged_in'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    $nomor_order = $_GET['id'];
    $id_user = $_SESSION['user_id'];

    // 1. AMBIL DATA PESANAN DULU (PENTING)
    // Kita perlu tahu siapa pegawainya agar statusnya bisa dibalikin jadi 'Tersedia'
    // Kita juga cek id_user agar user tidak bisa membatalkan pesanan orang lain (keamanan)
    $cek = $conn->query("SELECT id_pegawai, status FROM pesanan WHERE nomor_order = '$nomor_order' AND id_user = '$id_user'");

    if ($cek->num_rows > 0) {
        $data = $cek->fetch_assoc();
        $id_pegawai = $data['id_pegawai'];
        $status_sekarang = $data['status'];

        // Cek apakah pesanan masih bisa dibatalkan?
        // Misal: Kalau sudah 'Selesai', tidak boleh batal.
        if ($status_sekarang != 'Selesai' && $status_sekarang != 'Batal') {
            
            // 2. UPDATE STATUS PESANAN JADI 'BATAL'
            $update_order = $conn->query("UPDATE pesanan SET status = 'Batal' WHERE nomor_order = '$nomor_order'");

            // 3. KEMBALIKAN STATUS PEGAWAI JADI 'TERSEDIA'
            $update_pegawai = $conn->query("UPDATE pegawai SET status = 'Tersedia' WHERE id_pegawai = '$id_pegawai'");

            if ($update_order && $update_pegawai) {
                echo "<script>alert('Pesanan berhasil dibatalkan.'); window.location.href='tracking.php';</script>";
            } else {
                echo "<script>alert('Gagal membatalkan pesanan.'); window.location.href='tracking.php';</script>";
            }

        } else {
            echo "<script>alert('Pesanan yang sudah selesai atau dibatalkan tidak bisa diubah.'); window.location.href='tracking.php';</script>";
        }
    } else {
        echo "<script>alert('Data pesanan tidak ditemukan.'); window.location.href='tracking.php';</script>";
    }
} else {
    header("Location: tracking.php");
}
?>