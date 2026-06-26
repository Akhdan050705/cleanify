<?php 
// ... (Kode PHP di atas untuk mengambil data blog tetap sama) ...
include_once('includes/auth_check.php');
include_once('../config/database.php');
$halaman_aktif = 'blog'; 
if (!isset($_GET['id']) || empty($_GET['id'])) { /* ... */ exit; }
$id_blog = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM blog WHERE id_blog = ?");
$stmt->bind_param("i", $id_blog);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows == 0) { /* ... */ exit; }
$blog = $result->fetch_assoc();
$stmt->close();

include_once('includes/header.php'); 
include_once('includes/sidebar.php'); 
?>
 
<main class="admin-content">
    <div class="content-header">
        <h1>Edit Blog</h1>
    </div>
    
    <div class="content-body">
        <div class="form-container">
            <form action="blog_edit_process.php" method="POST" enctype="multipart/form-data">
                
                <input type="hidden" name="id_blog" value="<?php echo $blog['id_blog']; ?>">
                
                <input type="hidden" name="old_thumbnail" value="<?php echo htmlspecialchars($blog['thumbnail']); ?>">

                <div class="form-group">
                    <label for="judul">Judul Blog</label>
                    <input type="text" id="judul" name="judul" value="<?php echo htmlspecialchars($blog['judul']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Thumbnail Saat Ini</label>
                    <?php if (!empty($blog['thumbnail'])): ?>
                        <img src="../assets/images/blog/<?php echo htmlspecialchars($blog['thumbnail']); ?>" alt="Thumbnail" style="width: 200px; height: auto; display: block; margin-bottom: 10px; border-radius: 5px;">
                    <?php else: ?>
                        <p>Tidak ada thumbnail.</p>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="thumbnail">Ganti Thumbnail (Biarkan kosong jika tidak ingin ganti)</label>
                    <input type="file" id="thumbnail" name="thumbnail" accept="image/png, image/jpeg, image/jpg">
                </div>

                <div class="form-group">
                    <label for="kategori">Kategori Blog</label>
                    <input type="text" id="kategori" name="kategori" value="<?php echo htmlspecialchars($blog['kategori']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="tanggal_publish">Tanggal Publish</label>
                    <input type="date" id="tanggal_publish" name="tanggal_publish" value="<?php echo htmlspecialchars($blog['tanggal_publish']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="isi_blog">Isi Blog</label>
                    <textarea id="isi_blog" name="isi_blog" rows="10"><?php echo htmlspecialchars($blog['isi_blog']); ?></textarea>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-simpan">Update</button>
                </div>

            </form>
        </div>
    </div>
</main>