<?php 
include_once('config/database.php');

// Cek ID
if (!isset($_GET['id'])) {
    header("Location: blog.php");
    exit;
}

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM blog WHERE id_blog = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$post = $result->fetch_assoc();

// Jika data tidak ditemukan
if (!$post) {
    echo "Artikel tidak ditemukan.";
    exit;
}

$halaman_aktif = 'blog';
include_once('includes/header.php'); 
?>

<main class="blog-detail-page">
    <div class="container">
        
        <div class="article-box">
            
            <div class="article-header">
                <span class="article-category"><?php echo htmlspecialchars($post['kategori']); ?></span>
                <h1 class="article-title"><?php echo htmlspecialchars($post['judul']); ?></h1>
                <div class="article-meta">
                    <i class="far fa-calendar-alt"></i> <?php echo date('d F Y', strtotime($post['tanggal_publish'])); ?>
                </div>
            </div>

            <div class="article-image">
                <?php 
                    $img_src = "assets/images/blog/" . $post['thumbnail'];
                    if(empty($post['thumbnail']) || !file_exists($img_src)) {
                        $img_src = "https://via.placeholder.com/800x500?text=No+Image"; 
                    }
                ?>
                <img src="<?php echo $img_src; ?>" alt="<?php echo htmlspecialchars($post['judul']); ?>">
            </div>

            <div class="article-body">
                <?php echo nl2br(htmlspecialchars($post['isi_blog'])); ?>
            </div>

            <div class="article-footer">
                <a href="blog.php" class="btn-back-article">
                    <i class="fas fa-arrow-left"></i> Kembali ke Blog
                </a>
            </div>

        </div>

    </div>
</main>

<?php include_once('includes/footer.php'); ?>