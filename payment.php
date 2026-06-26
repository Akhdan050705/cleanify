<?php
session_start();
// Pastikan CLIENT KEY Midtrans kamu diisi di bawah
$clientKey = 'Mid-client-d6E9Qz0gCbSMbtCV'; // GANTI DENGAN CLIENT KEY KAMU
$snapToken = $_GET['token'];
$orderId = $_GET['order_id'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - Cleanify</title>
    <script type="text/javascript"
            src="https://app.sandbox.midtrans.com/snap/snap.js"
            data-client-key="<?php echo $clientKey; ?>"></script>
    
    <style>
        body { font-family: sans-serif; background: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); text-align: center; max-width: 400px; width: 100%; }
        .btn-pay { background: #007BFF; color: white; border: none; padding: 15px 30px; border-radius: 50px; font-size: 18px; font-weight: bold; cursor: pointer; margin-top: 20px; width: 100%; }
        .btn-pay:hover { background: #0056b3; }
        h2 { color: #333; }
        p { color: #666; }
    </style>
</head>
<body>

    <div class="card">
        <h2 style="margin-top:0;">Selesaikan Pembayaran</h2>
        <p>Order ID: <strong><?php echo $orderId; ?></strong></p>
        <p>Silakan selesaikan pembayaran Anda sekarang.</p>
        
        <button id="pay-button" class="btn-pay">Bayar Sekarang</button>
        
        <br><br>
        <a href="tracking.php" style="color: #999; text-decoration: none; font-size: 14px;">Bayar Nanti (Masuk ke Riwayat)</a>
    </div>

    <script type="text/javascript">
        var payButton = document.getElementById('pay-button');
        
        // Trigger Snap Popup saat tombol ditekan
        payButton.addEventListener('click', function () {
            window.snap.pay('<?php echo $snapToken; ?>', {
                onSuccess: function(result){
                    // Jika sukses, arahkan ke halaman finish
                    window.location.href = "finish_payment.php?status=success&order_id=<?php echo $orderId; ?>";
                },
                onPending: function(result){
                    // Jika pending (misal tutup popup), arahkan ke tracking
                    alert("Menunggu pembayaran!");
                    window.location.href = "tracking.php";
                },
                onError: function(result){
                    alert("Pembayaran gagal!");
                    window.location.href = "tracking.php";
                },
                onClose: function(){
                    alert('Anda menutup popup tanpa menyelesaikan pembayaran');
                }
            });
        });

        // Opsi: Otomatis klik tombol saat halaman dimuat (Auto Popup)
        // setTimeout(function(){ payButton.click(); }, 1000); 
    </script>
</body>
</html>