<?php 
include_once('includes/auth_check.php');
include_once('../config/database.php');
$halaman_aktif = 'pesan'; 

// --- LOGIKA HAPUS PESAN ---
if(isset($_GET['hapus'])) {
    $id_pesan = $_GET['hapus'];
    
    // Query Hapus
    $stmt = $conn->prepare("DELETE FROM contact_messages WHERE id_message = ?");
    $stmt->bind_param("i", $id_pesan);
    
    if($stmt->execute()) {
        echo "<script>alert('Pesan berhasil dihapus!'); window.location='pesan.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus pesan.'); window.location='pesan.php';</script>";
    }
}

// Ambil data pesan (Terbaru di atas)
$query = "SELECT * FROM contact_messages ORDER BY tanggal_kirim DESC";
$result = $conn->query($query);
?>

<?php include_once('includes/header.php'); include_once('includes/sidebar.php'); ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* --- CSS Modern Admin --- */
    .admin-content { background-color: #f4f6f9; min-height: 100vh; padding: 30px; font-family: 'Poppins', sans-serif; }
    
    .content-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
    .content-header h1 { font-size: 1.8rem; color: #333; margin: 0; font-weight: 700; border-left: 5px solid #007bff; padding-left: 15px; }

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
    
    .modern-table td { padding: 15px 20px; border-bottom: 1px solid #f0f0f0; color: #555; vertical-align: top; font-size: 0.95rem; transition: 0.2s; }
    
    /* Efek Hover pada Baris */
    .modern-table tbody tr:hover td { background-color: #f8fbff; color: #007bff; }

    /* Styling Kolom Khusus */
    .sender-name { font-weight: 600; color: #333; font-size: 1rem; margin-bottom: 3px; }
    .sender-email { font-size: 0.85rem; color: #777; display: flex; align-items: center; gap: 5px; }
    .msg-date { font-size: 0.85rem; color: #888; font-family: monospace; background: #f8f9fa; padding: 4px 8px; border-radius: 4px; display: inline-block;}

    /* Tombol Aksi Flex */
    .action-flex { display: flex; gap: 8px; justify-content: flex-end; }
    .btn-action {
        padding: 8px 12px; border-radius: 6px; font-size: 0.85rem; font-weight: 600;
        text-decoration: none; display: inline-flex; align-items: center; gap: 5px; transition: 0.2s;
    }
    .btn-balas { background: #e6fffa; color: #00a884; border: 1px solid #00a884; }
    .btn-balas:hover { background: #00a884; color: white; }
    
    .btn-hapus { background: #fff5f5; color: #e53e3e; border: 1px solid #e53e3e; }
    .btn-hapus:hover { background: #e53e3e; color: white; }

    /* Responsive */
    @media (max-width: 768px) {
        .admin-content { padding: 15px; }
        .modern-table th, .modern-table td { padding: 10px; font-size: 0.85rem; }
    }
</style>

<main class="admin-content">
    <div class="content-header">
        <h1>Pesan Masuk</h1>
    </div>
    
    <div class="content-body">
        <div class="table-card">
            <div style="overflow-x: auto;">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="20%">Pengirim</th>
                            <th width="15%">Tanggal</th>
                            <th width="40%">Isi Pesan</th>
                            <th width="20%" style="text-align:right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result->num_rows > 0) {
                            $no = 1;
                            while($row = $result->fetch_assoc()) {
                                $tgl = date('d M Y, H:i', strtotime($row['tanggal_kirim']));
                                
                                echo "<tr>";
                                echo "<td><span style='font-weight:bold; color:#aaa;'>" . $no++ . "</span></td>";
                                
                                // Kolom Pengirim
                                echo "<td>
                                        <div class='sender-name'>" . htmlspecialchars($row['nama_pengirim']) . "</div>
                                        <div class='sender-email'><i class='far fa-envelope'></i> " . htmlspecialchars($row['email_pengirim']) . "</div>
                                      </td>";
                                
                                // Kolom Tanggal
                                echo "<td><span class='msg-date'>" . $tgl . "</span></td>";
                                
                                // Kolom Pesan
                                echo "<td style='line-height:1.6; color:#444;'>" . nl2br(htmlspecialchars($row['isi_pesan'])) . "</td>";
                                
                                // Kolom Aksi
                                echo "<td style='text-align:right;'>";
                                echo "<div class='action-flex'>";
                                    // Tombol Balas
                                    echo "<a href='mailto:" . $row['email_pengirim'] . "' class='btn-action btn-balas' title='Balas Email'>
                                            <i class='fas fa-reply'></i> Balas
                                          </a>";
                                    
                                    // Tombol Hapus
                                    echo "<a href='pesan.php?hapus=" . $row['id_message'] . "' class='btn-action btn-hapus' onclick=\"return confirm('Yakin ingin menghapus pesan dari " . htmlspecialchars($row['nama_pengirim']) . "?');\" title='Hapus Pesan'>
                                            <i class='fas fa-trash-alt'></i> Hapus
                                          </a>";
                                echo "</div>";
                                echo "</td>";
                                
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5' style='text-align:center; padding:50px; color:#999;'>
                                    <i class='far fa-comment-dots fa-3x' style='margin-bottom:10px; opacity:0.5;'></i><br>
                                    Belum ada pesan masuk.
                                  </td></tr>";
                        }
                        $conn->close();
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

</div>
</body>
</html>