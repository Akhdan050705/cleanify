<?php 
session_start();
include_once('config/database.php');
$halaman_aktif = 'contact';
include_once('includes/header.php'); 

// --- LOGIKA KIRIM PESAN ---
$msg_status = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = htmlspecialchars($_POST['nama']);
    $email = htmlspecialchars($_POST['email']);
    $pesan = htmlspecialchars($_POST['pesan']);

    $stmt = $conn->prepare("INSERT INTO contact_messages (nama_pengirim, email_pengirim, isi_pesan) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nama, $email, $pesan);

    if ($stmt->execute()) {
        $_SESSION['status_pesan'] = 'sukses';
    } else {
        $_SESSION['status_pesan'] = 'gagal';
    }
    
    header("Location: contact.php");
    exit();
}

// ALERT SESSION
if (isset($_SESSION['status_pesan'])) {
    if ($_SESSION['status_pesan'] == 'sukses') {
        echo "<script>alert('Pesan berhasil dikirim! Tim kami akan segera menghubungi Anda.');</script>";
    } else {
        echo "<script>alert('Gagal mengirim pesan. Silakan coba lagi.');</script>";
    }
    unset($_SESSION['status_pesan']);
}

// AMBIL FAQ DARI DB
$query_faq = "SELECT * FROM faq ORDER BY id_faq ASC";
$result_faq = $conn->query($query_faq);
?>

<style>
    /* Layout Grid 2 Kolom (FAQ Kiri, Form Kanan) */
    .contact-layout-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 40px;
        justify-content: space-between;
        text-align: left;
    }
    .faq-column { flex: 1; min-width: 300px; }
    .form-column { flex: 1; min-width: 300px; }

    /* KOTAK UTAMA (WRAPPER) */
    .help-center-wrapper {
        background-color: #ffffff;
        border-radius: 24px;       /* Sudut membulat */
        padding: 50px;             /* Jarak isi ke pinggir kotak */
        box-shadow: 0 10px 30px rgba(0,0,0,0.05); /* Bayangan halus */
        border: 1px solid #eaeaea;
        transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1); /* Animasi halus */
    }

    /* EFEK HOVER SAAT MOUSE DIARAHKAN KE KOTAK UTAMA */
    .help-center-wrapper:hover {
        transform: translateY(-10px); /* Kotak naik ke atas 10px */
        box-shadow: 0 20px 40px rgba(0,0,0,0.15); /* Bayangan makin tebal */
        border-color: #ddd;
    }

    /* Input Styling */
    .input-clean {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 14px;
        background: #fdfdfd;
        transition: 0.3s;
        box-sizing: border-box; /* Agar padding tidak merusak lebar */
    }
    .input-clean:focus {
        border-color: #333;
        outline: none;
        background: #fff;
    }

    /* Accordion FAQ Styling */
    .faq-item { border-bottom: 1px solid #eee; margin-bottom: 10px; }
    .faq-question {
        width: 100%;
        background: none;
        border: none;
        text-align: left;
        padding: 15px 0;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: #333;
    }
    .faq-answer {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease-out;
    }
    .faq-answer p { margin: 0 0 15px 0; color: #666; line-height: 1.6; }
    .faq-question i { transition: transform 0.3s; }
    .faq-question.active i { transform: rotate(180deg); }

    /* Responsif untuk Mobile */
    @media (max-width: 768px) {
        .contact-layout-grid { flex-direction: column; }
        .help-center-wrapper { padding: 25px; } /* Padding lebih kecil di HP */
    }
</style>

<main style="background-color: #f8f9fa; padding: 60px 0 80px 0;">

    <div class="container">
        
        <div class="help-center-wrapper">

            <div style="text-align: center; margin-bottom: 50px;">
                <h1 style="font-size: 32px; margin-bottom: 10px; font-weight: 800; color: #333;">Pusat Bantuan</h1>
                <p style="color: #777; font-size: 16px;">Temukan jawaban atau hubungi kami langsung.</p>
            </div>

            <div class="contact-layout-grid">
                
                <div class="faq-column">
                    <h2 style="margin-bottom: 25px; font-size: 20px; color:#222;">Pertanyaan Umum (FAQ)</h2>
                    
                    <?php if ($result_faq->num_rows > 0): ?>
                        <?php while($faq = $result_faq->fetch_assoc()): ?>
                            <div class="faq-item">
                                <button class="faq-question">
                                    <?php echo htmlspecialchars($faq['pertanyaan']); ?>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="faq-answer">
                                    <p><?php echo nl2br(htmlspecialchars($faq['jawaban'])); ?></p>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p style="color:#666; font-style:italic;">Belum ada pertanyaan umum yang ditambahkan.</p>
                    <?php endif; ?>
                </div>

                <div class="form-column">
                    <div style="background: #fafafa; padding: 30px; border-radius: 16px; border: 1px solid #f0f0f0;">
                        <h3 style="margin-top: 0; margin-bottom: 20px; font-size: 20px;">Kirim Pesan kepada Kami</h3>
                        
                        <form method="POST" action="">
                            <div class="form-group" style="margin-bottom: 15px;">
                                <label style="font-weight: 600; font-size: 13px; color: #444; margin-bottom: 8px; display: block;">Nama Anda</label>
                                <input type="text" name="nama" class="input-clean" required placeholder="Masukkan nama lengkap">
                            </div>
                            <div class="form-group" style="margin-bottom: 15px;">
                                <label style="font-weight: 600; font-size: 13px; color: #444; margin-bottom: 8px; display: block;">Email Anda</label>
                                <input type="email" name="email" class="input-clean" required placeholder="contoh@email.com">
                            </div>
                            <div class="form-group" style="margin-bottom: 25px;">
                                <label style="font-weight: 600; font-size: 13px; color: #444; margin-bottom: 8px; display: block;">Pesan Anda</label>
                                <textarea name="pesan" rows="4" class="input-clean" required placeholder="Tuliskan kendala atau pertanyaan Anda..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-black" style="width:100%; border-radius: 50px; padding: 12px; background: #000; color: #fff; font-weight: bold; border: none; cursor: pointer;">Kirim Pesan</button>
                        </form>
                    </div>
                </div>

            </div> </div> </div>

</main>

<script>
const faqs = document.querySelectorAll(".faq-question");
faqs.forEach(faq => {
    faq.addEventListener("click", () => {
        faq.classList.toggle("active");
        const answer = faq.nextElementSibling;
        if (faq.classList.contains("active")) {
            answer.style.maxHeight = answer.scrollHeight + "px";
        } else {
            answer.style.maxHeight = 0;
        }
    });
});
</script>

<?php include_once('includes/footer.php'); ?>