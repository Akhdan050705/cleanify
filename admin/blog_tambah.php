<?php 
// ... (Kode PHP di atas tetap sama) ...
include_once('includes/auth_check.php');
include_once('../config/database.php');
$halaman_aktif = 'blog'; 
$id_admin_saat_ini = $_SESSION['id_admin'];

include_once('includes/header.php'); 
include_once('includes/sidebar.php'); 
?>

<main class="admin-content">
    <div class="content-header">
        <h1>Tambahkan Blog</h1>
    </div>
    
    <div class="content-body">
        <div class="form-container">
            <form action="blog_tambah_process.php" method="POST" enctype="multipart/form-data">
                
                <input type="hidden" name="id_admin" value="<?php echo $id_admin_saat_ini; ?>">

                <div class="form-group">
                    <label for="judul">Judul Blog</label>
                    <input type="text" id="judul" name="judul" required>
                </div>

                <div class="form-group">
                    <label for="thumbnail">Thumbnail (Gambar)</label>
                    <input type="file" id="thumbnail" name="thumbnail" accept="image/png, image/jpeg, image/jpg" required>
                </div>

                <div class="form-group">
                    <label for="kategori">Kategori Blog</label>
                    <input type="text" id="kategori" name="kategori" required>
                </div>

                <div class="form-group">
                    <label for="tanggal_publish">Tanggal Publish</label>
                    <input type="date" id="tanggal_publish" name="tanggal_publish" required>
                </div>

                <div class="form-group">
                    <label for="isi_blog">Isi Blog</label>
                    <textarea id="isi_blog" name="isi_blog" rows="10"></textarea>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-simpan">Simpan</button>
                </div>

            </form>
        </div>
    </div>
</main>