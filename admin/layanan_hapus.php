<?php
include_once('includes/auth_check.php');
include_once('../config/database.php');

if (isset($_GET['id'])) {
    $id_layanan = mysqli_real_escape_string($conn, $_GET['id']);

    // 1. AMBIL DATA GAMBAR DULU (Supaya bisa dihapus filenya)
    $query_cek = "SELECT gambar FROM layanan WHERE id_layanan = '$id_layanan'";
    $result_cek = $conn->query($query_cek);
    
    if ($result_cek->num_rows > 0) {
        $row = $result_cek->fetch_assoc();
        $gambar_lama = $row['gambar'];
        
        // 2. HAPUS FILE GAMBAR DARI FOLDER (Jika ada)
        $path_gambar = "../assets/images/services/" . $gambar_lama;
        if (!empty($gambar_lama) && file_exists($path_gambar)) {
            unlink($path_gambar); // Fungsi PHP untuk menghapus file
        }
    }

    // 3. HAPUS DATA DARI DATABASE
    $query_delete = "DELETE FROM layanan WHERE id_layanan = '$id_layanan'";
    
    if ($conn->query($query_delete) === TRUE) {
        echo "<script>alert('Layanan berhasil dihapus!'); window.location.href='layanan.php';</script>";
    } else {
        echo "Error deleting record: " . $conn->error;
    }
} else {
    echo "<script>window.location.href='layanan.php';</script>";
}
?>