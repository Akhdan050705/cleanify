<?php
session_start();
include_once('../config/database.php');

// Cek Login
if (!isset($_SESSION['pegawai_logged_in'])) {
    header("Location: login.php");
    exit;
}

$id_pegawai = $_SESSION['pegawai_id'];
$nama_pegawai = $_SESSION['pegawai_nama'];

// LOGIKA SELESAIKAN TUGAS
if (isset($_GET['selesai'])) {
    $id_order = $_GET['selesai'];
    
    // 1. Ubah status pesanan jadi 'Selesai'
    $conn->query("UPDATE pesanan SET status = 'Selesai' WHERE nomor_order = '$id_order'");
    
    // 2. Ubah status pegawai jadi 'Tersedia' lagi (Biar bisa terima order baru)
    $conn->query("UPDATE pegawai SET status = 'Tersedia' WHERE id_pegawai = '$id_pegawai'");
    
    echo "<script>alert('Tugas selesai! Terima kasih.'); window.location='index.php';</script>";
}

// AMBIL TUGAS SAYA (Status selain Selesai/Batal)
$query = "SELECT p.*, l.nama_layanan, u.nama_lengkap, u.nomor_hp 
          FROM pesanan p 
          JOIN layanan l ON p.id_layanan = l.id_layanan 
          JOIN users u ON p.id_user = u.id_user
          WHERE p.id_pegawai = '$id_pegawai' AND p.status != 'Selesai' AND p.status != 'Batal'
          ORDER BY p.tanggal_layanan ASC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; margin: 0; padding: 0; }
        .header { background: #007BFF; color: white; padding: 20px; display: flex; justify-content: space-between; align-items: center; }
        .header h2 { margin: 0; }
        .btn-logout { background: white; color: #007BFF; text-decoration: none; padding: 8px 15px; border-radius: 5px; font-weight: bold; }
        .container { max-width: 800px; margin: 30px auto; padding: 0 20px; }
        
        /* Card Tugas */
        .task-card { background: white; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 20px; overflow: hidden; border-left: 5px solid #ffc107; }
        .task-card.active { border-left-color: #28a745; }
        
        .task-header { padding: 15px 20px; background: #f9f9f9; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; }
        .task-body { padding: 20px; }
        .task-row { display: flex; margin-bottom: 10px; }
        .task-label { width: 120px; color: #666; font-size: 14px; }
        .task-val { flex: 1; font-weight: 600; color: #333; }
        
        .btn-action { display: block; width: 100%; text-align: center; background: #28a745; color: white; padding: 15px; text-decoration: none; font-weight: bold; font-size: 16px; transition: 0.3s; }
        .btn-action:hover { background: #218838; }
        .badge { padding: 5px 10px; border-radius: 20px; font-size: 12px; color: white; font-weight: bold; }
    </style>
</head>
<body>

    <div class="header">
        <div>
            <div style="font-size:12px; opacity:0.8;">Halo Petugas,</div>
            <h2><?php echo htmlspecialchars($nama_pegawai); ?></h2>
        </div>
        <a href="../admin/logout.php" class="btn-logout">Logout</a>
    </div>

    <div class="container">
        <h3 style="color:#444; border-bottom:2px solid #ddd; padding-bottom:10px;">Daftar Tugas Aktif</h3>

        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="task-card active">
                    <div class="task-header">
                        <strong><?php echo $row['nomor_order']; ?></strong>
                        <span class="badge" style="background: #17a2b8;"><?php echo $row['status']; ?></span>
                    </div>
                    <div class="task-body">
                        <div class="task-row"><div class="task-label">Layanan</div><div class="task-val"><?php echo $row['nama_layanan']; ?></div></div>
                        <div class="task-row"><div class="task-label">Jadwal</div><div class="task-val"><?php echo date('d M Y, H:i', strtotime($row['tanggal_layanan'])); ?></div></div>
                        <div class="task-row"><div class="task-label">Pelanggan</div><div class="task-val"><?php echo $row['nama_lengkap']; ?></div></div>
                        <div class="task-row"><div class="task-label">No. HP</div><div class="task-val"><a href="https://wa.me/<?php echo $row['nomor_hp']; ?>" target="_blank" style="color:#007BFF; text-decoration:none;"><i class="fab fa-whatsapp"></i> <?php echo $row['nomor_hp']; ?></a></div></div>
                        <div class="task-row"><div class="task-label">Alamat</div><div class="task-val"><?php echo $row['alamat_layanan']; ?></div></div>
                    </div>
                    
                    <a href="index.php?selesai=<?php echo $row['nomor_order']; ?>" class="btn-action" onclick="return confirm('Apakah tugas ini sudah selesai dikerjakan?');">
                        <i class="fas fa-check-circle"></i> Tandai Selesai
                    </a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div style="text-align:center; padding:50px; color:#999;">
                <i class="fas fa-mug-hot" style="font-size:50px; margin-bottom:10px;"></i>
                <p>Tidak ada tugas aktif saat ini.<br>Selamat beristirahat!</p>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>