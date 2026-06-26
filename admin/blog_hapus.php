<?php
// 1. Panggil penjaga halaman (cek login)
session_start();
include_once('../config/database.php');

// 2. Cek apakah admin sudah login
if (!isset($_SESSION["admin_logged_in"]) || $_SESSION["admin_logged_in"] !== true) {
    header("location: login.php");
    exit;
}

// 3. Cek apakah ID ada di URL (misal: blog_hapus.php?id=1)
if (isset($_GET['id']) && !empty($_GET['id'])) {
    
    $id_blog = $_GET['id'];

    // 4. Siapkan query SQL DELETE
    $stmt = $conn->prepare("DELETE FROM blog WHERE id_blog = ?");
    $stmt->bind_param("i", $id_blog);

    // 5. Eksekusi query
    if ($stmt->execute()) {
        // Jika berhasil, redirect kembali ke halaman kelola blog
        echo "Blog berhasil dihapus.";
        header("location: blog_kelola.php");
        exit;
    } else {
        // Jika gagal
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

} else {
    // Jika file diakses tanpa ID
    header("location: blog_kelola.php");
    exit;
}
?>