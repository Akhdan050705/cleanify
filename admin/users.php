<?php 
include_once('includes/auth_check.php');
include_once('../config/database.php');
$halaman_aktif = 'users'; 

// Ambil semua data user
$query = "SELECT * FROM users ORDER BY created_at DESC";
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
    .modern-table th { padding: 18px 25px; text-align: left; font-size: 0.9rem; letter-spacing: 0.5px; font-weight: 600; text-transform: uppercase; border: none; }
    
    .modern-table td { padding: 16px 25px; border-bottom: 1px solid #f0f0f0; color: #555; vertical-align: middle; font-size: 0.95rem; transition: 0.2s; }
    
    /* Efek Hover pada Baris */
    .modern-table tbody tr:hover td { background-color: #f8fbff; color: #007bff; }

    /* Styling Khusus Kolom */
    .user-id-badge {
        font-family: monospace; font-weight: 700; color: #007bff;
        background: #e3f2fd; padding: 5px 10px; border-radius: 6px; font-size: 0.85rem;
    }
    
    .user-name { font-weight: 600; color: #333; font-size: 1rem; }
    .user-email { color: #666; font-size: 0.9rem; display: flex; align-items: center; gap: 8px; }
    .user-phone { font-weight: 500; color: #444; letter-spacing: 0.5px; }

    /* Responsive */
    @media (max-width: 768px) {
        .admin-content { padding: 15px; }
        .modern-table th, .modern-table td { padding: 10px; font-size: 0.85rem; }
    }
</style>

<main class="admin-content">
    <div class="content-header">
        <h1>Daftar Pengguna</h1>
    </div>
    
    <div class="content-body">
        <div class="table-card">
            <div style="overflow-x: auto;">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>User ID</th>
                            <th>Nama Lengkap</th>
                            <th>Email</th>
                            <th>No. HP</th>
                            <th>Terdaftar Sejak</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                // Format Tanggal
                                $tgl = date('d M Y', strtotime($row['created_at']));
                                
                                echo "<tr>";
                                
                                // User ID dengan Badge
                                echo "<td><span class='user-id-badge'>#USER-" . str_pad($row['id_user'], 4, '0', STR_PAD_LEFT) . "</span></td>";
                                
                                // Nama Tebal
                                echo "<td><div class='user-name'>" . htmlspecialchars($row['nama_lengkap']) . "</div></td>";
                                
                                // Email dengan Ikon
                                echo "<td><div class='user-email'><i class='far fa-envelope'></i> " . htmlspecialchars($row['email']) . "</div></td>";
                                
                                // No HP
                                echo "<td><span class='user-phone'>" . ($row['nomor_hp'] ? htmlspecialchars($row['nomor_hp']) : '-') . "</span></td>";
                                
                                // Tanggal
                                echo "<td>" . $tgl . "</td>";
                                
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5' style='text-align:center; padding:40px; color:#999; font-style:italic;'>Belum ada pengguna terdaftar.</td></tr>";
                        }
                        $conn->close();
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
</div> </body>
</html>