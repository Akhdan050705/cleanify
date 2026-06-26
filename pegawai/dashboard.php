<?php
session_start();
include_once('../config/database.php'); 

// 1. Cek Login
if (!isset($_SESSION['id_pegawai']) && !isset($_SESSION['pegawai_logged_in'])) {
    header("Location: login.php"); 
    exit();
}

// Ambil ID Pegawai
$id_pegawai = isset($_SESSION['id_pegawai']) ? $_SESSION['id_pegawai'] : $_SESSION['id_pegawai_login'];

// 2. Ambil Data Pegawai
$stmt = $conn->prepare("SELECT * FROM pegawai WHERE id_pegawai = ?");
$stmt->bind_param("i", $id_pegawai);
$stmt->execute();
$pegawai = $stmt->get_result()->fetch_assoc();

// 3. STATISTIK
// Rating
$q_rate = $conn->query("SELECT AVG(u.rating) as avg_rate, COUNT(u.id_ulasan) as total_rev 
                        FROM ulasan u JOIN pesanan p ON u.nomor_order = p.nomor_order 
                        WHERE p.id_pegawai = '$id_pegawai'");
$d_rate = $q_rate->fetch_assoc();
$rating_skor = $d_rate['avg_rate'] ? number_format($d_rate['avg_rate'], 1) : "0.0";
$rating_total = $d_rate['total_rev'];

// Pesanan Bulan Ini (Selesai)
$bulan = date('m');
$q_order = $conn->query("SELECT COUNT(*) as total FROM pesanan 
                         WHERE id_pegawai = '$id_pegawai' AND status='Selesai' AND MONTH(tanggal_layanan) = '$bulan'");
$total_bulan_ini = $q_order->fetch_assoc()['total'];

// 4. QUERY PEKERJAAN AKTIF
$q_aktif = $conn->query("SELECT p.*, u.nama_lengkap, u.nomor_hp 
                         FROM pesanan p JOIN users u ON p.id_user = u.id_user
                         WHERE p.id_pegawai = '$id_pegawai' 
                         AND p.status IN ('Dikonfirmasi', 'Menuju Lokasi', 'Sedang Berangkat', 'Tiba di Lokasi', 'Sedang Dikerjakan')
                         ORDER BY p.tanggal_layanan ASC");

// 5. QUERY RIWAYAT (Updated: Ambil field tambahan untuk detail modal)
$q_history = $conn->query("SELECT p.*, u.nama_lengkap, l.nama_layanan, r.rating, r.komentar
                           FROM pesanan p 
                           JOIN users u ON p.id_user = u.id_user
                           JOIN layanan l ON p.id_layanan = l.id_layanan
                           LEFT JOIN ulasan r ON p.nomor_order = r.nomor_order
                           WHERE p.id_pegawai = '$id_pegawai' AND p.status = 'Selesai'
                           ORDER BY p.tanggal_layanan DESC LIMIT 10");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pegawai</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        :root { --primary: #007bff; --bg: #f4f6f9; --dark: #333; }
        body { background-color: var(--bg); font-family: 'Segoe UI', sans-serif; margin: 0; padding-bottom: 50px; }
        
        .navbar { background: var(--primary); padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; color: white; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .btn-logout { background: rgba(255,255,255,0.2); color: white; padding: 8px 15px; border-radius: 5px; text-decoration: none; transition: 0.3s; }
        .btn-logout:hover { background: #dc3545; }

        .container { max-width: 1100px; margin: 30px auto; padding: 0 20px; }
        .hero-card { background: white; padding: 30px; border-radius: 15px; display: flex; align-items: center; gap: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-bottom: 30px; }
        .avatar { width: 70px; height: 70px; background: #e3f2fd; color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 30px; font-weight: bold; }
        
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 40px; }
        .stat-card { background: white; padding: 20px; border-radius: 12px; display: flex; align-items: center; gap: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.03); border-left: 4px solid var(--primary); }
        
        .section-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 15px; }
        .section-title { font-size: 1.2rem; font-weight: 700; color: #444; border-left: 5px solid var(--primary); padding-left: 10px; }

        .active-job-card { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 8px 20px rgba(0,123,255,0.1); margin-bottom: 40px; border: 1px solid #e3f2fd; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px 20px; color: #666; font-size: 0.85rem; text-transform: uppercase; background: #fdfdfd; border-bottom: 2px solid #eee; }
        td { padding: 15px 20px; border-bottom: 1px solid #eee; color: #333; vertical-align: middle; }
        
        .btn-action { border: none; padding: 10px 20px; border-radius: 8px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; transition: 0.2s; font-size: 0.9rem; color: white; width: 100%; justify-content: center; margin-bottom: 5px;}
        .btn-go { background: #17a2b8; } 
        .btn-arrive { background: #ffc107; color: #333; } 
        .btn-work { background: #007bff; } 
        .btn-done { background: #28a745; } 
        .btn-action:hover { opacity: 0.9; transform: translateY(-2px); }

        .btn-chat { background: white; border: 1px solid #007bff; color: #007bff; padding: 8px 15px; border-radius: 8px; text-decoration: none; font-size: 0.85rem; font-weight: 600; display: inline-block; margin-top: 5px; width: 100%; text-align: center; box-sizing: border-box;}
        .btn-chat:hover { background: #e3f2fd; }

        .btn-detail { background: #f0f0f0; color: #333; border: 1px solid #ddd; padding: 6px 12px; border-radius: 6px; cursor: pointer; font-size: 0.85rem; font-weight: 600; transition: 0.2s; }
        .btn-detail:hover { background: #e2e6ea; }

        .star-gold { color: #ffc107; }
        .star-gray { color: #ddd; }
        .review-text { background: #fafafa; padding: 8px 12px; border-radius: 6px; font-style: italic; font-size: 0.9rem; color: #555; display: inline-block; margin-top: 5px; }

        /* MODAL STYLE */
        .modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; justify-content: center; align-items: center; backdrop-filter: blur(3px); }
        .modal-content { background: white; width: 450px; max-width: 90%; border-radius: 12px; padding: 25px; position: relative; animation: slideUp 0.3s ease; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
        @keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        
        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #eee; }
        .modal-title { margin: 0; font-size: 1.1rem; font-weight: 700; color: #333; }
        .close-btn { cursor: pointer; font-size: 1.2rem; color: #aaa; transition: 0.2s; }
        .close-btn:hover { color: #333; }

        .detail-item { margin-bottom: 15px; }
        .detail-label { font-size: 0.8rem; color: #888; text-transform: uppercase; display: block; margin-bottom: 3px; font-weight: 600; }
        .detail-value { font-size: 0.95rem; color: #333; font-weight: 500; }
        .detail-address { background: #f9f9f9; padding: 10px; border-radius: 6px; border: 1px solid #eee; line-height: 1.5; font-size: 0.9rem; }
    </style>
</head>
<body>

    <div class="navbar">
        <h2><i class="fas fa-broom"></i> Cleanify Pegawai</h2>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>

    <div class="container">
        
        <div class="hero-card">
            <div class="avatar"><?php echo strtoupper(substr($pegawai['nama_pegawai'], 0, 1)); ?></div>
            <div>
                <h2 style="margin:0; color:#333;">Halo, <?php echo htmlspecialchars($pegawai['nama_pegawai']); ?></h2>
                <p style="margin:5px 0 0; color:#666; font-size:0.9rem;">Spesialisasi: <strong><?php echo htmlspecialchars($pegawai['spesialis']); ?></strong></p>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-check-circle fa-2x" style="color:#007bff;"></i>
                <div>
                    <h3 style="margin:0;"><?php echo $total_bulan_ini; ?></h3>
                    <small>Selesai Bulan Ini</small>
                </div>
            </div>
            <div class="stat-card" style="border-left-color: #ffc107;">
                <i class="fas fa-star fa-2x" style="color:#ffc107;"></i>
                <div>
                    <h3 style="margin:0;"><?php echo $rating_skor; ?> / 5.0</h3>
                    <small>Kepuasan (<?php echo $rating_total; ?> Ulasan)</small>
                </div>
            </div>
        </div>

        <div class="section-header">
            <div class="section-title">Pekerjaan Aktif Saat Ini</div>
        </div>

        <?php if ($q_aktif->num_rows > 0) { ?>
            <div class="active-job-card">
                <table>
                    <thead>
                        <tr>
                            <th width="20%">Info Order</th>
                            <th width="30%">Pelanggan & Lokasi</th>
                            <th width="20%">Status</th>
                            <th width="30%">Aksi Anda</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($job = $q_aktif->fetch_assoc()) { ?>
                            <tr style="background-color: #fffbf2;"> 
                                <td>
                                    <strong style="color:#007bff;"><?php echo $job['nomor_order']; ?></strong><br>
                                    <small><?php echo date('d M Y, H:i', strtotime($job['tanggal_layanan'])); ?></small>
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($job['nama_lengkap']); ?></strong><br>
                                    <small><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($job['alamat_layanan']); ?></small>
                                </td>
                                <td>
                                    <span style="background:white; border:1px solid #ccc; padding:4px 10px; border-radius:20px; font-size:0.85rem; font-weight:bold;">
                                        <?php echo $job['status']; ?>
                                    </span>
                                </td>
                                <td>
                                    <form action="update_status.php" method="POST">
                                        <input type="hidden" name="id_pesanan" value="<?php echo $job['id_pesanan']; ?>">
                                        <input type="hidden" name="status_sekarang" value="<?php echo $job['status']; ?>">
                                        
                                        <?php if ($job['status'] == 'Dikonfirmasi') { ?>
                                            <button type="submit" class="btn-action btn-go">
                                                <i class="fas fa-motorcycle"></i> Mulai Berangkat
                                            </button>
                                        <?php } elseif ($job['status'] == 'Menuju Lokasi' || $job['status'] == 'Sedang Berangkat') { ?>
                                            <button type="submit" class="btn-action btn-arrive">
                                                <i class="fas fa-map-pin"></i> Tiba di Lokasi
                                            </button>
                                        <?php } elseif ($job['status'] == 'Tiba di Lokasi') { ?>
                                            <button type="submit" class="btn-action btn-work">
                                                <i class="fas fa-broom"></i> Mulai Kerjakan
                                            </button>
                                        <?php } elseif ($job['status'] == 'Sedang Dikerjakan') { ?>
                                            <button type="button" class="btn-action btn-done" onclick="konfirmasiSelesai(this)">
                                                <i class="fas fa-check-circle"></i> Selesai Pekerjaan
                                            </button>
                                        <?php } ?>
                                    </form>

                                    <a href="chat_pegawai.php?order=<?php echo $job['nomor_order']; ?>" class="btn-chat">
                                        <i class="far fa-comment-dots"></i> Hubungi Pelanggan
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } else { ?>
            <div style="background:white; padding:40px; text-align:center; border-radius:15px; margin-bottom:40px; box-shadow:0 4px 10px rgba(0,0,0,0.02);">
                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="80" style="opacity:0.5; margin-bottom:10px;">
                <p style="color:#888;">Tidak ada pekerjaan aktif. Tunggu Admin menugaskan Anda.</p>
            </div>
        <?php } ?>

        <div class="section-header">
            <div class="section-title">Riwayat & Ulasan Terakhir</div>
        </div>
        <div style="background:white; border-radius:15px; overflow:hidden; box-shadow:0 5px 15px rgba(0,0,0,0.03);">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Layanan</th>
                        <th>Rating User</th>
                        <th>Komentar</th>
                        <th>Aksi</th> </tr>
                </thead>
                <tbody>
                    <?php if ($q_history->num_rows > 0) {
                        while ($hist = $q_history->fetch_assoc()) { 
                            $stars = "";
                            $r = $hist['rating'];
                            for($i=1; $i<=5; $i++) {
                                $stars .= ($i <= $r) ? "<i class='fas fa-star star-gold'></i>" : "<i class='fas fa-star star-gray'></i>";
                            }
                            
                            // Data JSON untuk Modal
                            $detail_data = json_encode([
                                'no_order' => $hist['nomor_order'],
                                'pelanggan' => $hist['nama_lengkap'],
                                'tanggal' => date('d F Y, H:i', strtotime($hist['tanggal_layanan'])),
                                'layanan' => $hist['nama_layanan'],
                                'alamat' => $hist['alamat_layanan'],
                                'catatan' => $hist['catatan_tambahan'] ?? '-',
                                'total' => number_format($hist['total_bayar'], 0, ',', '.')
                            ]);
                    ?>
                        <tr>
                            <td><?php echo date('d/m/Y', strtotime($hist['tanggal_layanan'])); ?></td>
                            <td><strong><?php echo htmlspecialchars($hist['nama_lengkap']); ?></strong></td>
                            <td><?php echo htmlspecialchars($hist['nama_layanan']); ?></td>
                            <td><?php echo $r ? $stars : '<span style="color:#ccc; font-size:0.8rem;">Belum dinilai</span>'; ?></td>
                            <td>
                                <?php if($hist['komentar']) { ?>
                                    <div class="review-text">"<?php echo htmlspecialchars($hist['komentar']); ?>"</div>
                                <?php } else { echo "-"; } ?>
                            </td>
                            <td>
                                <button class="btn-detail" onclick='openDetail(<?php echo $detail_data; ?>)'>
                                    <i class="fas fa-eye"></i> Detail
                                </button>
                            </td>
                        </tr>
                    <?php } } else { ?>
                        <tr><td colspan="6" style="text-align:center; padding:30px; color:#999;">Belum ada riwayat pekerjaan.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="modalDetail" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Detail Pekerjaan</h3>
                <span class="close-btn" onclick="closeDetail()">&times;</span>
            </div>
            
            <div class="detail-item">
                <span class="detail-label">Nomor Order</span>
                <span class="detail-value" id="detNoOrder" style="font-family:monospace; color:#007bff;"></span>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div class="detail-item">
                    <span class="detail-label">Pelanggan</span>
                    <span class="detail-value" id="detPelanggan"></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Waktu Layanan</span>
                    <span class="detail-value" id="detTanggal"></span>
                </div>
            </div>

            <div class="detail-item">
                <span class="detail-label">Jenis Layanan</span>
                <span class="detail-value" id="detLayanan" style="font-weight:bold;"></span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Alamat Pengerjaan</span>
                <div class="detail-address" id="detAlamat"></div>
            </div>

            <div class="detail-item">
                <span class="detail-label">Catatan Pelanggan</span>
                <span class="detail-value" id="detCatatan" style="font-style:italic; color:#666;"></span>
            </div>

            <div class="detail-item" style="border-top:1px dashed #ddd; padding-top:10px; margin-top:10px;">
                <span class="detail-label">Total Pendapatan Order</span>
                <span class="detail-value" style="font-size:1.1rem; color:#28a745;">Rp <span id="detTotal"></span></span>
            </div>
        </div>
    </div>

    <script>
        // Fungsi Buka Modal Detail
        function openDetail(data) {
            document.getElementById('detNoOrder').innerText = data.no_order;
            document.getElementById('detPelanggan').innerText = data.pelanggan;
            document.getElementById('detTanggal').innerText = data.tanggal;
            document.getElementById('detLayanan').innerText = data.layanan;
            document.getElementById('detAlamat').innerText = data.alamat;
            document.getElementById('detCatatan').innerText = data.catatan;
            document.getElementById('detTotal').innerText = data.total;
            
            document.getElementById('modalDetail').style.display = 'flex';
        }

        function closeDetail() {
            document.getElementById('modalDetail').style.display = 'none';
        }

        // Tutup modal jika klik luar
        window.onclick = function(event) {
            let modal = document.getElementById('modalDetail');
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }

        // Fungsi Konfirmasi Selesai
        function konfirmasiSelesai(btn) {
            Swal.fire({
                title: 'Selesaikan Pekerjaan?',
                text: "Pastikan semua tugas sudah beres dan bersih!",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745', 
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Selesai!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    btn.closest('form').submit();
                }
            })
        }

        // Cek Pesan Sukses
        const urlParams = new URLSearchParams(window.location.search);
        const msg = urlParams.get('msg');

        if (msg === 'status_updated' || msg === 'updated') {
            Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Status pekerjaan berhasil diperbarui.', timer: 2000, showConfirmButton: false });
            window.history.replaceState(null, null, window.location.pathname);
        } else if (msg === 'no_change') {
            Swal.fire({ icon: 'info', title: 'Info', text: 'Status tidak berubah atau sudah selesai.' });
            window.history.replaceState(null, null, window.location.pathname);
        }
    </script>
</body>
</html>