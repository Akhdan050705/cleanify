<?php
// FILE: admin/petugas_action.php
session_start();
include_once('../config/database.php');
include_once('includes/auth_check.php');

// Cek aksi
$act = $_GET['act'] ?? '';

// --- 1. TAMBAH PETUGAS ---
if ($act == 'add') {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Enkripsi password
    $hp = $_POST['hp'];
    $spesialis = $_POST['spesialis'];
    $pengalaman = $_POST['pengalaman'];

    $stmt = $conn->prepare("INSERT INTO pegawai (nama_pegawai, email, password, nomor_hp, spesialis, pengalaman, status) VALUES (?, ?, ?, ?, ?, ?, 'Tersedia')");
    $stmt->bind_param("ssssss", $nama, $email, $password, $hp, $spesialis, $pengalaman);

    if ($stmt->execute()) {
        header("Location: petugas.php?status=success&msg=Petugas berhasil ditambahkan");
    } else {
        header("Location: petugas.php?status=error&msg=Gagal menambah petugas");
    }
}

// --- 2. EDIT PETUGAS ---
elseif ($act == 'edit') {
    $id = $_POST['id_pegawai'];
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $hp = $_POST['hp'];
    $spesialis = $_POST['spesialis'];
    $pengalaman = $_POST['pengalaman'];
    $password_baru = $_POST['password'];

    // Cek apakah password diisi atau tidak
    if (!empty($password_baru)) {
        // Update dengan Password
        $pass_hash = password_hash($password_baru, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE pegawai SET nama_pegawai=?, email=?, password=?, nomor_hp=?, spesialis=?, pengalaman=? WHERE id_pegawai=?");
        $stmt->bind_param("ssssssi", $nama, $email, $pass_hash, $hp, $spesialis, $pengalaman, $id);
    } else {
        // Update TANPA Password
        $stmt = $conn->prepare("UPDATE pegawai SET nama_pegawai=?, email=?, nomor_hp=?, spesialis=?, pengalaman=? WHERE id_pegawai=?");
        $stmt->bind_param("sssssi", $nama, $email, $hp, $spesialis, $pengalaman, $id);
    }

    if ($stmt->execute()) {
        header("Location: petugas.php?status=success&msg=Data petugas diperbarui");
    } else {
        header("Location: petugas.php?status=error&msg=Gagal update data");
    }
}

// --- 3. HAPUS PETUGAS ---
elseif ($act == 'delete') {
    $id = $_GET['id'];
    
    // Hapus data terkait dulu (Opsional, tergantung Foreign Key)
    // $conn->query("DELETE FROM pegawai_libur WHERE id_pegawai = '$id'"); 

    $stmt = $conn->prepare("DELETE FROM pegawai WHERE id_pegawai = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: petugas.php?status=success&msg=Petugas berhasil dihapus");
    } else {
        header("Location: petugas.php?status=error&msg=Gagal menghapus petugas");
    }
}

// --- 4. SET JADWAL LIBUR (CUTI) ---
elseif ($act == 'set_libur') {
    $id_pegawai = $_POST['id_pegawai'];
    $mulai = $_POST['tgl_mulai'];
    $selesai = $_POST['tgl_selesai'];
    $keterangan = $_POST['keterangan'];

    // Validasi Tanggal
    if ($selesai < $mulai) {
        header("Location: petugas.php?status=error&msg=Tanggal selesai tidak boleh sebelum tanggal mulai");
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO pegawai_libur (id_pegawai, tanggal_mulai, tanggal_selesai, keterangan) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $id_pegawai, $mulai, $selesai, $keterangan);

    if ($stmt->execute()) {
        header("Location: petugas.php?status=success&msg=Jadwal cuti disimpan");
    } else {
        header("Location: petugas.php?status=error&msg=Gagal menyimpan jadwal");
    }
}

// --- 5. HAPUS JADWAL LIBUR ---
elseif ($act == 'hapus_libur') {
    $id_libur = $_GET['id_libur'];

    $stmt = $conn->prepare("DELETE FROM pegawai_libur WHERE id_libur = ?");
    $stmt->bind_param("i", $id_libur);

    if ($stmt->execute()) {
        header("Location: petugas.php?status=success&msg=Jadwal cuti dihapus");
    } else {
        header("Location: petugas.php?status=error&msg=Gagal menghapus jadwal");
    }
}

else {
    header("Location: petugas.php");
}

$conn->close();
?>