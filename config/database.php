<?php
$servername = "localhost";
$username = "root"; // Username default XAMPP
$password = ""; // Password default XAMPP
$dbname = "db_cleanify"; // Nama database Anda

// Buat koneksi
$conn = new mysqli($servername, $username, $password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}
?>