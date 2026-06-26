<?php 
// 1. Panggil penjaga halaman (cek login)
include_once('includes/auth_check.php');
// 2. Panggil koneksi database
include_once('../config/database.php');

// 3. Tentukan halaman ini sebagai halaman 'aktif'
$halaman_aktif = 'langganan'; 

// 4. Ambil data langganan
// Kita perlu menggabungkan 3 tabel: langganan, users, dan layanan
$query = "SELECT 
            l.kode_langganan, 
            u.nama_lengkap AS nama_pelanggan, 
            s.nama_layanan, 
            l.frekuensi, 
            l.jadwal, 
            l.harga_bulanan, 
            l.status 
        FROM langganan AS l
        JOIN users AS u ON l.id_user = u.id_user
        JOIN layanan AS s ON l.id_layanan = s.id_layanan
        ORDER BY l.kode_langganan ASC";

$result = $conn->query($query);
?>

<?php 
// 5. Panggil header
include_once('includes/header.php'); 
// 6. Panggil sidebar
include_once('includes/sidebar.php'); 
?>

<main class="admin-content">
    <div class="content-header">
        <h1>LANGGANAN</h1>
    </div>
    
    <div class="content-body">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID Langganan</th>
                        <th>Nama Pelanggan</th>
                        <th>Layanan</th>
                        <th>Frekuensi</th>
                        <th>Jadwal</th>
                        <th>Harga</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // 7. Looping untuk menampilkan data
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            // Format harga
                            $harga = "Rp " . number_format($row['harga_bulanan'], 0, ',', '.') . "/Bulan";
                            
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['kode_langganan']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['nama_pelanggan']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['nama_layanan']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['frekuensi']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['jadwal']) . "</td>";
                            echo "<td>" . htmlspecialchars($harga) . "</td>";
                            
                            // Logika untuk tombol status
                            $status_class = strtolower($row['status']) == 'aktif' ? 'status-aktif' : 'status-lain';
                            echo "<td><span class='status-btn " . $status_class . "'>" . htmlspecialchars($row['status']) . "</span></td>";
                            
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='7'>Tidak ada data langganan.</td></tr>";
                    }
                    $conn->close();
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
<?php 
// Panggil footer (jika ada)
// include_once('includes/footer.php'); 
?>
    </div> </body>
</html>