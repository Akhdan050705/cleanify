<?php
// --- KONFIGURASI DURASI SESI (AUTO LOGOUT) ---
// 10800 detik = 3 Jam. Silakan ganti angkanya sesuai kebutuhan.
// (Contoh: 86400 = 24 Jam)
$timeout_duration = 10800; 

ini_set('session.gc_maxlifetime', $timeout_duration);
session_set_cookie_params($timeout_duration);

session_start();
include_once('../config/database.php');

// Variabel untuk status login
$error = "";
$login_success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Cek User Admin
    $cek = $conn->query("SELECT * FROM admin WHERE username = '$username'");
    
    if ($cek->num_rows > 0) {
        $data = $cek->fetch_assoc();
        
        // Cek Password
        if ($password == $data['password'] || password_verify($password, $data['password'])) {
            
            // BUAT SESSION
            $_SESSION['username'] = $username;
            $_SESSION['status'] = "login"; 
            $_SESSION['admin_id'] = $data['id_admin'];
            
            // SET WAKTU LOGIN TERAKHIR (Penting untuk auth_check.php)
            $_SESSION['last_activity'] = time(); 
            
            $login_success = true;
            
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Cleanify</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body {
            background-color: #007bff; 
            font-family: 'Poppins', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }
        .login-card {
            background-color: white;
            padding: 40px 30px;
            border-radius: 10px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        .logo-box img { height: 50px; object-fit: contain; margin-bottom: 10px; }
        h2 { margin: 10px 0 20px; color: #333; font-size: 22px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; }
        .form-group { margin-bottom: 20px; text-align: left; }
        .form-group label { display: block; margin-bottom: 8px; color: #555; font-size: 14px; font-weight: 600; }
        .form-control { width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; font-size: 14px; font-family: 'Poppins', sans-serif; }
        .form-control:focus { outline: none; border-color: #007bff; }
        .btn-login { width: 100%; padding: 12px; background-color: #007bff; color: white; border: none; border-radius: 5px; font-size: 16px; font-weight: 600; cursor: pointer; transition: background 0.3s; }
        .btn-login:hover { background-color: #0056b3; }
        .alert-error { background: #ffebee; color: #d32f2f; border: 1px solid #ffcdd2; padding: 12px; border-radius: 5px; font-size: 13px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="logo-box">
            <img src="../assets/images/logo.png" alt="Cleanify Logo">
        </div>
        <h2>ADMIN LOGIN</h2>
        
        <?php if($error): ?>
            <div class="alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form action="" method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="form-control" placeholder="Username" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <button type="submit" class="btn-login">Masuk</button>
        </form>
    </div>

    <?php if ($login_success): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Login Berhasil!',
            text: 'Selamat datang kembali, Admin.',
            showConfirmButton: false,
            timer: 1500
        }).then(() => {
            window.location.href = 'dashboard.php';
        });
    </script>
    <?php endif; ?>

</body>
</html>