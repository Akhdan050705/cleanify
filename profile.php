<?php
session_start();
include_once('config/database.php');

// Cek Login
if (!isset($_SESSION['user_logged_in'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['user_id'];
$msg = "";

// PROSES UPDATE PROFIL
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $hp = $_POST['hp'];

    // Update query
    $stmt = $conn->prepare("UPDATE users SET nama_lengkap=?, email=?, nomor_hp=? WHERE id_user=?");
    $stmt->bind_param("sssi", $nama, $email, $hp, $id_user);

    if ($stmt->execute()) {
        $msg = "<div style='color:green; margin-bottom:15px;'>Profil berhasil diperbarui!</div>";
        $_SESSION['user_nama'] = $nama; // Update session nama
    } else {
        $msg = "<div style='color:red; margin-bottom:15px;'>Gagal update profil.</div>";
    }
}

// AMBIL DATA USER TERBARU
$q = $conn->query("SELECT * FROM users WHERE id_user = '$id_user'");
$user = $q->fetch_assoc();

$halaman_aktif = 'profile';
include_once('includes/header.php');
?>

<main style="padding: 60px 0; background-color: #f9f9f9; min-height: 80vh;">
    <div class="container" style="max-width: 600px;">
        
        <div style="background: white; padding: 40px; border-radius: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.05);">
            <h2 style="margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 15px;">Profil Saya</h2>
            
            <?php echo $msg; ?>

            <form method="POST">
                
                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="font-weight:bold; font-size:12px; color:#888;">USER ID</label>
                    <input type="text" value="#USER-<?php echo str_pad($user['id_user'], 4, '0', STR_PAD_LEFT); ?>" disabled 
                           style="width: 100%; padding: 12px; background: #eee; border: 1px solid #ddd; border-radius: 8px; color:#555; font-weight:bold;">
                    <small style="color:#999; font-size:11px;">User ID tidak dapat diubah.</small>
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="font-weight:bold; font-size:12px; color:#555;">Nama Lengkap</label>
                    <input type="text" name="nama" value="<?php echo htmlspecialchars($user['nama_lengkap']); ?>" required 
                           class="form-control-line" style="border: 1px solid #ccc; padding: 12px; border-radius: 8px;">
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="font-weight:bold; font-size:12px; color:#555;">Email</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required 
                           class="form-control-line" style="border: 1px solid #ccc; padding: 12px; border-radius: 8px;">
                </div>

                <div class="form-group" style="margin-bottom: 30px;">
                    <label style="font-weight:bold; font-size:12px; color:#555;">Nomor HP</label>
                    <input type="text" name="hp" value="<?php echo htmlspecialchars($user['nomor_hp']); ?>" required 
                           class="form-control-line" style="border: 1px solid #ccc; padding: 12px; border-radius: 8px;">
                </div>

                <button type="submit" class="btn btn-black" style="width: 100%;">Simpan Perubahan</button>
            </form>

            <div style="margin-top: 30px; text-align: center; border-top: 1px solid #eee; padding-top: 20px;">
                <a href="logout.php" style="color: red; text-decoration: none; font-weight: bold;">Logout / Keluar Akun</a>
            </div>

        </div>
    </div>
</main>

<?php include_once('includes/footer.php'); ?>