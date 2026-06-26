<?php
session_start();
include_once('../config/database.php');

// 1. CEK SESSION (Support session lama & baru)
if (!isset($_SESSION['id_pegawai']) && !isset($_SESSION['pegawai_logged_in'])) {
    header("Location: ../login_pegawai.php");
    exit;
}

// Ambil ID Pegawai yang sedang login untuk keperluan update status 'Tersedia' nanti
$id_pegawai_login = isset($_SESSION['id_pegawai']) ? $_SESSION['id_pegawai'] : (isset($_SESSION['id_pegawai_login']) ? $_SESSION['id_pegawai_login'] : null);

// 2. TANGKAP DATA
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_pesanan'])) {
    
    $id_pesanan = $_POST['id_pesanan']; // ID Primary Key pesanan
    
    // Cek input status dari form dashboard
    $status_sekarang = '';
    if (isset($_POST['status_sekarang'])) {
        $status_sekarang = $_POST['status_sekarang'];
    } elseif (isset($_POST['current_status'])) {
        $status_sekarang = $_POST['current_status'];
    }

    // 3. LOGIKA PERUBAHAN STATUS BERTAHAP (FLOW)
    $next_status = '';

    switch ($status_sekarang) {
        case 'Dikonfirmasi':
            $next_status = 'Menuju Lokasi'; // (Sinkron dengan Tracking User)
            break;
        case 'Menuju Lokasi':
        case 'Sedang Berangkat': // Handle jika ada data lama
            $next_status = 'Tiba di Lokasi';
            break;
        case 'Tiba di Lokasi':
            $next_status = 'Sedang Dikerjakan';
            break;
        case 'Sedang Dikerjakan':
            $next_status = 'Selesai';
            break;
        default:
            // Jika status tidak dikenali, kembalikan tanpa error
            header("Location: dashboard.php?msg=no_change");
            exit;
    }

    // 4. EKSEKUSI UPDATE KE DATABASE
    if ($next_status != '') {
        // Update status pesanan berdasarkan ID Pesanan
        $stmt = $conn->prepare("UPDATE pesanan SET status = ? WHERE id_pesanan = ?");
        $stmt->bind_param("si", $next_status, $id_pesanan);
        
        if ($stmt->execute()) {
            
            // KHUSUS JIKA STATUS 'SELESAI'
            // Ubah status pegawai kembali menjadi 'Tersedia'
            if ($next_status == 'Selesai' && $id_pegawai_login) {
                $stmt_pgw = $conn->prepare("UPDATE pegawai SET status = 'Tersedia' WHERE id_pegawai = ?");
                $stmt_pgw->bind_param("i", $id_pegawai_login);
                $stmt_pgw->execute();
            }

            header("Location: dashboard.php?msg=updated");
            exit;
        } else {
            header("Location: dashboard.php?msg=error_db");
            exit;
        }
    } else {
        header("Location: dashboard.php?msg=no_change");
        exit;
    }
} else {
    // Jika akses langsung tanpa POST
    header("Location: dashboard.php");
    exit;
}
?>