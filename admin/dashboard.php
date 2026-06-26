<?php 
// 1. Setup & Koneksi
include_once('../config/database.php');
include_once('includes/auth_check.php');

$halaman_aktif = 'dashboard'; 

// --- LOGIKA NAVIGASI TAHUN (SLIDE) ---
$tahun_pilih = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');
$prev_year = $tahun_pilih - 1;
$next_year = $tahun_pilih + 1;

// 2. LOGIC STATISTIK CARD (FILTER TAHUN)
$result_order = $conn->query("SELECT COUNT(id_pesanan) AS total_order FROM pesanan WHERE YEAR(tanggal_layanan) = '$tahun_pilih'");
$row_order = $result_order->fetch_assoc();
$total_order = $row_order['total_order'];

// --- HITUNG PENDAPATAN (FILTER TAHUN) ---
$q_finance = $conn->query("SELECT SUM(total_bayar) AS omset_kotor, COUNT(id_pesanan) as jumlah_trx 
                           FROM pesanan WHERE status = 'Selesai' AND YEAR(tanggal_layanan) = '$tahun_pilih'");
$d_finance = $q_finance->fetch_assoc();

$omset_kotor = $d_finance['omset_kotor'] ?? 0;
$jumlah_trx_selesai = $d_finance['jumlah_trx'] ?? 0;

// RUMUS MUNDUR (Reverse Calculation)
$total_ongkir = $jumlah_trx_selesai * 20000;
if ($omset_kotor > 0) {
    $subtotal_murni = ($omset_kotor - $total_ongkir) / 1.15; 
} else {
    $subtotal_murni = 0;
}

$profit_admin = $subtotal_murni * 0.15; 

// -----------------------------------------------------------

// 3. LOGIC GRAFIK PENDAPATAN BULANAN
$data_pendapatan = array_fill(1, 12, 0); 

$query_chart = "SELECT 
                    MONTH(tanggal_layanan) as bulan, 
                    SUM(total_bayar) as total 
                FROM pesanan 
                WHERE status = 'Selesai' AND YEAR(tanggal_layanan) = '$tahun_pilih'
                GROUP BY MONTH(tanggal_layanan)";

$result_chart = $conn->query($query_chart);

while($row = $result_chart->fetch_assoc()) {
    $bulan_index = $row['bulan']; 
    $data_pendapatan[$bulan_index] = $row['total'];
}
$json_data = json_encode(array_values($data_pendapatan));
?>

<?php 
include_once('includes/header.php'); 
include_once('includes/sidebar.php'); 
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    .admin-content { background-color: #f4f6f9; min-height: 100vh; padding: 20px; }
    
    /* Header Tools untuk Navigasi Tahun */
    .header-tools { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
    .content-header h1 { color: #333; font-size: 1.8rem; margin: 0; border-left: 5px solid #007bff; padding-left: 15px; }
    
    /* --- UPDATE STYLE NAVIGASI ARROW --- */
    .nav-year { 
        background: white; 
        padding: 8px 20px; 
        border-radius: 50px; 
        display: flex; 
        align-items: center; 
        gap: 15px; 
        box-shadow: 0 2px 8px rgba(0,0,0,0.08); 
        border: 1px solid #eee;
    }
    .btn-nav-arrow { 
        text-decoration: none; 
        color: #999; 
        font-weight: 800; 
        font-size: 1.2rem; 
        transition: 0.2s;
        padding: 5px;
        font-family: monospace; 
        display: flex; 
        align-items: center; 
        justify-content: center;
    }
    .btn-nav-arrow:hover { 
        color: #007bff; 
        transform: scale(1.2); 
    }
    .current-year { 
        font-size: 1.2rem; 
        font-weight: 800; 
        color: #333; 
    }

    .dashboard-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 30px; }
    
    .stat-card {
        background: white; padding: 25px; border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05); display: flex; flex-direction: column;
        justify-content: center; transition: transform 0.2s; border-left: 5px solid #007bff;
    }
    .stat-card:hover { transform: translateY(-5px); }
    .stat-card h3 { font-size: 0.9rem; color: #888; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 1px; }
    .stat-card p { font-size: 2rem; font-weight: 800; color: #333; margin: 0; }
    
    .stat-card:nth-child(2) { border-left-color: #28a745; } /* Hijau (Omset) */
    .stat-card:nth-child(3) { border-left-color: #ffc107; } /* Kuning (Profit Admin) */

    .dashboard-chart { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
    .dashboard-chart h3 { margin-top: 0; margin-bottom: 20px; color: #444; font-size: 1.2rem; }
    .chart-container { position: relative; height: 400px; width: 100%; }
</style>

<main class="admin-content">
    
    <div class="header-tools">
        <div class="content-header">
            <h1>Dashboard Overview</h1>
        </div>
        
        <div class="nav-year">
            <a href="?tahun=<?php echo $prev_year; ?>" class="btn-nav-arrow" title="Tahun Sebelumnya">
                &lt;
            </a>
            <span class="current-year"><?php echo $tahun_pilih; ?></span>
            <a href="?tahun=<?php echo $next_year; ?>" class="btn-nav-arrow" title="Tahun Berikutnya">
                &gt;
            </a>
        </div>
    </div>
    
    <div class="content-body">
        <div class="dashboard-stats">
            <div class="stat-card">
                <h3>Total Order Masuk</h3>
                <p><?php echo number_format($total_order); ?></p>
            </div>
            
            <div class="stat-card">
                <h3>Total Pendapatan (Selesai)</h3>
                <p>Rp <?php echo number_format($omset_kotor, 0, ',', '.'); ?></p>
            </div>

            <div class="stat-card">
                <h3>Profit Admin (15% Fee)</h3>
                <p style="color:#d39e00;">Rp <?php echo number_format($profit_admin, 0, ',', '.'); ?></p>
                <small style="font-size:12px; color:#aaa;">(Biaya App 10% + Admin 5%)</small>
            </div>
        </div>

        <div class="dashboard-chart">
            <h3>Grafik Pendapatan Tahun <?php echo $tahun_pilih; ?></h3>
            <div class="chart-container">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
    </div>
</main>

<script>
    const ctx = document.getElementById('revenueChart').getContext('2d');
    const monthlyData = <?php echo $json_data; ?>;

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            datasets: [{
                label: 'Pendapatan Bulanan (Rp)',
                data: monthlyData,
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1,
                borderRadius: 5,
                barThickness: 40
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) { return 'Rp ' + context.raw.toLocaleString('id-ID'); }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { callback: function(value) { return 'Rp ' + value.toLocaleString('id-ID'); } }
                },
                x: { grid: { display: false } }
            }
        }
    });
</script>

<?php 
// include_once('includes/footer.php'); 
?>
</div> </body>
</html>