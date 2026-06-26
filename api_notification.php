<?php
session_start();
include_once('config/database.php');

// Hanya jalan jika user sudah login
if(isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true) {
    $id_user = $_SESSION['user_id'];
    
    // Hitung pesanan yang statusnya BUKAN 'Selesai' dan BUKAN 'Baru' (sedang diproses admin)
    // Atau sesuaikan logika: misal tampilkan notif jika status 'Diproses'
    $query = "SELECT COUNT(*) as total FROM pesanan WHERE id_user = '$id_user' AND status = 'Diproses'";
    $result = $conn->query($query);
    $row = $result->fetch_assoc();
    
    echo $row['total']; // Mengembalikan angka (misal: 1)
} else {
    echo 0;
}
?>