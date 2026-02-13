<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location: ../auth/login.php");
    exit;
}

include "../config/koneksi.php";

$tamu = mysqli_query($koneksi,"SELECT * FROM tamu");

if(isset($_POST['buat'])){
    $id_tamu = $_POST['id_tamu'];

    $link = "http://localhost/wedding_organizer/undangan/view.php?id=".$id_tamu;

    mysqli_query($koneksi,"INSERT INTO undangan (id_tamu,link) VALUES ('$id_tamu','$link')");

    // Redirect langsung ke undangan
    header("Location: ../undangan/view.php?id=".$id_tamu);
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Undangan Digital</title>
<style>
body{
    font-family:Segoe UI;
    background:#f3f4f6;
}
.container{
    width:400px;
    margin:auto;
    margin-top:60px;
    background:white;
    padding:30px;
    border-radius:12px;
}
select,button{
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

.btn-back{
    display:inline-block;
    margin-bottom:15px;
    text-decoration:none;
    background:#555;
    color:white;
    padding:8px 14px;
    border-radius:6px;
    font-size:14px;
}

.btn-back:hover{
    background:#333;
}
</style>
</head>

<body>

<div class="container">
    <a href="dashboard.php" class="btn-back">← Kembali ke Dashboard</a>
<h2>Buat Undangan Digital</h2>

<form method="POST">

<select name="id_tamu" required>
<option value="">-- Pilih Tamu --</option>

<?php
$where = "WHERE 1";

if(isset($_POST['filter'])){
    if(!empty($_POST['kategori'])){
        $kat = $_POST['kategori'];
        $where .= " AND kategori='$kat'";
    }

    if(!empty($_POST['cari'])){
        $cari = $_POST['cari'];
        $where .= " AND nama LIKE '%$cari%'";
    }
}

$tamu = mysqli_query($koneksi,"SELECT * FROM tamu $where");

while($row=mysqli_fetch_assoc($tamu)){
?>
<option value="<?= $row['id_tamu']; ?>">
<?= $row['nama']; ?> (<?= $row['kategori']; ?>)
</option>
<?php } ?>

</select>

<button type="submit" name="buat">Generate Undangan</button>

</form>

</div>

</body>
</html>