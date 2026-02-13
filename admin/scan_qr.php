<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Scan Kehadiran</title>
<script src="https://unpkg.com/html5-qrcode"></script>

<style>
body{
    font-family:Segoe UI;
    background:#f3f4f6;
}
.container{
    width:400px;
    margin:50px auto;
    background:white;
    padding:25px;
    border-radius:12px;
    text-align:center;
}
#reader{
    width:100%;
}
.btn-back{
    display:inline-block;
    margin-bottom:15px;
    background:#555;
    color:white;
    padding:8px 12px;
    border-radius:6px;
    text-decoration:none;
}
</style>
</head>

<body>

<div class="container">

<a href="dashboard.php" class="btn-back">← Kembali</a>

<h2>Scan QR Kehadiran</h2>

<div id="reader"></div>

<div id="result"></div>

</div>

<script>
function onScanSuccess(decodedText) {

    fetch("proses_scan.php?kode=" + decodedText)
    .then(res => res.text())
    .then(data => {
        document.getElementById("result").innerHTML = data;
    });
}

var html5QrcodeScanner = new Html5QrcodeScanner(
    "reader",
    { fps: 10, qrbox: 250 }
);

html5QrcodeScanner.render(onScanSuccess);
</script>

</body>
</html>