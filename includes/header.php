<?php
// Mulai session jika belum dimulai (untuk cek login)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CLEANIFY - Jasa Kebersihan Online</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<header class="main-header">
    <div class="container">
        
        <a href="index.php" class="logo">
            <img src="assets/images/logo.png" alt="CLEANIFY">
        </a>

        <nav class="main-nav">
            <ul>
                <li class="<?php echo ($halaman_aktif == 'home') ? 'active' : ''; ?>"><a href="index.php">Home</a></li>
                <li class="<?php echo ($halaman_aktif == 'service') ? 'active' : ''; ?>"><a href="services.php">Service</a></li>
                <li class="<?php echo ($halaman_aktif == 'blog') ? 'active' : ''; ?>"><a href="blog.php">Blog</a></li>
                <li class="<?php echo ($halaman_aktif == 'contact') ? 'active' : ''; ?>"><a href="contact.php">Contact</a></li>
            </ul>
        </nav>

        <div class="header-actions">
            
            <?php 
            $count_cart = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
            ?>
            <a href="order.php" class="icon-link" title="Keranjang Belanja">
                <i class="fas fa-shopping-basket"></i>
                <?php if($count_cart > 0): ?>
                    <span class="badge red-badge"><?php echo $count_cart; ?></span>
                <?php endif; ?>
            </a>

            <a href="tracking.php" class="icon-link" title="Cek Status Pesanan">
                <i class="fas fa-clipboard-list"></i>
                <span id="notif-badge" class="badge green-badge" style="display:none;"></span>
            </a>

            <?php if(isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true): ?>
                <div class="user-dropdown">
                    <a href="#" class="icon-link user-icon">
                        <i class="fas fa-user-circle" style="font-size: 24px;"></i>
                    </a>
                    <div class="dropdown-content">
                        <span>Halo, <strong><?php echo htmlspecialchars($_SESSION['user_nama']); ?></strong></span>
                        
                        <a href="profile.php">Profil Saya</a>
                        
                        <a href="tracking.php">Riwayat Pesanan</a>
                        <a href="logout.php" style="color:red;">Logout</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="login.php" class="icon-link user-icon" title="Masuk / Daftar">
                    <i class="fas fa-user-circle" style="font-size: 24px;"></i>
                </a>
            <?php endif; ?>

        </div>

    </div>
</header>

<script>
$(document).ready(function(){
    function checkStatus() {
        $.ajax({
            url: 'api_notification.php',
            success: function(data) {
                if(data > 0) {
                    $('#notif-badge').text(data).show();
                } else {
                    $('#notif-badge').hide();
                }
            }
        });
    }
    // Cek setiap 3 detik
    setInterval(checkStatus, 3000);
    checkStatus();
});
</script>