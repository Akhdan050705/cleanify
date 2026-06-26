<?php 
// 1. Panggil penjaga halaman & koneksi
include_once('includes/auth_check.php');
include_once('../config/database.php');

$halaman_aktif = 'pesanan'; 

// 2. Ambil data (ORDER BY DESC agar yang baru dipaling atas)
$query = "SELECT 
            p.id_pesanan,
            p.nomor_order, 
            u.nama_lengkap AS nama_customer, 
            s.nama_layanan, 
            p.durasi_jam,
            p.status,
            p.total_bayar,
            p.tanggal_layanan
        FROM pesanan AS p
        JOIN users AS u ON p.id_user = u.id_user
        JOIN layanan AS s ON p.id_layanan = s.id_layanan
        ORDER BY p.id_pesanan DESC"; 

$result = $conn->query($query);
?>

<?php include_once('includes/header.php'); ?>
<?php include_once('includes/sidebar.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* --- MODERN UI VARIABLES --- */
    :root {
        --primary-color: #4f46e5; /* Warna Biru Utama */
        --success-color: #10b981;
        --warning-color: #f59e0b;
        --danger-color: #ef4444;
        --text-dark: #1f2937;
        --text-gray: #6b7280;
        --bg-light: #f3f4f6;
        --card-bg: #ffffff;
    }

    .admin-content { 
        background-color: var(--bg-light); 
        min-height: 100vh; 
        padding: 30px; 
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Header Styling */
    .header-box {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }
    .content-header h1 { 
        color: var(--text-dark); 
        font-size: 1.75rem; 
        font-weight: 700;
        margin: 0;
    }

    /* Modern Card */
    .card-box { 
        background: var(--card-bg); 
        border-radius: 16px; 
        box-shadow: 0 4px 20px rgba(0,0,0,0.03); 
        padding: 0; 
        overflow: hidden; 
        border: 1px solid rgba(0,0,0,0.05);
    }
    
    /* Table Styling */
    .table-container { width: 100%; overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; white-space: nowrap; }
    
    /* --- UPDATE BAGIAN HEADER TABEL (BIRU TEKS PUTIH) --- */
    table thead {
        background-color: var(--primary-color); /* Background Biru */
        color: #ffffff; /* Warna Dasar Putih */
    }
    
    table th { 
        padding: 18px 24px;
        text-align: left;
        font-size: 0.8rem; /* Sedikit dibesarkan agar terbaca */
        font-weight: 700;
        color: #ffffff; /* PASTIKAN TEKS PUTIH */
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: none; /* Hilangkan border bawah di header */
    }

    table tbody tr {
        border-bottom: 1px solid #f3f4f6;
        transition: background-color 0.2s;
    }
    table tbody tr:hover { background-color: #f9fafb; }
    table tbody tr:last-child { border-bottom: none; }

    table td { 
        padding: 18px 24px; 
        vertical-align: middle; 
        color: var(--text-dark);
        font-size: 0.95rem;
    }

    /* Typography in Table */
    .order-id { 
        font-family: 'Courier New', monospace; 
        font-weight: 600; 
        color: var(--primary-color);
        background: #eef2ff;
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 0.85rem;
    }
    .customer-name { font-weight: 600; display: block; margin-bottom: 4px; }
    .service-info { font-size: 0.85rem; color: var(--text-gray); }
    .price-tag { font-weight: 700; color: var(--text-dark); }

    /* Badge Styles */
    .badge { 
        padding: 6px 12px; 
        border-radius: 50px; 
        font-size: 0.75rem; 
        font-weight: 700; 
        display: inline-flex; 
        align-items: center; 
        gap: 6px;
        text-transform: uppercase;
    }
    
    .badge-pending { background-color: #fffbeb; color: #b45309; border: 1px solid #fcd34d; }
    .badge-info { background-color: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
    .badge-success { background-color: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
    .badge-process { background-color: #f0f9ff; color: #0369a1; border: 1px solid #bae6fd; }
    .badge-danger { background-color: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }

    /* Action Buttons */
    .btn-group { display: flex; gap: 10px; }
    
    .btn-action {
        border: none;
        padding: 8px 16px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 0.85rem;
        font-weight: 600;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
    }

    .btn-accept { 
        background-color: var(--primary-color); 
        color: white; 
        box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.2);
    }
    .btn-accept:hover { background-color: #4338ca; transform: translateY(-2px); }
    
    .btn-accept:disabled {
        background-color: #d1d5db; 
        color: #9ca3af;
        cursor: not-allowed;
        box-shadow: none;
        transform: none !important;
    }

    .btn-reject { 
        background-color: white; 
        color: var(--danger-color); 
        border: 1px solid #fecaca;
    }
    .btn-reject:hover { background-color: #fef2f2; border-color: var(--danger-color); }

    .status-text { 
        font-size: 0.85rem; 
        font-weight: 500; 
        color: var(--text-gray); 
        display: flex; 
        align-items: center; 
        gap: 6px; 
    }
</style>

<main class="admin-content">
    <div class="header-box">
        <div class="content-header">
            <h1>Pesanan Masuk</h1>
        </div>
    </div>
    
    <div class="card-box">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th width="15%">No. Order</th>
                        <th width="20%">Pelanggan</th>
                        <th width="25%">Detail Layanan</th>
                        <th width="15%">Total (Full) & Status</th>
                        <th width="25%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
    <?php
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $status_db = $row['status'];
            $id_order = $row['nomor_order'];
            $id_pesanan_asli = $row['id_pesanan']; 
            
            // Hitung Grand Total
            $subtotal = $row['total_bayar']; 
            $ongkir = 20000;
            $app_fee = $subtotal * 0.10; 
            $admin_fee = $subtotal * 0.05; 
            $grand_total = $subtotal + $ongkir + $app_fee + $admin_fee;
            
            $harga_display = "Rp " . number_format($grand_total, 0, ',', '.');
            $tgl_layanan = date('d M Y, H:i', strtotime($row['tanggal_layanan']));
            
            // Logika Status
            $st_check = strtolower($status_db);
            $badge_class = "badge-info";
            $status_display = $status_db;
            $is_actionable = false;
            $payment_verified = true;

            if ($st_check == 'pending' || $st_check == 'menunggu pembayaran') {
                $status_display = "Belum Dibayar";
                $badge_class = "badge-pending";
                $is_actionable = true; 
                $payment_verified = false; // BYPASS tidak aktif
            } 
            elseif ($st_check == 'baru' || empty($status_db) || $st_check == 'menunggu konfirmasi') {
                $status_display = "Menunggu Konfirmasi";
                $badge_class = "badge-info";
                $is_actionable = true;
                $payment_verified = true;
            } 
            elseif ($st_check == 'dikonfirmasi') {
                $status_display = "Dikonfirmasi";
                $badge_class = "badge-success";
            } 
            elseif ($st_check == 'diproses' || $st_check == 'sedang dikerjakan') {
                $status_display = "Sedang Dikerjakan";
                $badge_class = "badge-process";
            } 
            elseif ($st_check == 'selesai') {
                $status_display = "Selesai";
                $badge_class = "badge-success";
            } 
            elseif ($st_check == 'batal' || $st_check == 'dibatalkan') {
                $status_display = "Dibatalkan";
                $badge_class = "badge-danger";
            }

            echo "<tr>";
            
            // 1. No Order
            echo "<td><span class='order-id'>#" . htmlspecialchars($id_order) . "</span></td>";
            
            // 2. Pelanggan
            echo "<td>";
            echo "<span class='customer-name'>" . htmlspecialchars($row['nama_customer']) . "</span>";
            echo "<span class='service-info'><i class='far fa-clock'></i> $tgl_layanan</span>";
            echo "</td>";
            
            // 3. Detail
            echo "<td>";
            echo "<strong style='color:var(--primary-color)'>" . htmlspecialchars($row['nama_layanan']) . "</strong>";
            echo "<div class='service-info'>Durasi: " . $row['durasi_jam'] . " Jam</div>";
            echo "</td>";

            // 4. Total & Status
            echo "<td>";
            echo "<div class='price-tag'>$harga_display</div>"; 
            echo "<div style='margin-top:5px;'><span class='badge $badge_class'>" . htmlspecialchars($status_display) . "</span></div>";
            echo "</td>";
            
            // 5. Aksi
            echo "<td>";
            
            if ($is_actionable) {
                $form_id = "form-" . $id_pesanan_asli; 
                echo "<form id='$form_id' action='pesanan_status_update.php' method='POST' class='btn-group'>";
                echo "<input type='hidden' name='id_pesanan' value='" . $id_pesanan_asli . "'>";
                
                if ($payment_verified) {
                    echo "<button type='submit' name='status' value='Dikonfirmasi' class='btn-action btn-accept' title='Terima Pesanan'>";
                    echo "<i class='fas fa-check'></i> Konfirmasi";
                    echo "</button>";
                } else {
                    echo "<button type='button' disabled class='btn-action btn-accept' title='User belum melakukan pembayaran'>";
                    echo "<i class='fas fa-lock'></i> Belum Lunas";
                    echo "</button>";
                }

                echo "<button type='button' onclick=\"konfirmasiBatal('$form_id')\" class='btn-action btn-reject' title='Tolak Pesanan'>";
                echo "<i class='fas fa-times'></i> Tolak";
                echo "</button>";
                echo "</form>";
            } 
            elseif ($st_check == 'dikonfirmasi') {
                echo "<span class='status-text'><i class='fas fa-user-clock'></i> Menunggu Pegawai</span>";
            }
            elseif ($st_check == 'selesai') {
                echo "<span class='status-text' style='color:var(--success-color)'><i class='fas fa-check-circle'></i> Selesai</span>";
            }
            else {
                echo "<span class='status-text'>-</span>";
            }

            echo "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='5' style='text-align:center; padding:50px; color:#999;'>
                <i class='fas fa-inbox' style='font-size:3rem; margin-bottom:15px; opacity:0.5;'></i><br>
                Belum ada pesanan masuk hari ini.
              </td></tr>";
    }
    $conn->close();
    ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<script>
    function konfirmasiBatal(formId) {
        Swal.fire({
            title: 'Tolak Pesanan?',
            text: "Status akan berubah menjadi Dibatalkan.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444', 
            cancelButtonColor: '#6b7280',  
            confirmButtonText: 'Ya, Tolak',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.getElementById(formId);
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = 'status';
                hiddenInput.value = 'Batal';
                form.appendChild(hiddenInput);
                form.submit();
            }
        })
    }

    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('msg') === 'updated') {
        Swal.fire({
            icon: 'success',
            title: 'Status Berhasil Diperbarui',
            timer: 2000,
            showConfirmButton: false
        })
        window.history.replaceState(null, null, window.location.pathname);
    }
</script>

<?php // include_once('includes/footer.php'); ?>