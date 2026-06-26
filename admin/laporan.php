<?php 
include_once('includes/auth_check.php');
include_once('../config/database.php');

$halaman_aktif = 'laporan'; 

// --- LOGIKA TAHUN (SLIDE) ---
$tahun_pilih = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');
$prev_year = $tahun_pilih - 1;
$next_year = $tahun_pilih + 1;

// --- [1] RINGKASAN UTAMA ---
// Total Omset (Selesai)
$q_omset = $conn->query("SELECT SUM(total_bayar) AS total FROM pesanan WHERE status = 'Selesai' AND YEAR(tanggal_layanan) = '$tahun_pilih'");
$total_omset = $q_omset->fetch_assoc()['total'] ?? 0;

// Total Transaksi (Semua Status)
$q_count = $conn->query("SELECT COUNT(*) AS total FROM pesanan WHERE YEAR(tanggal_layanan) = '$tahun_pilih'");
$total_trx = $q_count->fetch_assoc()['total'] ?? 0;

// Hitung Success Rate (Selesai / Total)
$q_sukses = $conn->query("SELECT COUNT(*) AS total FROM pesanan WHERE status = 'Selesai' AND YEAR(tanggal_layanan) = '$tahun_pilih'");
$jml_sukses = $q_sukses->fetch_assoc()['total'] ?? 0;
$success_rate = ($total_trx > 0) ? round(($jml_sukses / $total_trx) * 100, 1) : 0;

// Rata-rata Rating Tahun Ini
$q_rate = $conn->query("SELECT AVG(u.rating) as rate FROM ulasan u JOIN pesanan p ON u.nomor_order = p.nomor_order WHERE YEAR(p.tanggal_layanan) = '$tahun_pilih'");
$avg_rating = $q_rate->fetch_assoc()['rate'] ?? 0;


// --- [2] GRAFIK TREN PENDAPATAN (LINE CHART) ---
$data_keuangan = array_fill(1, 12, 0); 
$q_chart = $conn->query("SELECT MONTH(tanggal_layanan) as bulan, SUM(total_bayar) as total FROM pesanan WHERE status = 'Selesai' AND YEAR(tanggal_layanan) = '$tahun_pilih' GROUP BY MONTH(tanggal_layanan)");
while($row = $q_chart->fetch_assoc()) { $data_keuangan[$row['bulan']] = $row['total']; }
$json_line_chart = json_encode(array_values($data_keuangan));


// --- [3] STATUS DISTRIBUTION (DONUT CHART) ---
$status_counts = ['Selesai' => 0, 'Batal' => 0, 'Proses' => 0];
$q_stat = $conn->query("SELECT status, COUNT(*) as total FROM pesanan WHERE YEAR(tanggal_layanan) = '$tahun_pilih' GROUP BY status");
while($r = $q_stat->fetch_assoc()) {
    if($r['status'] == 'Selesai') $status_counts['Selesai'] += $r['total'];
    elseif(in_array($r['status'], ['Batal', 'Dibatalkan'])) $status_counts['Batal'] += $r['total'];
    else $status_counts['Proses'] += $r['total'];
}
$json_donut = json_encode(array_values($status_counts));


// --- [4] TOP LAYANAN (ANALISA PRODUK) ---
$q_top_layanan = $conn->query("
    SELECT l.nama_layanan, COUNT(p.id_pesanan) as qty, SUM(p.total_bayar) as omset
    FROM pesanan p
    JOIN layanan l ON p.id_layanan = l.id_layanan
    WHERE p.status = 'Selesai' AND YEAR(p.tanggal_layanan) = '$tahun_pilih'
    GROUP BY l.id_layanan
    ORDER BY omset DESC LIMIT 5
");
?>

<?php include_once('includes/header.php'); include_once('includes/sidebar.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    .admin-content { background-color: #f0f2f5; min-height: 100vh; padding: 25px; }
    
    /* Header Style */
    .report-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
    .report-title h1 { margin: 0; font-size: 1.8rem; color: #1a1a1a; font-weight: 800; }
    .report-title p { margin: 5px 0 0; color: #666; font-size: 0.9rem; }
    
    /* --- UPDATE: NAVIGASI TAHUN DENGAN LAMBANG < > --- */
    .year-nav { 
        background: white; 
        padding: 8px 20px; /* Padding lebih lebar */
        border-radius: 50px; 
        display: flex; 
        align-items: center; 
        gap: 15px; /* Jarak antar elemen */
        box-shadow: 0 2px 8px rgba(0,0,0,0.08); 
        border: 1px solid #eee;
    }
    .btn-nav-arrow { 
        text-decoration: none; 
        color: #999; 
        font-weight: 800; 
        font-size: 1.2rem; /* Ukuran lambang < > */
        transition: 0.2s;
        padding: 5px;
        font-family: monospace; /* Agar bentuk < > tegas */
    }
    .btn-nav-arrow:hover { 
        color: #007bff; 
        transform: scale(1.2); /* Efek perbesar saat hover */
    }
    .year-label { 
        font-size: 1.2rem; 
        font-weight: 800; 
        color: #333; 
    }
    
    .btn-print { background: #2d3436; color: white; border: none; padding: 10px 20px; border-radius: 8px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 8px; margin-left: 15px; transition: 0.2s; }
    .btn-print:hover { background: #000; }

    /* KPI Cards */
    .kpi-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 25px; }
    .kpi-card { background: white; padding: 20px; border-radius: 12px; border: 1px solid #eef2f6; display: flex; flex-direction: column; position: relative; overflow: hidden; }
    .kpi-card::after { content: ''; position: absolute; right: -10px; top: -10px; width: 60px; height: 60px; border-radius: 50%; opacity: 0.1; }
    .kpi-label { font-size: 0.85rem; color: #888; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px; }
    .kpi-value { font-size: 1.6rem; font-weight: 800; color: #2d3436; }
    .kpi-sub { font-size: 0.8rem; margin-top: 5px; }
    
    .kpi-blue::after { background: #007bff; } .kpi-blue .kpi-value { color: #007bff; }
    .kpi-green::after { background: #00b894; } .kpi-green .kpi-value { color: #00b894; }
    .kpi-purple::after { background: #6c5ce7; } .kpi-purple .kpi-value { color: #6c5ce7; }
    .kpi-orange::after { background: #e17055; } .kpi-orange .kpi-value { color: #e17055; }

    /* Charts Section */
    .charts-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 25px; margin-bottom: 25px; }
    .chart-box { background: white; padding: 25px; border-radius: 16px; border: 1px solid #eef2f6; box-shadow: 0 5px 20px rgba(0,0,0,0.02); }
    .box-header { margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
    .box-title { font-size: 1.1rem; font-weight: 700; color: #333; margin: 0; }

    /* Table Section */
    .bottom-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 25px; }
    
    /* Tabel Kontras Putih */
    .table-clean { width: 100%; border-collapse: separate; border-spacing: 0; } 
    
    .table-clean thead tr {
        background: #007bff; 
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .table-clean th { 
        text-align: left; 
        padding: 15px; 
        color: #ffffff !important; 
        font-size: 0.85rem; 
        border: none; 
        text-transform: uppercase; 
        font-weight: 700;
        letter-spacing: 0.5px;
    }
    .table-clean thead th:first-child { border-top-left-radius: 10px; border-bottom-left-radius: 10px; }
    .table-clean thead th:last-child { border-top-right-radius: 10px; border-bottom-right-radius: 10px; }

    .table-clean td { padding: 15px; border-bottom: 1px solid #f5f5f5; color: #444; font-size: 0.95rem; vertical-align: middle; }
    
    .progress-bar-bg { width: 100%; height: 6px; background: #f0f0f0; border-radius: 10px; margin-top: 8px; }
    .progress-bar-fill { height: 100%; border-radius: 10px; background: #007bff; }

    @media (max-width: 900px) { .charts-grid, .bottom-grid { grid-template-columns: 1fr; } }
    @media print { .admin-sidebar, .year-nav, .btn-print { display: none; } .admin-content { background: white; } }
</style>

<main class="admin-content">
    
    <div class="report-header">
        <div class="report-title">
            <h1>Laporan</h1>
            <p>Laporan Kinerja & Keuangan Cleanify Tahun <?php echo $tahun_pilih; ?></p>
        </div>
        <div style="display:flex; align-items:center;">
            
            <div class="year-nav">
                <a href="?tahun=<?php echo $prev_year; ?>" class="btn-nav-arrow" title="Tahun Sebelumnya">
                    &lt; </a>
                <span class="year-label"><?php echo $tahun_pilih; ?></span>
                <a href="?tahun=<?php echo $next_year; ?>" class="btn-nav-arrow" title="Tahun Berikutnya">
                    &gt; </a>
            </div>

            <button onclick="window.print()" class="btn-print"><i class="fas fa-file-pdf"></i> Cetak PDF</button>
        </div>
    </div>

    <div class="kpi-grid">
        <div class="kpi-card kpi-blue">
            <span class="kpi-label">Total Omset</span>
            <span class="kpi-value">Rp <?php echo number_format($total_omset / 1000000, 1, ',', '.'); ?> Jt</span>
            <span class="kpi-sub text-muted">Rp <?php echo number_format($total_omset); ?> (Full)</span>
        </div>
        <div class="kpi-card kpi-green">
            <span class="kpi-label">Total Transaksi</span>
            <span class="kpi-value"><?php echo number_format($total_trx); ?></span>
            <span class="kpi-sub text-muted">Pesanan Masuk</span>
        </div>
        <div class="kpi-card kpi-purple">
            <span class="kpi-label">Success Rate</span>
            <span class="kpi-value"><?php echo $success_rate; ?>%</span>
            <span class="kpi-sub text-muted"><?php echo $jml_sukses; ?> Selesai</span>
        </div>
        <div class="kpi-card kpi-orange">
            <span class="kpi-label">Kepuasan Pelanggan</span>
            <span class="kpi-value">★ <?php echo number_format($avg_rating, 1); ?></span>
            <span class="kpi-sub text-muted">Rata-rata Rating</span>
        </div>
    </div>

    <div class="charts-grid">
        <div class="chart-box">
            <div class="box-header"><h3 class="box-title">Tren Pendapatan Bulanan</h3></div>
            <div style="height: 300px; width: 100%;">
                <canvas id="trendChart"></canvas>
            </div>
        </div>
        
        <div class="chart-box">
            <div class="box-header"><h3 class="box-title">Distribusi Pesanan</h3></div>
            <div style="height: 250px; width: 100%; position: relative;">
                <canvas id="statusChart"></canvas>
            </div>
            <div style="text-align:center; margin-top:15px; font-size:0.85rem; color:#666;">
                Total <?php echo $total_trx; ?> Pesanan
            </div>
        </div>
    </div>

    <div class="bottom-grid">
        
        <div class="chart-box">
            <div class="box-header"><h3 class="box-title">Layanan Paling Profitable</h3></div>
            <table class="table-clean">
                <thead><tr><th>Layanan</th><th style="text-align:right;">Order</th><th style="text-align:right;">Omset</th></tr></thead>
                <tbody>
                    <?php 
                    $max_omset = 0;
                    $layanan_data = [];
                    while($row = $q_top_layanan->fetch_assoc()) { 
                        if($row['omset'] > $max_omset) $max_omset = $row['omset'];
                        $layanan_data[] = $row;
                    }
                    
                    foreach($layanan_data as $l): 
                        $percent = ($max_omset > 0) ? ($l['omset'] / $max_omset) * 100 : 0;
                    ?>
                    <tr>
                        <td>
                            <strong><?php echo htmlspecialchars($l['nama_layanan']); ?></strong>
                            <div class="progress-bar-bg"><div class="progress-bar-fill" style="width: <?php echo $percent; ?>%;"></div></div>
                        </td>
                        <td style="text-align:right; font-weight:bold;"><?php echo $l['qty']; ?></td>
                        <td style="text-align:right; color:#28a745; font-weight:700;">Rp <?php echo number_format($l['omset']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($layanan_data)) echo "<tr><td colspan='3' align='center'>Belum ada data</td></tr>"; ?>
                </tbody>
            </table>
        </div>

        <div class="chart-box">
            <div class="box-header"><h3 class="box-title">Top Pegawai Tahun Ini</h3></div>
            <table class="table-clean">
                <thead><tr><th>Nama Pegawai</th><th style="text-align:center;">Rating</th><th style="text-align:right;">Pekerjaan</th></tr></thead>
                <tbody>
                    <?php 
                    $q_peg = $conn->query("SELECT p.nama_pegawai, COUNT(ps.id_pesanan) as jobs, AVG(u.rating) as rate FROM pegawai p JOIN pesanan ps ON p.id_pegawai = ps.id_pegawai LEFT JOIN ulasan u ON ps.nomor_order = u.nomor_order WHERE ps.status='Selesai' AND YEAR(ps.tanggal_layanan) = '$tahun_pilih' GROUP BY p.id_pegawai ORDER BY jobs DESC LIMIT 5");
                    while($pg = $q_peg->fetch_assoc()):
                        $rate_star = $pg['rate'] ? number_format($pg['rate'], 1) : '-';
                    ?>
                    <tr>
                        <td>
                            <div style="display:flex; align-items:center; gap:10px;">
                                <div style="width:35px; height:35px; background:#eef2f6; border-radius:50%; display:flex; align-items:center; justify-content:center; color:#007bff; font-weight:bold;">
                                    <?php echo substr($pg['nama_pegawai'], 0, 1); ?>
                                </div>
                                <span style="font-weight:600;"><?php echo htmlspecialchars($pg['nama_pegawai']); ?></span>
                            </div>
                        </td>
                        <td style="text-align:center; color:#f1c40f; font-weight:bold;">★ <?php echo $rate_star; ?></td>
                        <td style="text-align:right;"><strong><?php echo $pg['jobs']; ?></strong> Selesai</td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    </div>
</main>

<script>
    // --- LINE CHART (AREA) ---
    const ctxTrend = document.getElementById('trendChart').getContext('2d');
    let gradient = ctxTrend.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(0, 123, 255, 0.3)');
    gradient.addColorStop(1, 'rgba(0, 123, 255, 0.0)');

    new Chart(ctxTrend, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: <?php echo $json_line_chart; ?>,
                backgroundColor: gradient, borderColor: '#007bff', borderWidth: 2, pointBackgroundColor: '#fff', pointBorderColor: '#007bff', pointRadius: 4, fill: true, tension: 0.4
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, grid: { borderDash: [5, 5] }, ticks: { callback: function(val) { return (val/1000000) + ' Jt'; } } }, x: { grid: { display: false } } }
        }
    });

    // --- DONUT CHART ---
    const ctxStatus = document.getElementById('statusChart').getContext('2d');
    new Chart(ctxStatus, {
        type: 'doughnut',
        data: {
            labels: ['Selesai', 'Batal', 'Proses'],
            datasets: [{ data: <?php echo $json_donut; ?>, backgroundColor: ['#00b894', '#ff7675', '#0984e3'], borderWidth: 0, hoverOffset: 4 }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'right', labels: { usePointStyle: true, boxWidth: 8 } } }, cutout: '70%' }
    });
</script>

<?php $conn->close(); ?>
</div></body></html>