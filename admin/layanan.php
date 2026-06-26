<?php 
include_once('includes/auth_check.php');
include_once('../config/database.php');
$halaman_aktif = 'layanan'; 

// Ambil data terbaru
$result = $conn->query("SELECT * FROM layanan ORDER BY id_layanan DESC");
?>

<?php include_once('includes/header.php'); include_once('includes/sidebar.php'); ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* --- CSS Modern Admin --- */
    .admin-content { background-color: #f4f6f9; min-height: 100vh; padding: 30px; font-family: 'Poppins', sans-serif; }
    
    .content-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
    .content-header h1 { font-size: 1.8rem; color: #333; margin: 0; font-weight: 700; border-left: 5px solid #007bff; padding-left: 15px; }

    /* Tombol Tambah Modern */
    .btn-tambah {
        background: linear-gradient(45deg, #28a745, #218838);
        color: white; padding: 10px 20px; border-radius: 50px;
        text-decoration: none; font-weight: 600; font-size: 0.9rem;
        box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3); transition: 0.3s;
        display: inline-flex; align-items: center; gap: 8px;
    }
    .btn-tambah:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4); }

    /* Card Container */
    .table-card {
        background: white; border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        overflow: hidden; border: 1px solid #eee;
    }

    /* Table Styling */
    .modern-table { width: 100%; border-collapse: collapse; }
    
    .modern-table thead { background-color: #007bff; color: white; }
    .modern-table th { padding: 18px 20px; text-align: left; font-size: 0.9rem; letter-spacing: 0.5px; font-weight: 600; text-transform: uppercase; border: none; }
    
    .modern-table td { padding: 15px 20px; border-bottom: 1px solid #f0f0f0; color: #555; vertical-align: middle; font-size: 0.95rem; transition: 0.2s; }
    
    /* Efek Hover pada Baris */
    .modern-table tbody tr:hover td { background-color: #f8fbff; color: #007bff; }

    /* Thumbnail Image */
    .thumb-img {
        width: 60px; height: 60px; object-fit: cover;
        border-radius: 8px; border: 1px solid #ddd;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        background-color: #f9f9f9;
    }
    .no-thumb {
        width: 60px; height: 60px; background: #eee;
        border-radius: 8px; display: flex; align-items: center;
        justify-content: center; color: #999; font-size: 0.7rem; text-align: center;
    }

    /* Tombol Aksi */
    .action-flex { display: flex; gap: 8px; justify-content: center; }
    .btn-action {
        width: 35px; height: 35px; border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        text-decoration: none; transition: 0.2s; border: none; cursor: pointer;
    }
    .btn-edit { background: #fff3cd; color: #856404; }
    .btn-edit:hover { background: #ffeeba; transform: scale(1.1); }
    
    .btn-hapus { background: #f8d7da; color: #721c24; }
    .btn-hapus:hover { background: #f5c6cb; transform: scale(1.1); }

    /* Responsive */
    @media (max-width: 768px) {
        .admin-content { padding: 15px; }
        .modern-table th, .modern-table td { padding: 10px; font-size: 0.85rem; }
        .thumb-img, .no-thumb { width: 40px; height: 40px; }
    }
</style>

<main class="admin-content">
    <div class="content-header">
        <h1>Kelola Layanan</h1>
        <a href="layanan_form.php" class="btn-tambah">
            <i class="fas fa-plus"></i> Tambah Layanan
        </a>
    </div>
    
    <div class="content-body">
        <div class="table-card">
            <div style="overflow-x: auto;">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th width="10%">Gambar</th>
                            <th width="20%">Nama Layanan</th>
                            <th width="35%">Deskripsi Singkat</th>
                            <th width="20%">Harga / Satuan</th>
                            <th width="15%" style="text-align:center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <?php if(!empty($row['gambar'])): ?>
                                        <img src="../assets/images/services/<?php echo $row['gambar']; ?>" class="thumb-img" onerror="this.onerror=null;this.src='https://via.placeholder.com/60?text=Error';">
                                    <?php else: ?>
                                        <div class="no-thumb">No Image</div>
                                    <?php endif; ?>
                                </td>
                                
                                <td>
                                    <strong style="color:#333; font-size:1rem;"><?php echo htmlspecialchars($row['nama_layanan']); ?></strong>
                                </td>
                                
                                <td style="line-height:1.5; color:#666;">
                                    <?php echo substr(htmlspecialchars($row['deskripsi']), 0, 80) . '...'; ?>
                                </td>
                                
                                <td>
                                    <span style="color:#007bff; font-weight:700; font-size:1rem;">Rp <?php echo number_format($row['harga']); ?></span>
                                    <span style="font-size:0.8rem; color:#888;">/ <?php echo $row['satuan']; ?></span>
                                </td>
                                
                                <td>
                                    <div class="action-flex">
                                        <a href="layanan_form.php?id=<?php echo $row['id_layanan']; ?>" class="btn-action btn-edit" title="Edit">
                                            <i class="fas fa-pencil-alt"></i>
                                        </a>
                                        
                                        <a href="layanan_hapus.php?id=<?php echo $row['id_layanan']; ?>" class="btn-action btn-hapus" title="Hapus" onclick="return confirm('Yakin ingin menghapus layanan ini? Data yang dihapus tidak bisa dikembalikan.')">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="5" style="text-align:center; padding:40px; color:#999;">Belum ada layanan yang ditambahkan.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
</div></body></html>