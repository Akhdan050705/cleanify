<?php 
include_once('includes/auth_check.php');
include_once('../config/database.php');
$halaman_aktif = 'faq'; 

// LOGIKA HAPUS
if(isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $conn->query("DELETE FROM faq WHERE id_faq = '$id'");
    echo "<script>alert('FAQ berhasil dihapus'); window.location='faq.php';</script>";
}

// AMBIL DATA
$result = $conn->query("SELECT * FROM faq ORDER BY id_faq ASC");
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
    
    .modern-table td { padding: 15px 20px; border-bottom: 1px solid #f0f0f0; color: #555; vertical-align: top; font-size: 0.95rem; transition: 0.2s; line-height: 1.6; }
    
    /* Efek Hover pada Baris */
    .modern-table tbody tr:hover td { background-color: #f8fbff; color: #007bff; }

    /* Tombol Aksi */
    .action-flex { display: flex; gap: 8px; }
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
    }
</style>

<main class="admin-content">
    <div class="content-header">
        <h1>Kelola FAQ</h1>
        <a href="faq_form.php" class="btn-tambah">
            <i class="fas fa-plus"></i> Tambah Pertanyaan
        </a>
    </div>
    
    <div class="content-body">
        <div class="table-card">
            <div style="overflow-x: auto;">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="35%">Pertanyaan</th>
                            <th width="45%">Jawaban</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($result->num_rows > 0): ?>
                            <?php $no=1; while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><span style="font-weight:bold; color:#888;"><?php echo $no++; ?></span></td>
                                <td><strong style="color:#333;"><?php echo htmlspecialchars($row['pertanyaan']); ?></strong></td>
                                <td><?php echo substr(htmlspecialchars($row['jawaban']), 0, 100) . '...'; ?></td>
                                <td>
                                    <div class="action-flex">
                                        <a href="faq_form.php?id=<?php echo $row['id_faq']; ?>" class="btn-action btn-edit" title="Edit">
                                            <i class="fas fa-pencil-alt"></i>
                                        </a>
                                        <a href="faq.php?hapus=<?php echo $row['id_faq']; ?>" class="btn-action btn-hapus" title="Hapus" onclick="return confirm('Yakin ingin menghapus pertanyaan ini?');">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="4" style="text-align:center; padding:40px; color:#999;">Belum ada data FAQ.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
</div></body></html>