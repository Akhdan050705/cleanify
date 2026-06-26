<?php 
session_start();
include_once('config/database.php'); 
$halaman_aktif = 'home';
include_once('includes/header.php'); 
?>

<style>
    /* Global Setup */
    body { font-family: 'Poppins', sans-serif; background-color: #ffffff; color: #333; overflow-x: hidden; }
    .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }

    /* --- 1. HERO SECTION --- */
    .hero-wrapper {
        position: relative;
        background: linear-gradient(135deg, #f8fbff 0%, #ffffff 100%);
        padding-top: 80px;
        padding-bottom: 150px;
        overflow: hidden;
    }

    .hero-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 50px;
        align-items: center;
        position: relative;
        z-index: 2;
    }

    /* Typography Hero */
    .badge-hero {
        display: inline-block;
        background: #e3f2fd;
        color: #007bff;
        padding: 8px 16px;
        border-radius: 30px;
        font-weight: 700;
        font-size: 0.9rem;
        margin-bottom: 20px;
    }

    .hero-text h1 {
        font-size: 3.5rem;
        font-weight: 800;
        line-height: 1.2;
        color: #1a202c;
        margin-bottom: 20px;
    }

    .hero-text p {
        font-size: 1.15rem;
        color: #5a6a85;
        line-height: 1.7;
        margin-bottom: 35px;
        max-width: 90%;
    }

    /* Tombol Hero */
    .btn-cleanify {
        padding: 16px 40px;
        background: #007bff;
        color: white;
        border-radius: 12px;
        font-weight: 600;
        text-decoration: none;
        box-shadow: 0 10px 25px rgba(0, 123, 255, 0.3);
        transition: 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }
    .btn-cleanify:hover {
        background: #0056b3;
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(0, 123, 255, 0.4);
        color: white;
    }

    /* Image Area */
    .hero-visual {
        text-align: right;
        position: relative;
    }

    /* UPDATE: MENAMBAHKAN BORDER RADIUS AGAR GAMBAR MELENGKUNG */
    .main-img {
        width: 100%;
        max-width: 650px; 
        
        /* Membuat sudut melengkung besar */
        border-radius: 50px; 
        
        /* Opsional: Jika ingin bentuk yang lebih unik/organik, gunakan ini: */
        /* border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%; */

        filter: drop-shadow(0 20px 40px rgba(0, 123, 255, 0.15)); 
        animation: floatImg 5s ease-in-out infinite alternate;
        object-fit: cover; /* Memastikan gambar tetap proporsional */
    }

    @keyframes floatImg {
        0% { transform: translateY(0); }
        100% { transform: translateY(-15px); }
    }

    /* SVG Wave di Bawah Hero */
    .custom-shape-divider-bottom {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        overflow: hidden;
        line-height: 0;
        z-index: 1;
    }
    .custom-shape-divider-bottom svg {
        position: relative;
        display: block;
        width: calc(130% + 1.3px);
        height: 120px;
    }
    .custom-shape-divider-bottom .shape-fill { fill: #FFFFFF; }

    /* --- 2. SECTION LAINNYA --- */
    .section-padding { padding: 100px 0; }
    .title-center { text-align: center; margin-bottom: 60px; }
    .title-center h2 { font-size: 2.5rem; font-weight: 800; color: #1a1a1a; margin-bottom: 10px; }
    .title-center p { color: #666; font-size: 1.1rem; }

    /* Card Styles */
    .steps-grid, .services-grid, .features-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; }
    
    .modern-card {
        background: white; padding: 40px 30px;
        border-radius: 20px; border: 1px solid #f0f0f0;
        transition: 0.3s; position: relative; overflow: hidden;
    }
    .modern-card:hover { transform: translateY(-10px); border-color: #007bff; box-shadow: 0 20px 40px rgba(0, 123, 255, 0.1); }
    
    .icon-box {
        width: 70px; height: 70px; background: #f4f7fe; color: #007bff;
        border-radius: 15px; display: flex; align-items: center; justify-content: center;
        font-size: 1.8rem; margin-bottom: 25px; transition: 0.3s;
    }
    .modern-card:hover .icon-box { background: #007bff; color: white; }
    
    .modern-card h3 { font-size: 1.3rem; font-weight: 700; margin-bottom: 10px; color: #222; }
    .modern-card p { color: #666; line-height: 1.6; font-size: 0.95rem; }

    /* --- 3. HELP / CTA SECTION --- */
    .help-wrapper { padding: 80px 0; background: #fff; }
    .help-card {
        background: linear-gradient(120deg, #007bff 0%, #0056b3 100%);
        border-radius: 30px; padding: 60px; display: flex; align-items: center;
        justify-content: space-between; color: white; position: relative; overflow: hidden;
        box-shadow: 0 20px 50px rgba(0, 123, 255, 0.25);
    }
    .help-card::before { content: ''; position: absolute; top: -50px; right: -50px; width: 200px; height: 200px; background: rgba(255,255,255,0.1); border-radius: 50%; }
    .help-card::after { content: ''; position: absolute; bottom: -30px; left: -30px; width: 150px; height: 150px; background: rgba(255,255,255,0.1); border-radius: 50%; }

    .help-text { position: relative; z-index: 2; max-width: 600px; }
    .help-text h2 { font-size: 2.2rem; font-weight: 800; margin-bottom: 15px; }
    .help-text p { font-size: 1.1rem; opacity: 0.9; margin: 0; }

    .help-btn-box { position: relative; z-index: 2; }
    .btn-white {
        background: white; color: #007bff; padding: 15px 35px; border-radius: 12px;
        font-weight: 700; text-decoration: none; transition: 0.3s; display: inline-block;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    .btn-white:hover { transform: scale(1.05); box-shadow: 0 10px 20px rgba(0,0,0,0.2); }

    /* Responsive */
    @media (max-width: 900px) {
        .hero-grid { grid-template-columns: 1fr; text-align: center; gap: 40px; }
        .hero-visual { text-align: center; margin-top: 30px; }
        .hero-text h1 { font-size: 2.8rem; }
        .main-img { max-width: 80%; }
        .help-card { flex-direction: column; text-align: center; padding: 40px 20px; }
        .help-text { margin-bottom: 30px; }
    }
</style>

<main>

    <div class="hero-wrapper">
        <div class="container">
            <div class="hero-grid">
                
                <div class="hero-text">
                    
                    <h1>Rumah Bersih,<br>Hati <span style="color:#007bff;">Tenang.</span></h1>
                    <p>Solusi kebersihan profesional untuk hunian Anda. Cukup pesan, atur jadwal, dan biarkan kami membuat rumah Anda berkilau kembali.</p>
                    <a href="services.php" class="btn-cleanify">
                        Pesan Layanan <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <div class="hero-visual">
                    <img src="assets/images/index-pic.png" class="main-img" alt="Ilustrasi Cleaning Service">
                </div>

            </div>
        </div>

        <div class="custom-shape-divider-bottom">
            <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="shape-fill"></path>
            </svg>
        </div>
    </div>

    <section class="section-padding">
        <div class="container">
            <div class="title-center">
                <h2>Cara Kerja Simpel</h2>
                <p>Tidak perlu ribet, rumah bersih dalam 3 langkah.</p>
            </div>
            
            <div class="steps-grid">
                <div class="modern-card">
                    <div class="icon-box"><i class="fas fa-mouse-pointer"></i></div>
                    <h3>1. Pesan Online</h3>
                    <p>Pilih layanan dan atur jadwal sesuai keinginan Anda melalui website Cleanify.</p>
                </div>
                <div class="modern-card">
                    <div class="icon-box"><i class="fas fa-user-clock"></i></div>
                    <h3>2. Mitra Datang</h3>
                    <p>Mitra profesional kami akan datang tepat waktu membawa peralatan lengkap.</p>
                </div>
                <div class="modern-card">
                    <div class="icon-box"><i class="fas fa-smile-beam"></i></div>
                    <h3>3. Nikmati Hasilnya</h3>
                    <p>Rumah bersih, wangi, dan rapi. Pembayaran mudah dan transparan.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding" style="background:#f9fbff;">
        <div class="container">
            <div class="title-center">
                <h2>Layanan Kami</h2>
                <p>Solusi kebersihan menyeluruh untuk kebutuhan Anda.</p>
            </div>

            <div class="services-grid">
                <div class="modern-card">
                    <div class="icon-box" style="background:#e0f7fa; color:#00acc1;"><i class="fas fa-broom"></i></div>
                    <h3>General Cleaning</h3>
                    <p>Pembersihan harian: menyapu, mengepel, dan merapikan kamar tidur.</p>
                    <a href="services.php" style="color:#00acc1; font-weight:bold; text-decoration:none; margin-top:10px; display:inline-block;">Pesan <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="modern-card">
                    <div class="icon-box" style="background:#fff3e0; color:#fb8c00;"><i class="fas fa-soap"></i></div>
                    <h3>Deep Cleaning</h3>
                    <p>Pembersihan menyeluruh kerak kamar mandi dan area sulit dijangkau.</p>
                    <a href="services.php" style="color:#fb8c00; font-weight:bold; text-decoration:none; margin-top:10px; display:inline-block;">Pesan <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="modern-card">
                    <div class="icon-box" style="background:#f3e5f5; color:#8e24aa;"><i class="fas fa-couch"></i></div>
                    <h3>Hydro Cleaning</h3>
                    <p>Sedot tungau di kasur dan sofa menggunakan teknologi vakum modern.</p>
                    <a href="services.php" style="color:#8e24aa; font-weight:bold; text-decoration:none; margin-top:10px; display:inline-block;">Pesan <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <section class="help-wrapper">
        <div class="container">
            <div class="help-card">
                <div class="help-text">
                    <h2>Butuh Bantuan? Hubungi Kami!</h2>
                    <p>Tim support Cleanify siap membantu menjawab pertanyaan Anda atau menangani kendala layanan dengan cepat.</p>
                </div>
                <div class="help-btn-box">
                    <a href="contact.php" class="btn-white">
                        <i class="fas fa-headset" style="margin-right:8px;"></i> Kontak Support
                    </a>
                </div>
            </div>
        </div>
    </section>

</main>

<?php include_once('includes/footer.php'); ?>