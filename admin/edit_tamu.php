<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location: ../auth/login.php");
    exit;
}

include "../config/koneksi.php";

$id = $_GET['id'];
$data = mysqli_query($koneksi,"SELECT * FROM tamu WHERE id_tamu='$id'");
$tamu = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Data Tamu</title>

<style>
body{
    font-family:Segoe UI;
    background:#f3f4f6;
}
.container{
    width:400px;
    margin:60px auto;
    background:white;
    padding:25px;
    border-radius:12px;
}
input,select,button{
    width:100%;
    padding:10px;
    margin-top:10px;
}
button{
    background:#ff5a7a;
    color:white;
    border:none;
    border-radius:6px;
}
</style>

</head>
<body>

<div class="container">

<h2>Edit Data Tamu</h2>

<form action="update_tamu.php" method="POST">

<input type="hidden" name="id_tamu" value="<?= $tamu['id_tamu']; ?>">

<label>Nama Tamu</label>
<input type="text" name="nama" value="<?= $tamu['nama']; ?>" required>

<label>Kategori</label>
<select name="kategori">
<option value="Keluarga" <?= ($tamu['kategori']=="Keluarga")?"selected":""; ?>>Keluarga</option>
<option value="Teman" <?= ($tamu['kategori']=="Teman")?"selected":""; ?>>Teman</option>
<option value="Rekan Kerja" <?= ($tamu['kategori']=="Rekan Kerja")?"selected":""; ?>>Rekan Kerja</option>
<option value="Tetangga" <?= ($tamu['kategori']=="Tetangga")?"selected":""; ?>>Tetangga</option>
</select>

<label>Status Hadir</label>
<select name="status_hadir">
<option value="belum" <?= ($tamu['status_hadir']=="belum")?"selected":""; ?>>Belum Hadir</option>
<option value="hadir" <?= ($tamu['status_hadir']=="hadir")?"selected":""; ?>>Hadir</option>
</select>

<button type="submit">Simpan Perubahan</button>

</form>

</div>

</body>
</html>