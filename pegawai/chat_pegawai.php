<?php
session_start();
include_once('../config/database.php');

// 1. Cek Login & Parameter
if (!isset($_SESSION['id_pegawai']) && !isset($_SESSION['pegawai_logged_in'])) {
    header("Location: ../login_pegawai.php");
    exit();
}

if (!isset($_GET['order'])) {
    header("Location: dashboard.php");
    exit();
}

$nomor_order = $_GET['order'];

// 2. Ambil Data Header (Nama Pelanggan)
// Pastikan tabel users punya kolom 'nama_lengkap'. Jika error, cek nama kolomnya.
$stmt = $conn->prepare("
    SELECT u.nama_lengkap 
    FROM pesanan p
    JOIN users u ON p.id_user = u.id_user
    WHERE p.nomor_order = ?
");
$stmt->bind_param("s", $nomor_order);
$stmt->execute();
$header_data = $stmt->get_result()->fetch_assoc();
$nama_pelanggan = $header_data['nama_lengkap'] ?? 'Pelanggan';

// 3. Proses Kirim Pesan
if (isset($_POST['kirim_pesan'])) {
    $pesan_baru = trim($_POST['pesan']); // Ubah name input jadi 'pesan'
    if (!empty($pesan_baru)) {
        // PERBAIKAN: Menggunakan kolom 'pesan', bukan 'isi_pesan'
        // Sesuaikan 'waktu' jika nama kolom tanggal anda berbeda (misal: tanggal_jam)
        $stmt_send = $conn->prepare("INSERT INTO chat (nomor_order, pengirim, pesan) VALUES (?, 'pegawai', ?)");
        $stmt_send->bind_param("ss", $nomor_order, $pesan_baru);
        
        if ($stmt_send->execute()) {
            header("Location: chat_pegawai.php?order=" . $nomor_order);
            exit();
        } else {
            // Jika masih error, tampilkan pesan error SQL untuk debugging
            die("Error Database: " . $conn->error);
        }
    }
}

// 4. Ambil History Chat
// Pastikan nama tabel benar 'chat' dan kolom waktu bernama 'waktu' atau 'tanggal'
$stmt_chat = $conn->prepare("SELECT * FROM chat WHERE nomor_order = ? ORDER BY id_chat ASC"); 
// Note: Order by id_chat ASC lebih aman biar urutan sesuai input
$stmt_chat->bind_param("s", $nomor_order);
$stmt_chat->execute();
$result_chat = $stmt_chat->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat Pelanggan - <?php echo htmlspecialchars($nama_pelanggan); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* --- RESET & BASIC STYLE --- */
        body { margin: 0; padding: 0; font-family: 'Inter', sans-serif; background-color: #f0f2f5; height: 100vh; display: flex; flex-direction: column; overflow: hidden; }
        
        /* --- HEADER --- */
        .chat-header {
            background: #ffffff; padding: 15px 20px; display: flex; align-items: center; gap: 15px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05); z-index: 10;
        }
        .btn-back {
            text-decoration: none; color: #111827; background: #f3f4f6; width: 40px; height: 40px;
            border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: 0.2s;
        }
        .btn-back:hover { background: #e5e7eb; }
        .user-info h4 { margin: 0; font-size: 16px; color: #111827; font-weight: 600; }
        .user-info span { font-size: 12px; color: #10b981; font-weight: 500; }
        .user-avatar {
            width: 40px; height: 40px; background: linear-gradient(135deg, #6366f1, #3b82f6);
            color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-weight: bold; font-size: 18px;
        }

        /* --- CHAT AREA --- */
        .chat-box {
            flex: 1; padding: 20px; overflow-y: auto; display: flex; flex-direction: column; gap: 15px;
            background-color: #f8fafc; scroll-behavior: smooth;
        }
        .message-wrapper { max-width: 70%; display: flex; flex-direction: column; }
        .msg-left { align-self: flex-start; } 
        .msg-right { align-self: flex-end; align-items: flex-end; } 

        .bubble {
            padding: 12px 18px; border-radius: 18px; font-size: 15px; line-height: 1.5;
            position: relative; box-shadow: 0 2px 5px rgba(0,0,0,0.03); word-wrap: break-word;
        }
        /* User / Pelanggan (Putih) */
        .msg-left .bubble { background: #ffffff; color: #1f2937; border-bottom-left-radius: 4px; }
        /* Pegawai (Biru) */
        .msg-right .bubble { background: linear-gradient(135deg, #2563eb, #1d4ed8); color: white; border-bottom-right-radius: 4px; }

        .time { font-size: 11px; margin-top: 5px; color: #9ca3af; }
        .msg-right .time { text-align: right; }

        /* --- INPUT AREA --- */
        .chat-input-area { background: #ffffff; padding: 15px 20px; border-top: 1px solid #f0f0f0; }
        .input-form { display: flex; gap: 10px; background: #f9fafb; padding: 5px; border-radius: 50px; border: 1px solid #e5e7eb; }
        .input-form:focus-within { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1); }
        .text-input { flex: 1; border: none; background: transparent; padding: 12px 20px; font-family: inherit; font-size: 15px; outline: none; }
        .btn-send {
            background: #2563eb; color: white; border: none; width: 45px; height: 45px;
            border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: 0.2s;
        }
        .btn-send:hover { background: #1d4ed8; transform: scale(1.05); }
        
        /* Scrollbar */
        .chat-box::-webkit-scrollbar { width: 6px; }
        .chat-box::-webkit-scrollbar-track { background: transparent; }
        .chat-box::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 20px; }
    </style>
</head>
<body>

    <header class="chat-header">
        <a href="dashboard.php" class="btn-back"><i class="fas fa-arrow-left"></i></a>
        <div class="user-avatar"><?php echo strtoupper(substr($nama_pelanggan, 0, 1)); ?></div>
        <div class="user-info">
            <h4><?php echo htmlspecialchars($nama_pelanggan); ?></h4>
            <span>Pelanggan • #<?php echo htmlspecialchars($nomor_order); ?></span>
        </div>
    </header>

    <main class="chat-box" id="chatBox">
        <?php 
        if ($result_chat->num_rows > 0) {
            while ($chat = $result_chat->fetch_assoc()) {
                // Logic Pengirim: Jika di database tertulis 'pegawai', berarti itu chat kita (kanan)
                $is_me = (strtolower($chat['pengirim']) == 'pegawai'); 
                $class_wrapper = $is_me ? 'msg-right' : 'msg-left';
                
                // PERBAIKAN: Mengambil data dari kolom 'pesan'
                // Jika masih kosong, coba cek apakah nama kolomnya 'isi_pesan' atau 'message' di database
                $isi_text = isset($chat['pesan']) ? $chat['pesan'] : (isset($chat['isi_pesan']) ? $chat['isi_pesan'] : '-');
                
                // Cek kolom waktu (bisa 'waktu', 'tanggal', atau 'created_at')
                $waktu_chat = isset($chat['waktu']) ? $chat['waktu'] : (isset($chat['tanggal']) ? $chat['tanggal'] : date('Y-m-d H:i:s'));
        ?>
            <div class="message-wrapper <?php echo $class_wrapper; ?>">
                <div class="bubble">
                    <?php echo htmlspecialchars($isi_text); ?>
                </div>
                <div class="time">
                    <?php echo date('H:i', strtotime($waktu_chat)); ?>
                </div>
            </div>
        <?php 
            }
        } else { 
        ?>
            <div style="text-align:center; padding:50px; color:#9ca3af;">
                <p>Belum ada percakapan.</p>
            </div>
        <?php } ?>
    </main>

    <footer class="chat-input-area">
        <form method="POST" class="input-form">
            <input type="text" name="pesan" class="text-input" placeholder="Ketik pesan..." autocomplete="off" required>
            <button type="submit" name="kirim_pesan" class="btn-send">
                <i class="fas fa-paper-plane"></i>
            </button>
        </form>
    </footer>

    <script>
        const chatBox = document.getElementById('chatBox');
        chatBox.scrollTop = chatBox.scrollHeight;
    </script>
</body>
</html>