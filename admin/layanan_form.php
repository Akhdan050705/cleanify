<?php
// 1. AKTIFKAN DEBUGGING AGAR ERROR MUNCUL (Bukan Layar Putih)
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once('includes/auth_check.php');
include_once('../config/database.php');

// Inisialisasi Variabel Kosong
$id_layanan = "";
$nama_layanan = "";
$deskripsi = "";
$harga = "";
$satuan = "jam"; // Default
$cakupan = "";
$peralatan = "";
$gambar_lama = "";

// Cek apakah mode EDIT (ada ID di URL)
if (isset($_GET['id'])) {
    $id_layanan = $_GET['id'];
    
    // Amankan ID dari SQL Injection
    $id_safe = mysqli_real_escape_string($conn, $id_layanan);
    $query = "SELECT * FROM layanan WHERE id_layanan = '$id_safe'";
    $result = $conn->query($query);
    
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $nama_layanan = $row['nama_layanan'];
        $deskripsi = $row['deskripsi'];
        $harga = $row['harga'];
        // Gunakan operator ?? '' untuk mencegah error jika kolom baru belum terisi/NULL
        $satuan = $row['satuan'] ?? 'jam';
        $cakupan = $row['cakupan'] ?? '';
        $peralatan = $row['peralatan'] ?? '';
        $gambar_lama = $row['gambar'];
    }
}

// PROSES PENYIMPANAN DATA (Saat tombol Simpan ditekan)
if (isset($_POST['simpan'])) {
    // 2. AMANKAN INPUT (Mencegah error jika ada tanda kutip)
    $nama = mysqli_real_escape_string($conn, $_POST['nama_layanan']);
    $desc = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $hrg  = $_POST['harga'];
    $stn  = $_POST['satuan'];
    $cak  = mysqli_real_escape_string($conn, $_POST['cakupan']);
    $per  = mysqli_real_escape_string($conn, $_POST['peralatan']);
    
    // Logika Upload Gambar
    $gambar = $gambar_lama; // Default gunakan gambar lama

    // Cek apakah user memilih file baru
    if (isset($_FILES['gambar']) && $_FILES['gambar']['name'] != "") {
        $target_dir = "../assets/images/services/";
        
        // Cek Error Upload Bawaan PHP
        if ($_FILES['gambar']['error'] !== UPLOAD_ERR_OK) {
            echo "<script>alert('Upload Gagal! Kode Error: " . $_FILES['gambar']['error'] . "');</script>";
            exit;
        }

        // Pastikan Folder Ada
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_extension = strtolower(pathinfo($_FILES["gambar"]["name"], PATHINFO_EXTENSION));
        $file_name = time() . "_" . uniqid() . "." . $file_extension; // Nama file unik
        $target_file = $target_dir . $file_name;
        
        // Coba Pindahkan File
        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target_file)) {
            $gambar = $file_name; // Sukses, update nama variabel gambar
        } else {
            echo "<script>alert('Gagal memindahkan file ke folder assets! Cek permission folder.');</script>";
            exit;
        }
    }

    // 3. EKSEKUSI QUERY DATABASE
    if ($id_layanan != "") {
        // UPDATE DATA LAMA
        $sql = "UPDATE layanan SET 
                nama_layanan='$nama', deskripsi='$desc', harga='$hrg', satuan='$stn', 
                cakupan='$cak', peralatan='$per', gambar='$gambar' 
                WHERE id_layanan='$id_layanan'";
    } else {
        // INSERT DATA BARU
        $sql = "INSERT INTO layanan (nama_layanan, deskripsi, harga, satuan, cakupan, peralatan, gambar) 
                VALUES ('$nama', '$desc', '$hrg', '$stn', '$cak', '$per', '$gambar')";
    }

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Data berhasil disimpan!'); window.location.href='layanan.php';</script>";
    } else {
        echo "Error Query: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Layanan - Admin Cleanify</title>
    <link rel="stylesheet" href="assets/css/admin.css"> 
    <style>
        .form-container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); max-width: 800px; margin: 20px auto; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 8px; color: #333; }
        .form-control { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 6px; font-size: 14px; box-sizing: border-box;}
        .btn-save { background: #007bff; color: white; border: none; padding: 12px 30px; border-radius: 6px; cursor: pointer; font-size: 16px; font-weight: bold; }
        .btn-save:hover { background: #0056b3; }
        .btn-back { text-decoration: none; color: #666; margin-right: 15px; }
        small { color: #888; font-style: italic; }
        .row { display: flex; gap: 20px; }
        .col { flex: 1; }
        /* Responsif untuk HP */
        @media (max-width: 600px) {
            .row { flex-direction: column; gap: 0; }
        }
    </style>
</head>
<body style="background-color: #f4f6f9; font-family: sans-serif;">

<div class="form-container">
    <h2 style="margin-bottom: 25px; border-bottom: 2px solid #eee; padding-bottom: 15px;">
        <?php echo ($id_layanan != "") ? "Edit Layanan" : "Tambah Layanan Baru"; ?>
    </h2>

    <form action="" method="POST" enctype="multipart/form-data">
        
        <div class="form-group">
            <label>Nama Layanan</label>
            <input type="text" name="nama_layanan" class="form-control" value="<?php echo htmlspecialchars($nama_layanan); ?>" required placeholder="Contoh: General Cleaning">
        </div>

        <div class="row">
            <div class="col form-group">
                <label>Harga (Rp)</label>
                <input type="number" name="harga" class="form-control" value="<?php echo htmlspecialchars($harga); ?>" required placeholder="50000">
            </div>
            <div class="col form-group">
                <label>Satuan</label>
                <select name="satuan" class="form-control">
                    <option value="jam" <?php if($satuan == 'jam') echo 'selected'; ?>>/ Jam</option>
                    <option value="m2" <?php if($satuan == 'm2') echo 'selected'; ?>>/ m2</option>
                    <option value="kg" <?php if($satuan == 'kg') echo 'selected'; ?>>/ Kg</option>
                    <option value="item" <?php if($satuan == 'item') echo 'selected'; ?>>/ Item</option>
                    <option value="paket" <?php if($satuan == 'paket') echo 'selected'; ?>>/ Paket</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label>Deskripsi Singkat</label>
            <textarea name="deskripsi" class="form-control" rows="3" required><?php echo htmlspecialchars($deskripsi); ?></textarea>
        </div>

        <div class="row">
            <div class="col form-group">
                <label>Cakupan Layanan (List Pekerjaan)</label>
                <textarea name="cakupan" class="form-control" rows="6" placeholder="Sapu Lantai&#10;Pel Lantai&#10;Lap Kaca (Gunakan Enter untuk baris baru)"><?php echo htmlspecialchars($cakupan); ?></textarea>
                <small>*Tekan ENTER untuk membuat poin baru.</small>
            </div>
            
            <div class="col form-group">
                <label>Peralatan (Tools)</label>
                <textarea name="peralatan" class="form-control" rows="6" placeholder="Sapu & Pengki&#10;Cairan Pembersih&#10;Vacuum Cleaner"><?php echo htmlspecialchars($peralatan); ?></textarea>
                <small>*Tekan ENTER untuk membuat poin baru.</small>
            </div>
        </div>

        <div class="form-group">
            <label>Gambar Layanan</label>
            <?php if ($gambar_lama != ""): ?>
                <div style="margin-bottom: 10px;">
                    <img src="../assets/images/services/<?php echo $gambar_lama; ?>" width="100" style="border-radius: 8px; border: 1px solid #ddd;">
                    <br><small>Gambar saat ini: <?php echo $gambar_lama; ?></small>
                </div>
            <?php endif; ?>
            <input type="file" name="gambar" class="form-control">
            <small>Kosongkan jika tidak ingin mengubah gambar.</small>
        </div>

        <div style="margin-top: 30px; text-align: right;">
            <a href="layanan.php" class="btn-back">Batal</a>
            <button type="submit" name="simpan" class="btn-save">Simpan Data</button>
        </div>

    </form>
</div>

</body>
</html>