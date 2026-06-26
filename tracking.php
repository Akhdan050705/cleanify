<?php
session_start();
include_once('config/database.php'); 
$halaman_aktif = 'tracking';

// Cek Login
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login untuk melihat riwayat pesanan.'); window.location='login.php';</script>";
    exit();
}

$user_id = $_SESSION['user_id'];

// --- LOGIKA BATAL PESANAN ---
if (isset($_GET['action']) && $_GET['action'] == 'batal' && isset($_GET['id'])) {
    $id_pesanan_batal = $_GET['id'];

    // Ambil data status
    $cek_query = "SELECT status, id_pegawai FROM pesanan WHERE id_pesanan = ? AND id_user = ?";
    $stmt_cek = $conn->prepare($cek_query);
    $stmt_cek->bind_param("ii", $id_pesanan_batal, $user_id);
    $stmt_cek->execute();
    $result_cek = $stmt_cek->get_result();
    $data_order = $result_cek->fetch_assoc();

    if ($data_order) {
        // Status yang diperbolehkan untuk batal
        $bisa_batal = ['Menunggu Konfirmasi', 'Baru', 'Pending', 'PENDING', 'Menunggu Pembayaran'];
        
        if (in_array($data_order['status'], $bisa_batal)) {
            $update_query = "UPDATE pesanan SET status = 'Dibatalkan' WHERE id_pesanan = ?";
            $stmt_update = $conn->prepare($update_query);
            $stmt_update->bind_param("i", $id_pesanan_batal);
            
            if ($stmt_update->execute()) {
                if(!empty($data_order['id_pegawai'])) {
                    $id_pgw = $data_order['id_pegawai'];
                    $conn->query("UPDATE pegawai SET status = 'Tersedia' WHERE id_pegawai = '$id_pgw'");
                }
                header("Location: tracking.php?msg=cancel_success");
                exit();
            } else {
                header("Location: tracking.php?msg=error_db");
                exit();
            }
        } else {
            header("Location: tracking.php?msg=cancel_invalid");
            exit();
        }
    } else {
        header("Location: tracking.php?msg=error_notfound");
        exit();
    }
}

// --- AMBIL DATA PESANAN ---
// Pastikan mengambil kolom 'snap_token'
$query = "
    SELECT p.*, l.nama_layanan, l.gambar, pg.nama_pegawai, u.rating, u.komentar
    FROM pesanan p
    JOIN layanan l ON p.id_layanan = l.id_layanan
    LEFT JOIN pegawai pg ON p.id_pegawai = pg.id_pegawai
    LEFT JOIN ulasan u ON p.nomor_order = u.nomor_order
    WHERE p.id_user = ? 
    ORDER BY p.id_pesanan DESC
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

include_once('includes/header.php');
?>

<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="SB-Mid-client-XXXXXXXXXXXXXXXX"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* Global Styles */
    body { background-color: #f8f9fa; font-family: 'Poppins', sans-serif; }
    
    .tracking-section { 
        padding: 60px 20px; 
        min-height: 80vh; 
        display: flex;
        justify-content: center; 
    }

    .container {
        width: 100%;
        max-width: 1200px; 
        margin: 0 auto;    
    }

    .tracking-header { text-align: center; margin-bottom: 40px; }
    .tracking-header h2 { font-size: 32px; font-weight: 800; color: #333; margin-bottom: 10px; }
    .tracking-header p { color: #777; font-size: 16px; }

    /* Card & Table Style */
    .table-card { 
        background: #ffffff; 
        border-radius: 20px; 
        box-shadow: 0 10px 30px rgba(0,0,0,0.05); 
        border: 1px solid #eaeaea; 
        overflow: hidden; 
        width: 100%; 
    }
    
    .custom-table { 
        width: 100%; 
        border-collapse: collapse; 
        table-layout: fixed; 
    }
    
    .custom-table th { 
        background-color: #fdfdfd; 
        color: #888; 
        font-size: 12px; 
        text-transform: uppercase; 
        letter-spacing: 1px; 
        font-weight: 600; 
        padding: 18px 20px; 
        text-align: left; 
        border-bottom: 1px solid #eee; 
        white-space: nowrap; 
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    .custom-table td { 
        padding: 18px 20px; 
        border-bottom: 1px solid #f5f5f5; 
        color: #333; 
        font-size: 14px; 
        vertical-align: middle; 
        word-wrap: break-word; 
        overflow-wrap: break-word;
    }
    
    .custom-table tbody tr:hover { background-color: #fafafa; }
    
    /* Status Badges */
    .status-badge { padding: 6px 12px; border-radius: 50px; font-size: 11px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; text-transform: uppercase; white-space: nowrap; }
    
    .status-waiting { background: #fff8e1; color: #f59e0b; } 
    .status-process { background: #e0f2fe; color: #0284c7; } 
    .status-done    { background: #dcfce7; color: #16a34a; } 
    .status-cancel  { background: #fee2e2; color: #dc2626; } 
    /* Style Khusus Pending */
    .status-pending { background: #fff3cd; color: #856404; border: 1px solid #ffeeba; }

    .pegawai-info { display: flex; align-items: center; gap: 10px; font-weight: 600; color: #555; }
    .pegawai-avatar { width: 32px; height: 32px; background: #eef2ff; color: #4f46e5; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 12px; flex-shrink: 0; }

    /* Action Buttons */
    .btn-action-group { display: flex; gap: 8px; justify-content: flex-end; align-items: center; flex-wrap: wrap; }
    
    .btn-rating, .btn-detail, .btn-cancel, .btn-view-review, .btn-chat-room {
        padding: 8px 14px; border-radius: 8px; font-size: 12px; font-weight: bold; 
        transition: 0.2s; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; border: none; cursor: pointer;
    }

    .btn-rating { background: #ffc107; color: #000; }
    .btn-detail { background: #1f2937; color: #fff; }
    .btn-cancel { background: #fff; color: #dc3545; border: 1px solid #dc3545; }
    .btn-view-review { background: #d1fae5; color: #059669; border: 1px solid #10b981; }
    .btn-chat-room { background: #3b82f6; color: #fff; }
    .btn-chat-room:hover { background: #2563eb; transform: translateY(-1px); }

    /* Modal Styling */
    .modal-overlay { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); z-index:9999; justify-content:center; align-items:center; backdrop-filter: blur(5px); }
    .modal-content { background: #ffffff; padding: 0; border-radius: 16px; width: 500px; max-width: 95%; position: relative; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); animation: slideUp 0.3s ease-out; overflow: hidden; }
    @keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
    .modal-header-new { background: #f9fafb; padding: 20px 25px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center; }
    .modal-body-new { padding: 25px; }
    .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px; }
    .info-item { display: flex; flex-direction: column; gap: 5px; }
    .address-box { background: #f0fdf4; border: 1px solid #dcfce7; padding: 15px; border-radius: 10px; margin-bottom: 25px; }
    .price-list { list-style: none; padding: 0; margin: 0; border: 1px solid #eee; border-radius: 10px; padding: 15px; }
    .price-item { display: flex; justify-content: space-between; font-size: 0.9rem; color: #555; margin-bottom: 8px; }
    .price-item.total { border-top: 2px dashed #eee; margin-top: 10px; padding-top: 10px; font-weight: 800; font-size: 1.1rem; color: #007bff; }
    
    .modal-footer { padding: 15px 25px; background: #f9fafb; text-align: right; border-top: 1px solid #eee; display: flex; justify-content: flex-end; gap: 10px; }
    .btn-close-modal { background: #e5e7eb; color: #374151; border: none; padding: 10px 20px; border-radius: 8px; font-weight: 600; cursor: pointer; transition: 0.2s; }
    
    /* Tombol Bayar di Modal */
    .btn-pay-now {
        background: linear-gradient(135deg, #28a745, #218838);
        color: white; border: none; padding: 10px 20px;
        border-radius: 8px; font-weight: 600; cursor: pointer;
        display: none; /* Default hidden */
        align-items: center; gap: 5px;
        box-shadow: 0 4px 6px rgba(40, 167, 69, 0.2);
    }
    .btn-pay-now:hover { transform: translateY(-1px); box-shadow: 0 6px 8px rgba(40, 167, 69, 0.3); }

    .star-rating { display: flex; justify-content: center; gap: 5px; direction: rtl; margin-bottom: 20px; }
    .star-rating label { font-size: 2rem; color: #e5e7eb; cursor: pointer; transition: 0.2s; }
    .star-rating label:hover, .star-rating label:hover ~ label, .star-rating input:checked ~ label { color: #fbbf24; }
    .star-rating input { display: none; }
    .custom-textarea { width: 100%; height: 100px; padding: 10px; border: 1px solid #ddd; border-radius: 8px; margin-bottom: 15px; resize: none; }
    .btn-submit-review { width: 100%; padding: 12px; background: #2563eb; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; }
</style>

<main class="tracking-section">
    <div class="container">
        <div class="tracking-header">
            <h2>Riwayat Pesanan</h2>
            <p>Pantau status layanan kebersihan Anda secara real-time.</p>
        </div>

        <?php if ($result->num_rows > 0) { ?>
            <div class="table-card">
                <div class="table-responsive">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th style="width: 15%;">No. Order</th>
                                <th style="width: 25%;">Layanan & Pegawai</th>
                                <th style="width: 20%;">Jadwal</th>
                                <th style="width: 15%;">Total</th>
                                <th style="width: 10%;">Status</th>
                                <th style="width: 15%; text-align:right;">Aksi</th> 
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()) { 
                                $st = $row['status']; // Status asli dari DB
                                $st_lower = strtolower($st); // Versi huruf kecil untuk pengecekan
                                
                                $nomor_order = $row['nomor_order']; 
                                $nama_pegawai = !empty($row['nama_pegawai']) ? $row['nama_pegawai'] : 'Belum dipilih';
                                
                                // AMBIL TOKEN SNAP
                                $snap_token = isset($row['snap_token']) ? $row['snap_token'] : '';

                                // Logic Badge Status (Case Insensitive)
                                $badge_class = 'status-waiting';
                                if ($st_lower == 'pending' || $st_lower == 'menunggu pembayaran') { $badge_class = 'status-pending'; } 
                                elseif ($st_lower == 'diproses' || $st_lower == 'sedang dikerjakan' || $st_lower == 'menuju lokasi') { $badge_class = 'status-process'; } 
                                elseif ($st_lower == 'selesai') { $badge_class = 'status-done'; } 
                                elseif ($st_lower == 'dibatalkan' || $st_lower == 'batal') { $badge_class = 'status-cancel'; } 
                                elseif ($st_lower == 'dikonfirmasi') { $badge_class = 'status-process'; }
                                
                                // Hitung Total
                                $subtotal_layanan = $row['total_bayar']; 
                                $ongkir_flat = 20000;
                                $app_fee = $subtotal_layanan * 0.10;
                                $admin_fee = $subtotal_layanan * 0.05;
                                $grand_total_real = $subtotal_layanan + $ongkir_flat + $app_fee + $admin_fee;
                                
                                // JSON Data Modal
                                $detail_data = json_encode([
                                    'no_order' => $nomor_order,
                                    'layanan' => $row['nama_layanan'],
                                    'pegawai' => $nama_pegawai,
                                    'alamat' => $row['alamat_layanan'],
                                    'durasi' => $row['durasi_jam'],
                                    'subtotal' => number_format($subtotal_layanan),
                                    'ongkir' => number_format($ongkir_flat),
                                    'app_fee' => number_format($app_fee),
                                    'admin_fee' => number_format($admin_fee),
                                    'total' => number_format($grand_total_real),
                                    'status' => $st,          // Kirim status asli
                                    'snap_token' => $snap_token // Kirim Token
                                ]);
                            ?>
                                <tr>
                                    <td><span style="font-family: monospace; font-weight: bold; color: #555;"><?php echo htmlspecialchars($nomor_order); ?></span></td>
                                    <td>
                                        <div style="font-weight: 700; color:#007BFF; margin-bottom:5px;"><?php echo htmlspecialchars($row['nama_layanan']); ?></div>
                                        <div class="pegawai-info">
                                            <div class="pegawai-avatar"><i class="fas fa-user"></i></div>
                                            <span><?php echo htmlspecialchars($nama_pegawai); ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <div style="font-size:12px; font-weight:600;"><i class="far fa-calendar-alt"></i> <?php echo date('d M Y, H:i', strtotime($row['tanggal_layanan'])); ?></div>
                                        <div style="font-size:11px; color:#888;">Durasi: <?php echo $row['durasi_jam']; ?> Jam</div>
                                    </td>
                                    <td><strong>Rp <?php echo number_format($grand_total_real, 0, ',', '.'); ?></strong></td>
                                    <td><span class="status-badge <?php echo $badge_class; ?>"><?php echo htmlspecialchars($st); ?></span></td>
                                    
                                    <td style="text-align: right;">
                                        <div class="btn-action-group">
                                            
                                            <?php 
                                            $status_aktif = ['diproses', 'menuju lokasi', 'sedang dikerjakan', 'tiba di lokasi', 'dikonfirmasi', 'sedang berangkat'];
                                            if (in_array($st_lower, $status_aktif)): 
                                            ?>
                                                <a href="chat_room.php?order=<?php echo $nomor_order; ?>" class="btn-chat-room">
                                                    <i class="fas fa-comments"></i> Chat
                                                </a>
                                            <?php endif; ?>

                                            <button class="btn-detail" onclick='bukaModalDetail(<?php echo $detail_data; ?>)'>
                                                <i class="fas fa-info-circle"></i> Detail
                                            </button>

                                            <?php if ($st_lower == 'selesai') : ?>
                                                <?php if ($row['rating']) : ?>
                                                    <button class="btn-view-review" onclick="lihatUlasan('<?php echo $row['rating']; ?>', '<?php echo htmlspecialchars($row['komentar'], ENT_QUOTES); ?>')"><i class="fas fa-check-circle"></i> Ulasan</button>
                                                <?php else : ?>
                                                    <button class="btn-rating" onclick="bukaModalUlasan('<?php echo $nomor_order; ?>')"><i class="fas fa-star"></i> Nilai</button>
                                                <?php endif; ?>
                                            
                                            <?php elseif (in_array($st_lower, ['menunggu konfirmasi', 'baru', 'pending', 'menunggu pembayaran'])) : ?>
                                                <a href="#" onclick="konfirmasiBatal('<?php echo $row['id_pesanan']; ?>')" class="btn-cancel">Batal</a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php } else { ?>
            <div style="text-align: center; padding: 60px; background: white; border-radius: 20px;">
                <h3 style="color: #333;">Belum ada pesanan</h3>
                <a href="service.php" class="btn btn-primary">Lihat Layanan</a>
            </div>
        <?php } ?>
    </div>
</main>

<div id="modalUlasan" class="modal-overlay">
    <div class="modal-content" style="padding: 30px;">
        <div class="close-btn-new" onclick="tutupModal('modalUlasan')" style="position:absolute; top:15px; right:15px;">&times;</div>
        <h3 style="text-align:center; margin-bottom:20px;">Beri Penilaian</h3>
        <form action="proses_ulasan.php" method="POST">
            <input type="hidden" name="nomor_order" id="inputOrderModal">
            <div class="star-rating">
                <input type="radio" id="s5" name="rating" value="5" required/><label for="s5">★</label>
                <input type="radio" id="s4" name="rating" value="4"/><label for="s4">★</label>
                <input type="radio" id="s3" name="rating" value="3"/><label for="s3">★</label>
                <input type="radio" id="s2" name="rating" value="2"/><label for="s2">★</label>
                <input type="radio" id="s1" name="rating" value="1"/><label for="s1">★</label>
            </div>
            <textarea name="komentar" class="custom-textarea" placeholder="Bagaimana pelayanan kami?"></textarea>
            <button type="submit" class="btn-submit-review">Kirim Ulasan</button>
        </form>
    </div>
</div>

<div id="modalDetail" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header-new">
            <div class="modal-title"><i class="fas fa-receipt"></i> Rincian Pesanan</div>
            <button class="close-btn-new" onclick="tutupModal('modalDetail')">&times;</button>
        </div>
        
        <div class="modal-body-new">
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">Nomor Order</span>
                    <span class="info-value" id="detNoOrder" style="font-family:monospace; color:#007bff;"></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Layanan</span>
                    <span class="info-value"><i class="fas fa-broom"></i> <span id="detLayanan"></span></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Pegawai</span>
                    <span class="info-value"><i class="fas fa-user-circle"></i> <span id="detPegawai"></span></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Durasi</span>
                    <span class="info-value"><i class="fas fa-clock"></i> <span id="detDurasi"></span> Jam</span>
                </div>
            </div>

            <div class="address-box">
                <div class="address-title"><i class="fas fa-map-marker-alt"></i> Lokasi Pengerjaan</div>
                <div class="address-text" id="detAlamat"></div>
            </div>

            <ul class="price-list">
                <li class="price-item"><span>Subtotal Layanan</span> <span>Rp <span id="detSubtotal"></span></span></li>
                <li class="price-item"><span>Ongkos Kirim</span> <span>Rp <span id="detOngkir"></span></span></li>
                <li class="price-item"><span>Biaya Aplikasi (10%)</span> <span>Rp <span id="detApp"></span></span></li>
                <li class="price-item"><span>Biaya Admin (5%)</span> <span>Rp <span id="detAdmin"></span></span></li>
                <li class="price-item total"><span>TOTAL BAYAR</span> <span>Rp <span id="detTotal"></span></span></li>
            </ul>
        </div>

        <div class="modal-footer">
            <button id="btnPayNow" class="btn-pay-now">
                <i class="fas fa-wallet"></i> Bayar Sekarang
            </button>
            <button class="btn-close-modal" onclick="tutupModal('modalDetail')">Tutup</button>
        </div>
    </div>
</div>

<script>
    function bukaModalUlasan(idOrder) {
        document.getElementById('inputOrderModal').value = idOrder;
        document.getElementById('modalUlasan').style.display = 'flex';
    }

    function bukaModalDetail(data) {
        // Debugging di Console (Tekan F12 di browser jika tombol tidak muncul)
        console.log("Detail Pesanan:", data);

        // Isi Data ke Modal
        document.getElementById('detNoOrder').innerText = data.no_order;
        document.getElementById('detLayanan').innerText = data.layanan;
        document.getElementById('detPegawai').innerText = data.pegawai;
        document.getElementById('detDurasi').innerText = data.durasi;
        document.getElementById('detAlamat').innerText = data.alamat;

        document.getElementById('detSubtotal').innerText = data.subtotal;
        document.getElementById('detOngkir').innerText = data.ongkir;
        document.getElementById('detApp').innerText = data.app_fee;
        document.getElementById('detAdmin').innerText = data.admin_fee;
        document.getElementById('detTotal').innerText = data.total;

        // --- LOGIKA TOMBOL BAYAR (DIPERBAIKI) ---
        var btnPay = document.getElementById('btnPayNow');
        
        // Ubah status ke huruf kecil semua untuk pengecekan
        var statusLower = data.status.toLowerCase();

        // Cek apakah status mengandung kata 'pending' ATAU 'menunggu pembayaran'
        // DAN pastikan snap_token ada (tidak null/kosong)
        if ((statusLower.includes('pending') || statusLower.includes('menunggu pembayaran')) && data.snap_token) {
            
            btnPay.style.display = 'flex'; // Munculkan tombol
            
            // Hapus event listener lama (penting agar tidak double click)
            var newBtn = btnPay.cloneNode(true);
            btnPay.parentNode.replaceChild(newBtn, btnPay);
            btnPay = newBtn; // Update referensi

            // Tambahkan event onclick baru
            btnPay.addEventListener('click', function() {
                if(typeof snap !== 'undefined') {
                    snap.pay(data.snap_token, {
                        onSuccess: function(result){ 
                            alert("Pembayaran Berhasil!");
                            window.location.reload(); 
                        },
                        onPending: function(result){ 
                            alert("Menunggu Pembayaran...");
                            window.location.reload(); 
                        },
                        onError: function(result){ 
                            alert("Pembayaran Gagal!"); 
                        },
                        onClose: function(){
                            alert('Anda menutup popup pembayaran tanpa menyelesaikan pembayaran');
                        }
                    });
                } else {
                    alert("Sistem pembayaran belum siap (Script Snap belum termuat).");
                }
            });

        } else {
            btnPay.style.display = 'none'; // Sembunyikan jika sudah lunas atau token kosong
        }

        document.getElementById('modalDetail').style.display = 'flex';
    }

    function tutupModal(id) { document.getElementById(id).style.display = 'none'; }
    
    function lihatUlasan(rating, komentar) {
        let stars = '⭐'.repeat(rating);
        Swal.fire({
            title: 'Ulasan Anda',
            html: `<div style="font-size:24px; margin-bottom:10px;">${stars}</div><p style="color:#555;">"${komentar || 'Tidak ada komentar'}"</p>`,
            confirmButtonColor: '#2563eb'
        });
    }

    function konfirmasiBatal(idPesanan) {
        Swal.fire({
            title: 'Batalkan Pesanan?', text: "Pesanan tidak dapat dikembalikan!", icon: 'warning',
            showCancelButton: true, confirmButtonColor: '#d33', cancelButtonColor: '#3085d6', confirmButtonText: 'Ya, Batalkan'
        }).then((result) => {
            if (result.isConfirmed) { window.location.href = `tracking.php?action=batal&id=${idPesanan}`; }
        })
    }

    const urlParams = new URLSearchParams(window.location.search);
    const msg = urlParams.get('msg');
    if (msg === 'review_success') Swal.fire({ icon: 'success', title: 'Terima Kasih!', text: 'Ulasan terkirim.' });
    if (msg === 'cancel_success') Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Pesanan dibatalkan.' });
    if (msg) window.history.replaceState(null, null, window.location.pathname);
</script>

<?php include_once('includes/footer.php'); ?>