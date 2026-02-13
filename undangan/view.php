<?php
include "../config/koneksi.php";

$id = $_GET['id'];

$query = mysqli_query($koneksi,"
SELECT tamu.nama 
FROM tamu 
WHERE id_tamu='$id'
");

$tamu = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Undangan Pernikahan</title>

<style>
body{
    margin:0;
    min-height:100vh;
    background:linear-gradient(120deg,#ff9a9e,#fad0c4);
    font-family:'Georgia', serif;
    display:flex;
    justify-content:center;
    align-items:center;
}

.card{
    background:white;
    width:90%;
    max-width:520px;
    padding:50px 30px;
    text-align:center;
    border-radius:25px;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

.title{
    font-size:34px;
    color:#b84b5a;
}

.subtitle{
    font-size:16px;
    margin-top:10px;
}

.name{
    font-size:28px;
    font-weight:bold;
    margin:15px 0;
}

.couple{
    font-size:40px;
    color:#ff5a7a;
    margin:25px 0;
}

.details{
    font-size:16px;
    line-height:1.8;
}

.footer{
    margin-top:30px;
    font-size:14px;
}
</style>
</head>

<body>

<div class="card">

<div class="title">Undangan Pernikahan</div>

<div class="subtitle">Kepada Yth:</div>
<div class="name"><?= $tamu['nama']; ?></div>

<div style="margin-top:30px;">
    <p><b>QR Kehadiran</b></p>

    <img 
    src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=<?= $id ?>"
    alt="QR Code">

    <p style="font-size:13px;">Tunjukkan QR ini saat datang ke acara</p>
</div>

<p>Dengan penuh rasa syukur, kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri pernikahan kami</p>

<div class="couple">Andi & Siti</div>

<div class="details">
📅 Minggu, 12 Desember 2026 <br>
⏰ 10.00 WIB - Selesai <br>
📍 Gedung Serbaguna Bahagia
</div>

<div class="footer">
Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir.
</div>

</div>

</body>
</html>