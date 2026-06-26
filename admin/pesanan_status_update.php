<?php
// FILE: admin/pesanan_status_update.php
session_start();
include_once('../config/database.php');
include_once('includes/auth_check.php'); // Opsional, untuk keamanan

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Ambil data dari form
    $id_pesanan = $_POST['id_pesanan'];
    $status_baru = $_POST['status'];

    // 2. Validasi sederhana
    if (!empty($id_pesanan) && !empty($status_baru)) {
        
        // 3. Query Update
        $stmt = $conn->prepare("UPDATE pesanan SET status = ? WHERE id_pesanan = ?");
        $stmt->bind_param("si", $status_baru, $id_pesanan);

        if ($stmt->execute()) {
            // Berhasil
            header("Location: pesanan.php?msg=updated");
        } else {
            // Gagal Query
            echo "Error updating record: " . $conn->error;
        }
        $stmt->close();
    } else {
        // Data kosong
        header("Location: pesanan.php?msg=error");
    }
} else {
    // Jika akses langsung tanpa POST
    header("Location: pesanan.php");
}
$conn->close();
?>