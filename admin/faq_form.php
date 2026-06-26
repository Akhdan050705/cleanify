<?php 
include_once('includes/auth_check.php');
include_once('../config/database.php');
$halaman_aktif = 'faq'; 

$id = '';
$pertanyaan = '';
$jawaban = '';
$mode = 'Tambah';

// CEK APAKAH INI EDIT?
if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $mode = 'Edit';
    $q = $conn->query("SELECT * FROM faq WHERE id_faq = '$id'");
    $data = $q->fetch_assoc();
    $pertanyaan = $data['pertanyaan'];
    $jawaban = $data['jawaban'];
}

// PROSES SIMPAN
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $q_in = $_POST['pertanyaan'];
    $a_in = $_POST['jawaban'];
    
    if($mode == 'Tambah') {
        $stmt = $conn->prepare("INSERT INTO faq (pertanyaan, jawaban) VALUES (?, ?)");
        $stmt->bind_param("ss", $q_in, $a_in);
    } else {
        $stmt = $conn->prepare("UPDATE faq SET pertanyaan=?, jawaban=? WHERE id_faq=?");
        $stmt->bind_param("ssi", $q_in, $a_in, $id);
    }
    
    if($stmt->execute()) {
        header("Location: faq.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<?php include_once('includes/header.php'); include_once('includes/sidebar.php'); ?>

<main class="admin-content">
    <div class="content-header">
        <h1><?php echo $mode; ?> FAQ</h1>
    </div>
    
    <div class="content-body">
        <div class="form-container" style="background:white; padding:30px; border-radius:10px;">
            <form method="POST">
                <div class="form-group" style="margin-bottom:20px;">
                    <label style="display:block; font-weight:bold; margin-bottom:5px;">Pertanyaan</label>
                    <input type="text" name="pertanyaan" value="<?php echo htmlspecialchars($pertanyaan); ?>" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:5px;">
                </div>
                
                <div class="form-group" style="margin-bottom:20px;">
                    <label style="display:block; font-weight:bold; margin-bottom:5px;">Jawaban</label>
                    <textarea name="jawaban" rows="5" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:5px;"><?php echo htmlspecialchars($jawaban); ?></textarea>
                </div>
                
                <button type="submit" class="btn" style="background:#007BFF; color:white; padding:10px 20px; border:none; border-radius:5px; cursor:pointer;">Simpan</button>
                <a href="faq.php" style="margin-left:10px; color:#555; text-decoration:none;">Batal</a>
            </form>
        </div>
    </div>
</main>
</div></body></html>