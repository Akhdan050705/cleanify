<?php 
// 1. Panggil penjaga halaman (cek login)
include_once('includes/auth_check.php');
// 2. Panggil koneksi database
include_once('../config/database.php');

// 3. Tentukan halaman ini sebagai halaman 'aktif'
$halaman_aktif = 'blog'; 

// 4. Ambil semua data blog
$query = "SELECT * FROM blog ORDER BY id_blog DESC"; 
$result = $conn->query($query);
?>

<?php 
// 5. Panggil header
include_once('includes/header.php'); 
// 6. Panggil sidebar
include_once('includes/sidebar.php'); 
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* --- CSS Modern --- */
    .admin-content { background-color: #f4f6f9; min-height: 100vh; padding: 30px; font-family: 'Poppins', sans-serif; }
    
    .content-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
    .content-header h1 { font-size: 1.8rem; color: #333; margin: 0; font-weight: 700; border-left: 5px solid #007bff; padding-left: 15px; }

    /* Tombol Tambah */
    .btn-tambah {
        background: linear-gradient(45deg, #007bff, #0056b3);
        color: white; padding: 12px 25px; border-radius: 50px;
        text-decoration: none; font-weight: 600; font-size: 0.95rem;
        box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3); transition: 0.3s;
        display: inline-flex; align-items: center; gap: 8px;
    }
    .btn-tambah:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0, 123, 255, 0.4); }

    /* Card Table Container */
    .table-card {
        background: white; border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        overflow: hidden; 
        border: 1px solid #eee;
    }

    /* Table Styling */
    .modern-table { width: 100%; border-collapse: collapse; }
    
    .modern-table thead { background-color: #007bff; color: white; }
    .modern-table th { padding: 18px 20px; text-align: left; font-size: 0.9rem; letter-spacing: 0.5px; font-weight: 600; text-transform: uppercase; border: none; }
    
    .modern-table td { padding: 15px 20px; border-bottom: 1px solid #f0f0f0; color: #555; vertical-align: middle; font-size: 0.95rem; transition: 0.2s; }
    
    .modern-table tbody tr:hover td { background-color: #f8fbff; color: #007bff; }

    /* Thumbnail Image */
    .thumb-preview {
        width: 80px; height: 60px; object-fit: cover;
        border-radius: 8px; border: 1px solid #ddd;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        background-color: #f0f0f0; /* Background abu-abu jika loading */
    }

    /* Badge Kategori */
    .badge-cat {
        background: #e3f2fd; color: #007bff;
        padding: 5px 12px; border-radius: 20px;
        font-size: 0.8rem; font-weight: 600; display: inline-block;
    }

    /* Tombol Aksi */
    .action-flex { display: flex; gap: 8px; }
    .btn-action {
        width: 35px; height: 35px; border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        text-decoration: none; transition: 0.2s; border: none; cursor: pointer;
    }
    .btn-edit { background: #ffc107; color: #fff; }
    .btn-edit:hover { background: #e0a800; transform: scale(1.1); }
    
    .btn-hapus { background: #ffcccc; color: #dc3545; }
    .btn-hapus:hover { background: #dc3545; color: white; transform: scale(1.1); }

    /* Responsive */
    @media (max-width: 768px) {
        .admin-content { padding: 15px; }
        .modern-table th, .modern-table td { padding: 10px; font-size: 0.85rem; }
        .thumb-preview { width: 50px; height: 50px; }
    }
</style>

<main class="admin-content">
    
    <div class="content-header">
        <h1>Kelola Blog</h1>
        <a href="blog_tambah.php" class="btn-tambah">
            <i class="fas fa-plus-circle"></i> Tambah Blog
        </a>
    </div>
    
    <div class="content-body">
        <div class="table-card">
            <div style="overflow-x: auto;">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="15%">Thumbnail</th>
                            <th width="35%">Judul Artikel</th>
                            <th width="15%">Kategori</th>
                            <th width="15%">Tanggal</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result->num_rows > 0) {
                            $no = 1;
                            while($row = $result->fetch_assoc()) {
                                
                                // --- PERBAIKAN PATH DI SINI ---
                                // Mengarah ke folder assets yang benar
                                $img_path = "../assets/images/blog/" . $row['thumbnail'];
                                
                                echo "<tr>";
                                
                                // Nomor Urut
                                echo "<td><span style='font-weight:bold; color:#888;'>" . str_pad($no++, 2, '0', STR_PAD_LEFT) . "</span></td>";
                                
                                // Tampilkan Gambar
                                echo "<td>";
                                if (!empty($row['thumbnail'])) {
                                    // Tambahkan onError agar jika file hilang, tampil placeholder
                                    echo "<img src='$img_path' alt='Thumb' class='thumb-preview' onerror=\"this.onerror=null;this.src='https://via.placeholder.com/80x60?text=Error';\">";
                                } else {
                                    echo "<span style='color:#ccc; font-size:0.8rem;'>No Image</span>";
                                }
                                echo "</td>";
                                
                                // Judul
                                echo "<td><strong style='color:#333;'>" . htmlspecialchars($row['judul']) . "</strong></td>";
                                
                                // Kategori
                                echo "<td><span class='badge-cat'>" . htmlspecialchars($row['kategori']) . "</span></td>";
                                
                                // Tanggal
                                echo "<td>" . date('d M Y', strtotime($row['tanggal_publish'])) . "</td>";
                                
                                // Aksi
                                echo "<td>";
                                echo "<div class='action-flex'>";
                                    echo "<a href='blog_edit.php?id=" . $row['id_blog'] . "' class='btn-action btn-edit' title='Edit'><i class='fas fa-pencil-alt'></i></a>";
                                    echo "<a href='blog_hapus.php?id=" . $row['id_blog'] . "' class='btn-action btn-hapus' title='Hapus' onclick='return confirm(\"Yakin ingin menghapus artikel ini?\");'><i class='fas fa-trash-alt'></i></a>";
                                echo "</div>";
                                echo "</td>";
                                
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6' style='text-align:center; padding:30px; color:#999;'>Belum ada data blog.</td></tr>";
                        }
                        $conn->close();
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<?php 
// Panggil footer
// include_once('includes/footer.php'); 
?>
</div></body></html>