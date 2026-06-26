<?php
session_start();
include_once('../config/database.php');

// --- PERBAIKAN DI SINI ---
// Ubah pengecekan session agar sesuai dengan login.php ('status' => 'login')
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Ambil data dari formulir
    $id_blog = $_POST['id_blog'];
    $judul = $_POST['judul'];
    $kategori = $_POST['kategori'];
    $tanggal_publish = $_POST['tanggal_publish'];
    $isi_blog = $_POST['isi_blog'];
    $old_thumbnail = $_POST['old_thumbnail']; 

    // Asumsikan nama thumbnail adalah nama yang lama
    $thumbnail_filename = $old_thumbnail;

    // --- LOGIKA UPLOAD FILE BARU ---
    if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] == 0) {
        
        // Pastikan folder tujuan ini sesuai dengan struktur folder Anda
        // Jika sebelumnya menggunakan 'uploads/', ganti path di bawah ini menjadi '../uploads/'
        $target_dir = "../assets/images/blog/"; 
        
        // Buat nama file unik baru
        $file_name = time() . '_' . basename($_FILES["thumbnail"]["name"]);
        $target_file = $target_dir . $file_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        $check = getimagesize($_FILES["thumbnail"]["tmp_name"]);
        if($check !== false) {
            // Pindahkan file BARU
            if (move_uploaded_file($_FILES["thumbnail"]["tmp_name"], $target_file)) {
                $thumbnail_filename = $file_name; // Nama file BARU untuk disimpan ke DB

                // Hapus file LAMA, jika ada
                if (!empty($old_thumbnail) && file_exists($target_dir . $old_thumbnail)) {
                    unlink($target_dir . $old_thumbnail);
                }
            } else {
                echo "<script>alert('Maaf, terjadi error saat meng-upload file baru.'); window.history.back();</script>";
                exit;
            }
        } else {
            echo "<script>alert('File baru bukan gambar.'); window.history.back();</script>";
            exit;
        }
    }
    // --- AKHIR LOGIKA UPLOAD ---

    // Siapkan query SQL UPDATE
    $stmt = $conn->prepare("UPDATE blog SET judul = ?, kategori = ?, tanggal_publish = ?, isi_blog = ?, thumbnail = ? WHERE id_blog = ?");
    $stmt->bind_param("sssssi", $judul, $kategori, $tanggal_publish, $isi_blog, $thumbnail_filename, $id_blog);

    if ($stmt->execute()) {
        // Redirect berhasil
        header("location: blog_kelola.php");
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

} else {
    header("location: blog_kelola.php");
    exit;
}
?>