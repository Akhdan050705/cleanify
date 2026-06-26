<?php
session_start();
include_once('config/database.php');
include_once('includes/header.php');

// Ambil data layanan dari URL
$service_id = $_GET['id'] ?? '';
$service_name = $_GET['nama'] ?? '';
$base_price = $_GET['harga'] ?? 0;

// Cek mode Edit (jika user klik tombol Edit di keranjang)
$edit_index = $_GET['edit'] ?? null;
$current_data = [];

if ($edit_index !== null && isset($_SESSION['cart'][$edit_index])) {
    $current_data = $_SESSION['cart'][$edit_index];
    // Override data URL dengan data yang mau diedit
    $service_id = $current_data['id'];
    $service_name = $current_data['nama'];
    $base_price = $current_data['base_price']; // Harga satuan
}

// Ambil Teknisi Tersedia
$query_pegawai = "SELECT * FROM pegawai WHERE status = 'Tersedia'";
$result_pegawai = $conn->query($query_pegawai);
?>

<main style="padding: 60px 0; background: #f9f9f9; min-height:80vh;">
    <div class="container" style="max-width: 600px; background: white; padding: 40px; border-radius: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
        
        <h2 style="margin-bottom: 10px;">Atur Pesanan</h2>
        <h4 style="color: #007BFF; margin-bottom: 30px;"><?php echo htmlspecialchars($service_name); ?></h4>

        <form action="cart_action.php" method="POST">
            
            <input type="hidden" name="action" value="<?php echo ($edit_index !== null) ? 'update' : 'add'; ?>">
            <input type="hidden" name="cart_index" value="<?php echo $edit_index; ?>">
            <input type="hidden" name="service_id" value="<?php echo $service_id; ?>">
            <input type="hidden" name="service_name" value="<?php echo $service_name; ?>">
            <input type="hidden" name="base_price" value="<?php echo $base_price; ?>">

            <div class="form-section">
                <label style="font-weight:bold; display:block; margin-bottom:10px;">Pilih Teknisi</label>
                <select name="id_pegawai" class="form-control-select" required style="width:100%; padding:12px; border:1px solid #ccc; border-radius:8px;">
                    <option value="">-- Pilih Teknisi Tersedia --</option>
                    <?php while($p = $result_pegawai->fetch_assoc()): ?>
                        <option value="<?php echo $p['id_pegawai']; ?>" 
                            <?php echo (isset($current_data['id_pegawai']) && $current_data['id_pegawai'] == $p['id_pegawai']) ? 'selected' : ''; ?>>
                            <?php echo $p['nama_pegawai']; ?> (Rating: <?php echo $p['rating']; ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-section" style="margin-top:20px;">
                <label style="font-weight:bold; display:block; margin-bottom:10px;">Durasi (Jam)</label>
                <div style="display:flex; gap:10px;">
                    <?php for($i=2; $i<=5; $i++): ?>
                    <label style="flex:1; text-align:center; padding:10px; border:1px solid #ccc; border-radius:10px; cursor:pointer;">
                        <input type="radio" name="durasi" value="<?php echo $i; ?>" required 
                            <?php echo (isset($current_data['durasi']) && $current_data['durasi'] == $i) ? 'checked' : ($i==2 ? 'checked' : ''); ?>> 
                        <?php echo $i; ?> Jam
                    </label>
                    <?php endfor; ?>
                </div>
            </div>

            <div class="form-section" style="margin-top:20px;">
                <label style="font-weight:bold; display:block; margin-bottom:10px;">Jadwal Pengerjaan</label>
                <div style="display:flex; gap:10px;">
                    <input type="date" name="tanggal" required style="flex:2; padding:10px; border:1px solid #ccc; border-radius:8px;"
                        value="<?php echo $current_data['tanggal'] ?? ''; ?>">
                    <input type="time" name="jam" required style="flex:1; padding:10px; border:1px solid #ccc; border-radius:8px;"
                        value="<?php echo $current_data['jam'] ?? ''; ?>">
                </div>
            </div>

            <div style="margin-top: 30px; display:flex; gap:10px;">
                <a href="services.php" class="btn" style="flex:1; text-align:center; border:1px solid #333; color:#333;">Batal</a>
                <button type="submit" class="btn btn-black" style="flex:2;">
                    <?php echo ($edit_index !== null) ? 'Simpan Perubahan' : 'Masukan Keranjang'; ?>
                </button>
            </div>

        </form>
    </div>
</main>

<?php include_once('includes/footer.php'); ?>