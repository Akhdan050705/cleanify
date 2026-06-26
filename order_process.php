<?php
session_start();
include_once('config/database.php');
include_once('config/midtrans_config.php'); 

use Midtrans\Snap;

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    try {
        // 1. PROSES USER & ALAMAT
        $id_user = 0;
        if(isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true) {
            $id_user = $_SESSION['user_id'];
        } else {
            $nama = $_POST['nama_lengkap'];
            $hp = $_POST['nomor_hp'];
            $check_user = $conn->query("SELECT id_user FROM users WHERE nomor_hp = '$hp'");
            if ($check_user && $check_user->num_rows > 0) {
                $user = $check_user->fetch_assoc();
                $id_user = $user['id_user'];
            } else {
                $conn->query("INSERT INTO users (nama_lengkap, nomor_hp) VALUES ('$nama', '$hp')");
                $id_user = $conn->insert_id;
            }
        }

        $alamat = $_POST['alamat'];
        $tipe_bangunan = $_POST['tipe_bangunan'];
        $catatan = isset($_POST['catatan']) ? $conn->real_escape_string($_POST['catatan']) : '-';
        
        if(isset($_POST['simpan_alamat']) && isset($_SESSION['user_logged_in'])) {
            $label = $_POST['label_alamat'];
            $conn->query("INSERT INTO user_addresses (id_user, label_alamat, alamat_lengkap, tipe_bangunan) VALUES ('$id_user', '$label', '$alamat', '$tipe_bangunan')");
        }

        // 2. SIMPAN KE DATABASE & SIAPKAN MIDTRANS
        if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) {
            
            $base_order_id = "TRX-" . time() . rand(100,999); 
            
            // Variabel Penampung Total
            $subtotal_layanan = 0;
            $item_details = []; 

            // Prepare Statement
            $stmt = $conn->prepare("INSERT INTO pesanan (nomor_order, id_user, id_layanan, id_pegawai, durasi_jam, tanggal_layanan, alamat_layanan, total_bayar, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Pending')");
            
            // --- A. LOOPING ITEM UTAMA (LAYANAN) ---
            foreach($_SESSION['cart'] as $item) {
                $nama_layanan = $item['nama']; 
                $q_lay = $conn->query("SELECT id_layanan FROM layanan WHERE nama_layanan LIKE '%$nama_layanan%' LIMIT 1");
                $id_layanan = ($q_lay && $q_lay->num_rows > 0) ? $q_lay->fetch_assoc()['id_layanan'] : 1; 

                $id_pegawai = $item['id_pegawai'];
                if(empty($id_pegawai) || $id_pegawai == 0) {
                    $q_random_pegawai = $conn->query("SELECT id_pegawai FROM pegawai ORDER BY RAND() LIMIT 1");
                    if($q_random_pegawai && $q_random_pegawai->num_rows > 0) {
                        $dt_pgw = $q_random_pegawai->fetch_assoc();
                        $id_pegawai = $dt_pgw['id_pegawai'];
                    }
                }

                $durasi = $item['durasi'];
                $tgl = $item['tanggal']; 
                $jam = $item['jam'];     
                $jadwal_fix = $tgl . ' ' . $jam . ':00'; 
                $alamat_full = $alamat . " (" . $tipe_bangunan . ") - Catatan: " . $catatan;
                
                // Harga per item
                $total_harga_item = $item['total_price'];
                $subtotal_layanan += $total_harga_item; // Tambahkan ke Subtotal

                // Masukkan ke Array Midtrans
                $item_details[] = [
                    'id' => $id_layanan . '-' . rand(100,999),
                    'price' => $item['base_price'],
                    'quantity' => $durasi,
                    'name' => substr($nama_layanan, 0, 49)
                ];

                // Simpan ke DB (Hanya harga layanan, biaya tambahan dihitung di frontend/tracking)
                $stmt->bind_param("siiiissd", $base_order_id, $id_user, $id_layanan, $id_pegawai, $durasi, $jadwal_fix, $alamat_full, $total_harga_item);
                $stmt->execute();
                
                $conn->query("UPDATE pegawai SET status = 'Sibuk' WHERE id_pegawai = '$id_pegawai'");
            }
            $stmt->close();

            // --- B. HITUNG BIAYA TAMBAHAN (Sesuai Logic Frontend) ---
            $ongkir = 20000;
            $app_fee = $subtotal_layanan * 0.10; // 10%
            $admin_fee = $subtotal_layanan * 0.05; // 5%

            // Masukkan Biaya Tambahan ke Item Details Midtrans
            $item_details[] = [
                'id' => 'ONGKIR', 
                'price' => $ongkir, 
                'quantity' => 1, 
                'name' => 'Ongkos Kirim'
            ];
            
            $item_details[] = [
                'id' => 'APP-FEE', 
                'price' => $app_fee, 
                'quantity' => 1, 
                'name' => 'Biaya Aplikasi (10%)'
            ];

            $item_details[] = [
                'id' => 'ADMIN-FEE', 
                'price' => $admin_fee, 
                'quantity' => 1, 
                'name' => 'Biaya Admin (5%)'
            ];

            // Hitung Grand Total untuk Midtrans
            $grand_total_transaksi = $subtotal_layanan + $ongkir + $app_fee + $admin_fee;

            // 3. REQUEST SNAP TOKEN
            $transaction_details = [
                'order_id' => $base_order_id,
                'gross_amount' => $grand_total_transaksi, // Total harus 77.500
            ];

            $customer_details = [
                'first_name' => isset($_POST['nama_lengkap']) ? $_POST['nama_lengkap'] : 'Guest',
                'phone' => isset($_POST['nomor_hp']) ? $_POST['nomor_hp'] : '',
            ];

            $params = [
                'transaction_details' => $transaction_details,
                'item_details' => $item_details,
                'customer_details' => $customer_details
            ];

            try {
                $snapToken = Snap::getSnapToken($params);
                
                // UPDATE TOKEN KE DATABASE
                $update_token = $conn->prepare("UPDATE pesanan SET snap_token = ? WHERE nomor_order = ?");
                $update_token->bind_param("ss", $snapToken, $base_order_id);
                $update_token->execute();
                $update_token->close();

                unset($_SESSION['cart']);

                header("Location: payment.php?order_id=$base_order_id&token=$snapToken");
                exit();

            } catch (Exception $e) {
                echo "Gagal koneksi Midtrans: " . $e->getMessage();
            }

        } else {
            throw new Exception("Keranjang kosong.");
        }

    } catch (Exception $e) {
        echo "<h2 style='color:red;'>Error: " . $e->getMessage() . "</h2>";
        echo "<br><a href='order.php'>Kembali</a>";
    }

    $conn->close();
}
?>