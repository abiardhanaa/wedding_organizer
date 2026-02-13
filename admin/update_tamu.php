<?php
include "../config/koneksi.php";

$id = $_POST['id_tamu'];
$nama = $_POST['nama'];
$kategori = $_POST['kategori'];
$status = $_POST['status_hadir'];

mysqli_query($koneksi,"
UPDATE tamu SET 
nama='$nama',
kategori='$kategori',
status_hadir='$status'
WHERE id_tamu='$id'
");

header("Location: data_tamu.php");
exit;