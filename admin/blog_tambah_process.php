<?php
session_start();
include_once('../config/database.php');

if (!isset($_SESSION["admin_logged_in"]) || $_SESSION["admin_logged_in"] !== true) {
    header("location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Ambil data dari formulir
    $judul = $_POST['judul'];
    $kategori = $_POST['kategori'];
    $tanggal_publish = $_POST['tanggal_publish'];
    $isi_blog = $_POST['isi_blog'];
    $id_admin = $_POST['id_admin'];

    // --- LOGIKA UPLOAD FILE BARU ---
    $thumbnail_filename = null; // Default jika tidak ada file

    // Cek apakah file di-upload dan tidak ada error
    if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] == 0) {
        
        $target_dir = "../assets/images/blog/"; // Lokasi folder upload
        
        // Buat nama file unik (waktu + nama asli)
        $file_name = time() . '_' . basename($_FILES["thumbnail"]["name"]);
        $target_file = $target_dir . $file_name;
        
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Cek apakah ini file gambar
        $check = getimagesize($_FILES["thumbnail"]["tmp_name"]);
        if($check !== false) {
            // Pindahkan file dari temp ke folder upload
            if (move_uploaded_file($_FILES["thumbnail"]["tmp_name"], $target_file)) {
                $thumbnail_filename = $file_name; // Simpan nama file ini ke database
            } else {
                echo "Maaf, terjadi error saat meng-upload file.";
                exit;
            }
        } else {
            echo "File bukan gambar.";
            exit;
        }
    }
    // --- AKHIR LOGIKA UPLOAD ---

    // Siapkan query SQL (Perhatikan: $thumbnail_filename)
    $stmt = $conn->prepare("INSERT INTO blog (judul, kategori, tanggal_publish, isi_blog, id_admin, thumbnail) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssis", $judul, $kategori, $tanggal_publish, $isi_blog, $id_admin, $thumbnail_filename);

    if ($stmt->execute()) {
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