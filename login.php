<?php
session_start();
include_once('config/database.php');

// Jika sudah login, lempar ke home
if(isset($_SESSION['user_logged_in'])) {
    header("Location: index.php");
    exit;
}

$error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Cek email
    $q = $conn->query("SELECT * FROM users WHERE email = '$email'");
    if($q->num_rows > 0) {
        $user = $q->fetch_assoc();
        // Verifikasi Password
        if(password_verify($password, $user['password'])) {
            // Login Sukses
            $_SESSION['user_logged_in'] = true;
            $_SESSION['user_id'] = $user['id_user'];
            $_SESSION['user_nama'] = $user['nama_lengkap'];
            
            // Redirect kembali ke halaman Order jika tadi mau belanja
            if(isset($_GET['redirect']) && $_GET['redirect'] == 'order') {
                header("Location: order.php");
            } else {
                header("Location: index.php");
            }
            exit;
        }
    }
    $error = "Email atau Password salah!";
}
?>

<?php $halaman_aktif = 'login'; include_once('includes/header.php'); ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pengguna - Cleanify</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Poppins', sans-serif;
        }

        .login-section {
            padding: 60px 20px;
            min-height: 85vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            background: white;
            width: 100%;
            max-width: 400px;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.08);
            transition: transform 0.3s ease;
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-header h2 {
            margin: 0;
            color: #333;
            font-weight: 700;
            font-size: 24px;
        }

        .login-header p {
            margin: 10px 0 0;
            color: #777;
            font-size: 14px;
        }

        /* Form Styling */
        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #444;
            font-size: 13px;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 14px;
            box-sizing: border-box;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
            background-color: #fcfcfc;
        }

        /* Efek Focus pada Input (Hover Effect) */
        .form-control:focus {
            border-color: #007BFF;
            background-color: #fff;
            box-shadow: 0 0 0 4px rgba(0, 123, 255, 0.1);
            outline: none;
        }

        /* Password Toggle Styling */
        .password-wrapper {
            position: relative;
        }
        
        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #aaa;
            font-size: 16px;
            transition: color 0.3s;
        }

        .toggle-password:hover {
            color: #007BFF;
        }

        /* Button Styling */
        .btn-submit {
            width: 100%;
            padding: 14px;
            background-color: #007BFF; /* Warna Biru Cleanify */
            color: white;
            border: none;
            border-radius: 50px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            box-shadow: 0 5px 15px rgba(0, 123, 255, 0.2);
        }

        /* Efek Hover Button */
        .btn-submit:hover {
            background-color: #0056b3;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 123, 255, 0.3);
        }

        /* Error Message Styling */
        .alert-error {
            background: #ffe6e6;
            color: #d63031;
            padding: 12px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 25px;
            border: 1px solid #fab1a0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Footer Link */
        .auth-footer {
            text-align: center;
            margin-top: 30px;
            font-size: 14px;
            color: #666;
        }

        .auth-footer a {
            color: #007BFF;
            font-weight: 700;
            text-decoration: none;
            transition: color 0.3s;
        }

        .auth-footer a:hover {
            color: #0056b3;
            text-decoration: underline;
        }
    </style>
</head>
<body>

<main class="login-section">
    <div class="login-card">
        
        <div class="login-header">
            <h2>Selamat Datang Kembali</h2>
            <p>Masuk untuk mengelola pesanan Anda</p>
        </div>
        
        <?php if($error): ?>
            <div class="alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <span><?php echo $error; ?></span>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" placeholder="contoh@email.com" required autocomplete="email">
            </div>

            <div class="form-group">
                <label>Password</label>
                <div class="password-wrapper">
                    <input type="password" name="password" id="passInput" class="form-control" placeholder="Masukan kata sandi" required autocomplete="current-password">
                    <i class="fas fa-eye toggle-password" id="toggleIcon" onclick="togglePassword()"></i>
                </div>
            </div>
            
            <button type="submit" class="btn-submit">
                <i class="fas fa-sign-in-alt" style="margin-right:5px;"></i> Masuk
            </button>
        </form>

        <div class="auth-footer">
            Belum punya akun? <a href="register.php">Daftar Sekarang</a>
        </div>
    </div>
</main>

<script>
    // Fitur Show/Hide Password
    function togglePassword() {
        const passwordInput = document.getElementById('passInput');
        const toggleIcon = document.getElementById('toggleIcon');

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye');
        }
    }
</script>

</body>
</html>