<?php
session_start();
include_once('config/database.php');

// 1. Cek Login User
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['order'])) {
    header("Location: tracking.php");
    exit();
}

$nomor_order = $_GET['order'];
$user_id = $_SESSION['user_id'];

// 2. Ambil Data Header (Nama Pegawai yang menangani)
$stmt = $conn->prepare("
    SELECT pg.nama_pegawai, p.status 
    FROM pesanan p
    LEFT JOIN pegawai pg ON p.id_pegawai = pg.id_pegawai
    WHERE p.nomor_order = ? AND p.id_user = ?
");
$stmt->bind_param("si", $nomor_order, $user_id);
$stmt->execute();
$header_data = $stmt->get_result()->fetch_assoc();

// Fallback jika pegawai belum diambil atau data kosong
$nama_mitra = $header_data['nama_pegawai'] ?? 'Pegawai Cleanify';
$status_order = $header_data['status'] ?? '-';

// 3. Proses Kirim Pesan (User -> Pegawai)
if (isset($_POST['kirim_pesan'])) {
    $pesan_baru = trim($_POST['pesan']); // Konsisten pakai 'pesan'
    if (!empty($pesan_baru)) {
        // Pengirim = 'user'
        $stmt_send = $conn->prepare("INSERT INTO chat (nomor_order, pengirim, pesan) VALUES (?, 'user', ?)");
        $stmt_send->bind_param("ss", $nomor_order, $pesan_baru);
        
        if ($stmt_send->execute()) {
            header("Location: chat_room.php?order=" . $nomor_order);
            exit();
        } else {
             // Debugging jika error
             die("Error Database: " . $conn->error);
        }
    }
}

// 4. Ambil History Chat
$stmt_chat = $conn->prepare("SELECT * FROM chat WHERE nomor_order = ? ORDER BY id_chat ASC");
$stmt_chat->bind_param("s", $nomor_order);
$stmt_chat->execute();
$result_chat = $stmt_chat->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat dengan <?php echo htmlspecialchars($nama_mitra); ?></title>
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
            width: 40px; height: 40px; background: linear-gradient(135deg, #f59e0b, #d97706); /* Warna Oranye untuk Mitra */
            color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-weight: bold; font-size: 18px;
        }

        /* --- CHAT AREA --- */
        .chat-box {
            flex: 1; padding: 20px; overflow-y: auto; display: flex; flex-direction: column; gap: 15px;
            background-color: #f8fafc; scroll-behavior: smooth;
        }
        .message-wrapper { max-width: 70%; display: flex; flex-direction: column; }
        
        /* User (Kanan) */
        .msg-right { align-self: flex-end; align-items: flex-end; } 
        /* Pegawai (Kiri) */
        .msg-left { align-self: flex-start; } 

        .bubble {
            padding: 12px 18px; border-radius: 18px; font-size: 15px; line-height: 1.5;
            position: relative; box-shadow: 0 2px 5px rgba(0,0,0,0.03); word-wrap: break-word;
        }
        
        /* Pegawai (Putih - Kiri) */
        .msg-left .bubble { background: #ffffff; color: #1f2937; border-bottom-left-radius: 4px; }
        
        /* User (Biru - Kanan) */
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
        <a href="tracking.php" class="btn-back"><i class="fas fa-arrow-left"></i></a>
        
        <div class="user-avatar"><?php echo strtoupper(substr($nama_mitra, 0, 1)); ?></div>
        <div class="user-info">
            <h4><?php echo htmlspecialchars($nama_mitra); ?></h4>
            <span><?php echo htmlspecialchars($status_order); ?></span>
        </div>
    </header>

    <main class="chat-box" id="chatBox">
        <?php 
        if ($result_chat->num_rows > 0) {
            while ($chat = $result_chat->fetch_assoc()) {
                // Logika Pembalik:
                // Jika pengirim == 'user', berarti 'Saya' (Kanan/Biru)
                // Jika pengirim == 'pegawai', berarti 'Mitra' (Kiri/Putih)
                $is_me = (strtolower($chat['pengirim']) == 'user'); 
                $class_wrapper = $is_me ? 'msg-right' : 'msg-left';
                
                // Ambil pesan (prioritas kolom 'pesan')
                $isi_text = isset($chat['pesan']) ? $chat['pesan'] : (isset($chat['isi_pesan']) ? $chat['isi_pesan'] : '-');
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
                <p>Silakan hubungi mitra kami jika ada pertanyaan.</p>
            </div>
        <?php } ?>
    </main>

    <footer class="chat-input-area">
        <form method="POST" class="input-form">
            <input type="text" name="pesan" class="text-input" placeholder="Tulis pesan..." autocomplete="off" required>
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