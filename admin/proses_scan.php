<?php
include "../config/koneksi.php";

$kode = $_GET['kode'];

// Ambil ID dari QR (format: angka)
$id = intval($kode);

$cek = mysqli_query($koneksi,"SELECT * FROM tamu WHERE id_tamu='$id'");

if(mysqli_num_rows($cek)==0){
    echo "<p style='color:red'>QR tidak valid</p>";
    exit;
}

mysqli_query($koneksi,"
UPDATE tamu SET status_hadir='hadir' WHERE id_tamu='$id'
");

echo "<p style='color:green'>Kehadiran berhasil dicatat</p>";
?>