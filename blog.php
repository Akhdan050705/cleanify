<?php 
// 1. Panggil koneksi database
include_once('config/database.php');

// Tentukan halaman ini sebagai halaman 'blog' untuk header
$halaman_aktif = 'blog';

// 2. QUERY UPDATE: Urutkan berdasarkan ID TERBESAR (Yang paling baru diinput)
// Sebelumnya: ORDER BY tanggal_publish DESC
$query = "SELECT * FROM blog ORDER BY id_blog DESC";
$result = $conn->query($query);

// 3. Panggil header
include_once('includes/header.php'); 
?>

<main class="blog-page-container">
    <div class="container">
        
        <?php
        // 4. LOGIKA: Pisahkan Artikel Pertama (Hero) dengan Sisanya (Grid)
        
        if ($result->num_rows > 0) {
            // Fetch pertama kali = Data Paling Baru (Hero)
            $hero_post = $result->fetch_assoc();
        ?>
            <section class="blog-hero">
                <div class="blog-hero-box">
                    <div class="hero-blog-content">
                        <div class="meta-tags">
                            <span class="category-badge"><?php echo htmlspecialchars($hero_post['kategori']); ?></span>
                            <span class="date"><?php echo date('d M Y', strtotime($hero_post['tanggal_publish'])); ?></span>
                        </div>
                        <h1><?php echo htmlspecialchars($hero_post['judul']); ?></h1>
                        
                        <p><?php echo substr(strip_tags($hero_post['isi_blog']), 0, 150) . '...'; ?></p>
                        
                        <a href="blog_detail.php?id=<?php echo $hero_post['id_blog']; ?>" class="read-more-link">
                            Baca Artikel Selengkapnya <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                    <div class="hero-blog-image">
                        <?php 
                            $img_src = "assets/images/blog/" . $hero_post['thumbnail'];
                            // Cek jika file tidak ada/kosong, pakai placeholder
                            if(empty($hero_post['thumbnail']) || !file_exists($img_src)) {
                                $img_src = "https://via.placeholder.com/800x600?text=No+Image"; 
                            }
                        ?>
                        <img src="<?php echo $img_src; ?>" alt="<?php echo htmlspecialchars($hero_post['judul']); ?>">
                    </div>
                </div>
            </section>

            <section class="blog-list-section">
                <div class="blog-grid">
                    
                    <?php
                    // Lanjutkan looping. Karena fetch_assoc sudah dipanggil sekali di atas,
                    // looping ini akan otomatis mulai dari data KE-DUA.
                    while($row = $result->fetch_assoc()) {
                        $img_src_grid = "assets/images/blog/" . $row['thumbnail'];
                        if(empty($row['thumbnail']) || !file_exists($img_src_grid)) {
                            $img_src_grid = "https://via.placeholder.com/400x300?text=No+Image";
                        }
                    ?>
                        <a href="blog_detail.php?id=<?php echo $row['id_blog']; ?>" class="blog-card">
                            
                            <div class="card-image">
                                <img src="<?php echo $img_src_grid; ?>" alt="<?php echo htmlspecialchars($row['judul']); ?>">
                                <span class="blog-category"><?php echo htmlspecialchars($row['kategori']); ?></span>
                            </div>
                            
                            <div class="card-content">
                                <span class="date" style="font-size:12px; color:#888; margin-bottom:10px; display:block;">
                                    <?php echo date('d M Y', strtotime($row['tanggal_publish'])); ?>
                                </span>
                                <h3><?php echo htmlspecialchars($row['judul']); ?></h3>
                            </div>
                        </a>
                    <?php
                    } // akhir while
                    ?>

                </div>
            </section>

        <?php
        } else {
            // Jika Database Kosong
            echo "<div style='text-align:center; padding:100px 0;'><h2>Belum ada artikel blog.</h2></div>";
        } 
        ?>

    </div>
</main>

<?php 
// Panggil footer
include_once('includes/footer.php'); 
?>