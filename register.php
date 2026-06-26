<?php
session_start();
include_once('config/database.php');

$error = ""; // Inisialisasi variabel error

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $hp = $_POST['hp'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Enkripsi password

    // Cek email kembar
    $cek = $conn->query("SELECT * FROM users WHERE email = '$email'");
    if($cek->num_rows > 0) {
        $error = "Email sudah terdaftar!";
    } else {
        $conn->query("INSERT INTO users (nama_lengkap, email, nomor_hp, password) VALUES ('$nama', '$email', '$hp', '$password')");
        
        // --- TAMPILAN SWEETALERT2 ---
        ?>
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Registrasi Berhasil</title>
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <style>body { font-family: 'Poppins', sans-serif; background: #f4f6f9; }</style>
        </head>
        <body>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Pendaftaran Berhasil!',
                    text: 'Akun Anda telah dibuat. Silakan login untuk melanjutkan.',
                    confirmButtonText: 'Login Sekarang',
                    confirmButtonColor: '#007BFF',
                    allowOutsideClick: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location = 'login.php';
                    }
                });
            </script>
        </body>
        </html>
        <?php
        exit(); 
    }
}
?>

<?php include_once('includes/header.php'); ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Cleanify</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Poppins', sans-serif;
        }

        .register-section {
            padding: 60px 20px;
            min-height: 85vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .register-card {
            background: white;
            width: 100%;
            max-width: 420px;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.08);
            transition: transform 0.3s ease;
        }

        .register-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .register-header h2 {
            margin: 0;
            color: #333;
            font-weight: 700;
            font-size: 24px;
        }

        .register-header p {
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

        /* Efek Focus pada Input */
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
            background-color: #007BFF;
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

        /* Error Message */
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

<main class="register-section">
    <div class="register-card">
        
        <div class="register-header">
            <h2>Buat Akun Baru</h2>
            <p>Daftar sekarang untuk menikmati layanan Cleanify</p>
        </div>
        
        <?php if($error): ?>
            <div class="alert-error">
                <i class="fas fa-exclamation-circle"></i> 
                <span><?php echo $error; ?></span>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap" required autocomplete="name">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" placeholder="nama@email.com" required autocomplete="email">
            </div>

            <div class="form-group">
                <label>Nomor HP</label>
                <input type="text" name="hp" class="form-control" placeholder="Contoh: 081234567890" required autocomplete="tel">
            </div>

            <div class="form-group">
                <label>Password</label>
                <div class="password-wrapper">
                    <input type="password" name="password" id="passInput" class="form-control" placeholder="Buat kata sandi aman" required autocomplete="new-password">
                    <i class="fas fa-eye toggle-password" id="toggleIcon" onclick="togglePassword()"></i>
                </div>
            </div>
            
            <button type="submit" class="btn-submit">
                <i class="fas fa-user-plus" style="margin-right:8px;"></i> Daftar Sekarang
            </button>
        </form>

        <div class="auth-footer">
            Sudah punya akun? <a href="login.php">Login disini</a>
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