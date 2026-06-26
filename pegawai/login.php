<?php
session_start();
// Pastikan path database benar
include_once('../config/database.php');

// Jika sudah login, langsung masuk dashboard
if (isset($_SESSION['pegawai_logged_in'])) {
    header("Location: dashboard.php");
    exit;
}

// Proses Login
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // QUERY BARU: Menggunakan Prepared Statement (Lebih Aman)
    $stmt = $conn->prepare("SELECT * FROM pegawai WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // --- PERUBAHAN UTAMA DI SINI ---
        // Menggunakan password_verify untuk mencocokkan inputan dengan Hash di Database
        if (password_verify($password, $row['password'])) {
            
            // Set Session
            $_SESSION['pegawai_logged_in'] = true;
            $_SESSION['id_pegawai'] = $row['id_pegawai'];
            $_SESSION['nama_pegawai'] = $row['nama_pegawai'];
            $_SESSION['email_pegawai'] = $row['email'];
            
            // Redirect ke dashboard
            header("Location: dashboard.php"); 
            exit;
        } else {
            $error = "Kata sandi salah!";
        }
    } else {
        $error = "Email tidak terdaftar di sistem pegawai!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pegawai - Cleanify</title>
    <style>
        body {
            background-color: #f0f2f5; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }
        .login-card {
            background-color: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 360px;
            text-align: center;
        }
        .logo-box { margin-bottom: 25px; }
        .logo-box img { width: 140px; height: auto; object-fit: contain; }
        
        h2 { margin-bottom: 10px; color: #333; font-size: 24px; }
        p.subtitle { color: #888; margin-bottom: 30px; font-size: 14px; }
        
        .form-group { margin-bottom: 20px; text-align: left; }
        .form-group label { display: block; margin-bottom: 8px; color: #555; font-size: 14px; font-weight: 600; }
        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        .form-control:focus { outline: none; border-color: #007bff; }
        
        .btn-login {
            width: 100%;
            padding: 14px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }
        .btn-login:hover { background-color: #0056b3; }
        
        .error-msg {
            color: #d9534f;
            background: #fdf7f7;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 13px;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>

    <div class="login-card">
        
        <div class="logo-box">
            <img src="../assets/images/logo.png" 
                 alt="Cleanify Logo" 
                 onerror="this.style.display='none'; document.getElementById('alt-text').style.display='block';">
            <h2 id="alt-text" style="display:none; color:#007bff; margin:0;">CLEANIFY</h2>
        </div>

        <h2>Pegawai Login</h2>
        <p class="subtitle">Silakan masuk menggunakan Email</p>

        <?php if(isset($error)): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" placeholder="nama@email.com" required autocomplete="email">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Kata sandi" required>
            </div>
            <button type="submit" name="login" class="btn-login">Masuk Sistem</button>
        </form>
        
        <div style="margin-top: 25px; border-top: 1px solid #eee; padding-top: 15px;">
            <small style="color: #aaa;">&copy; 2025 Cleanify Employee System</small>
        </div>
    </div>

</body>
</html>