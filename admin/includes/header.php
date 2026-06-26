<?php
// Di setiap halaman admin (kecuali login), 
// kita akan memanggil session_start() dan auth_check.php
// session_start();
// include_once('auth_check.php'); 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Cleanify</title>
    <link rel="stylesheet" href="assets/css/style.css">
    </head>
<body>
    <div class="admin-wrapper">
        <header class="admin-header">
            <div class="admin-logo">
                <img src="assets/images/logo.png" alt="Cleanify Logo">
            </div>
            <div class="admin-header-nav">
                <a href="#" class="notification-icon">
                    🔔 </a>
            </div>
        </header>