<?php
session_start();
include_once('config/database.php');

if(isset($_GET['order_id']) && isset($_GET['status'])) {
    $order_id = $_GET['order_id'];
    $status = $_GET['status'];

    if($status == 'success') {
        // Update database jadi 'Menunggu Konfirmasi' atau 'Lunas'
        // Ingat, order_id di Midtrans adalah nomor_order di DB
        $query = "UPDATE pesanan SET status = 'Menunggu Konfirmasi' WHERE nomor_order = '$order_id'";
        
        if($conn->query($query)) {
            // --- BAGIAN INI YANG DIUPDATE ---
            // Kita outputkan HTML + Script SweetAlert
            echo "
            <!DOCTYPE html>
            <html lang='id'>
            <head>
                <meta charset='UTF-8'>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <title>Pembayaran Berhasil</title>
                <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                <style>body { font-family: sans-serif; background-color: #f4f4f4; }</style>
            </head>
            <body>
                <script>
                    Swal.fire({
                        title: 'Pembayaran Berhasil!',
                        text: 'Terima kasih, pembayaran Anda telah kami terima.',
                        icon: 'success',
                        confirmButtonText: 'Lanjut ke Tracking',
                        confirmButtonColor: '#3085d6', // Bisa diganti sesuai warna tema website
                        allowOutsideClick: false // User harus klik tombol OK
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = 'tracking.php';
                        }
                    });
                </script>
            </body>
            </html>
            ";
            // --- AKHIR BAGIAN UPDATE ---
        } else {
            echo "Gagal update database: " . $conn->error;
        }
    }
} else {
    header("Location: index.php");
}
?>