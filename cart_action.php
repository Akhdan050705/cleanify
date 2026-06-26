<?php
session_start();
include_once('config/database.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $action = $_POST['action'];

    // --- 1. INISIALISASI VARIABEL (Agar bisa dipakai validasi) ---
    $id_pegawai = isset($_POST['id_pegawai']) ? $_POST['id_pegawai'] : '';
    $tanggal = isset($_POST['tanggal']) ? $_POST['tanggal'] : '';
    $durasi = (isset($_POST['durasi']) && $_POST['durasi'] > 0) ? intval($_POST['durasi']) : 1;

    // FIX BUG JAM: Cek apakah dikirim sebagai satu string 'jam' (dari order.php) atau terpisah (dari services.php)
    if (isset($_POST['jam'])) {
        $jam = $_POST['jam']; // Format "08:00"
    } else {
        $jam_h = isset($_POST['jam_h']) ? $_POST['jam_h'] : '00';
        $jam_m = isset($_POST['jam_m']) ? $_POST['jam_m'] : '00';
        $jam = $jam_h . ':' . $jam_m;
    }

    // ============================================================
    // MULAI: VALIDASI KETERSEDIAAN (BENTROK & LIBUR)
    // ============================================================
    if (!empty($id_pegawai)) {
        
        // --- CEK 1: APAKAH PEGAWAI SEDANG CUTI/LIBUR? ---
        $q_libur = "SELECT keterangan FROM pegawai_libur 
                    WHERE id_pegawai = '$id_pegawai' 
                    AND '$tanggal' BETWEEN tanggal_mulai AND tanggal_selesai";
        
        $res_libur = $conn->query($q_libur);
        
        if ($res_libur && $res_libur->num_rows > 0) {
            $data_libur = $res_libur->fetch_assoc();
            $alasan = $data_libur['keterangan'];
            
            // Tampilan SweetAlert jika Cuti
            ?>
            <!DOCTYPE html>
            <html lang="id">
            <head>
                <meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                <style>body { font-family: sans-serif; background: #f8f9fa; }</style>
            </head>
            <body>
                <script>
                    Swal.fire({
                        icon: 'info',
                        title: 'Pegawai Tidak Tersedia',
                        text: 'Maaf, pegawai yang Anda pilih sedang tidak bisa bekerja pada tanggal tersebut dikarenakan: "<?php echo $alasan; ?>". Silakan pilih pegawai lain.',
                        confirmButtonText: 'Pilih Pegawai Lain',
                        confirmButtonColor: '#007BFF',
                        allowOutsideClick: false
                    }).then((result) => {
                        if (result.isConfirmed) { window.history.back(); }
                    });
                </script>
            </body>
            </html>
            <?php
            exit; // Stop proses
        }

        // --- CEK 2: APAKAH JADWAL BENTROK? ---
        $waktu_request = $tanggal . ' ' . $jam . ':00'; 
        $query_cek_bentrok = "SELECT tanggal_layanan, durasi_jam FROM pesanan 
                              WHERE id_pegawai = '$id_pegawai' 
                              AND status != 'Dibatalkan'
                              AND (
                                  '$waktu_request' < DATE_ADD(tanggal_layanan, INTERVAL durasi_jam HOUR)
                                  AND 
                                  DATE_ADD('$waktu_request', INTERVAL $durasi HOUR) > tanggal_layanan
                              )";

        $hasil_cek = $conn->query($query_cek_bentrok);

        if ($hasil_cek && $hasil_cek->num_rows > 0) {
            $data_conflict = $hasil_cek->fetch_assoc();
            $start_db = $data_conflict['tanggal_layanan'];
            $durasi_db = $data_conflict['durasi_jam'];
            $jam_beres = date('H:i', strtotime("+$durasi_db hours", strtotime($start_db)));

            ?>
            <!DOCTYPE html>
            <html lang="id">
            <head>
                <meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                <style>body { font-family: sans-serif; background: #f8f9fa; }</style>
            </head>
            <body>
                <script>
                    Swal.fire({
                        icon: 'warning',
                        title: 'Pegawai Sedang Sibuk',
                        html: 'Pegawai ini sedang melayani pelanggan lain dan baru akan selesai pukul <b><?php echo $jam_beres; ?></b>.<br><br>Silakan pilih jam setelah pukul <b><?php echo $jam_beres; ?></b>.',
                        confirmButtonText: 'Pilih Jam Lain',
                        confirmButtonColor: '#007BFF',
                        allowOutsideClick: false
                    }).then((result) => {
                        if (result.isConfirmed) { window.history.back(); }
                    });
                </script>
            </body>
            </html>
            <?php
            exit; 
        }
    }
    // ============================================================
    // SELESAI VALIDASI
    // ============================================================

    // Ambil Nama Teknisi (Dipakai untuk Add maupun Update)
    $tech_name = 'Dipilihkan Admin'; // Default
    if(!empty($id_pegawai)) {
        $q_tech = $conn->query("SELECT nama_pegawai FROM pegawai WHERE id_pegawai = '$id_pegawai'");
        if ($q_tech && $q_tech->num_rows > 0) {
            $tech_name = $q_tech->fetch_assoc()['nama_pegawai'];
        }
    }

    // --- LOGIKA UPDATE (DIPERBAIKI) ---
    if ($action == 'update') {
        // Fix: order.php kirim 'index', bukan 'cart_index'
        $index = $_POST['index']; 
        
        if (isset($_SESSION['cart'][$index])) {
            // Update hanya data yang boleh diubah, biarkan nama layanan dll tetap sama
            $_SESSION['cart'][$index]['id_pegawai'] = $id_pegawai;
            $_SESSION['cart'][$index]['nama_pegawai'] = $tech_name;
            $_SESSION['cart'][$index]['durasi'] = $durasi;
            $_SESSION['cart'][$index]['tanggal'] = $tanggal;
            $_SESSION['cart'][$index]['jam'] = $jam;
            
            // Hitung Ulang Total Price
            // Kita ambil base_price yg sudah ada di session (lebih aman) atau dari POST
            $base = $_SESSION['cart'][$index]['base_price'];
            $_SESSION['cart'][$index]['total_price'] = $base * $durasi;
        }
    } 
    
    // --- LOGIKA ADD (DIPERTAHANKAN UTUH) ---
    elseif ($action == 'add') {
        $service_id = $_POST['service_id'];
        $service_name = $_POST['service_name'];
        
        $base_price = (isset($_POST['base_price']) && $_POST['base_price'] > 0) ? intval($_POST['base_price']) : 0;
        if ($base_price == 0 && !empty($service_id)) {
            $q_cek = $conn->query("SELECT harga FROM layanan WHERE id_layanan = '$service_id'");
            if ($q_cek && $q_cek->num_rows > 0) {
                $data_db = $q_cek->fetch_assoc();
                $base_price = intval($data_db['harga']);
            }
        }
        
        $unit_type = isset($_POST['unit_type']) ? $_POST['unit_type'] : 'jam';
        $total_price = $base_price * $durasi;

        $item = [
            'id' => $service_id,
            'nama' => $service_name,
            'base_price' => $base_price,
            'unit_type' => $unit_type,
            'id_pegawai' => $id_pegawai,
            'nama_pegawai' => $tech_name,
            'durasi' => $durasi,
            'tanggal' => $tanggal,
            'jam' => $jam,
            'total_price' => $total_price
        ];

        if (!isset($_SESSION['cart'])) { $_SESSION['cart'] = []; }
        $_SESSION['cart'][] = $item;
    }

    header("Location: order.php");
    exit;
}

// LOGIKA DELETE (DIPERTAHANKAN)
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $index = $_GET['index'];
    if (isset($_SESSION['cart'][$index])) {
        unset($_SESSION['cart'][$index]);
        $_SESSION['cart'] = array_values($_SESSION['cart']); 
    }
    header("Location: order.php");
    exit;
}
?>