<?php
// FILE: cek_tabel.php
include 'config/database.php';

echo "<h3>Daftar Tabel di Database:</h3>";
echo "<ul>";

$result = $conn->query("SHOW TABLES");
if ($result) {
    while ($row = $result->fetch_array()) {
        echo "<li>" . $row[0] . "</li>";
    }
} else {
    echo "Gagal koneksi atau database kosong.";
}
echo "</ul>";
?>