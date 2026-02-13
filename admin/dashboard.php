<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body{
    margin:0;
    font-family:'Segoe UI', sans-serif;
    background:#f4f6f9;
}

/* Sidebar */
.sidebar{
    position:fixed;
    left:0;
    top:0;
    width:230px;
    height:100%;
    background:#ff5a7a;
    color:white;
    padding:20px;
}

.sidebar h2{
    text-align:center;
    margin-bottom:30px;
}

.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:12px;
    border-radius:8px;
    margin-bottom:10px;
}

.sidebar a:hover{
    background:rgba(255,255,255,0.2);
}

/* Content */
.content{
    margin-left:250px;
    padding:30px;
}

.header{
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
    margin-bottom:25px;
}

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
}

.card{
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    text-align:center;
}

.card h3{
    margin:0;
    font-size:22px;
    color:#ff5a7a;
}

.card p{
    margin-top:10px;
    color:#777;
}
</style>

</head>

<body>

<!-- Sidebar -->
<div class="sidebar">
    <h2>Wedding Admin</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="data_tamu.php">Data Tamu</a>
    <a href="undangan.php">Undangan Digital</a>
    <a href="scan_qr.php">Scan Kehadiran</a>
    <a href="../auth/logout.php">Logout</a>
</div>

<!-- Content -->
<div class="content">

<div class="header">
    <h2>Selamat Datang, <?php echo $_SESSION['role']; ?> 👋</h2>
    <p>Kelola sistem Wedding Organizer Digital</p>
</div>

<div class="cards">
    <div class="card">
        <h3>120</h3>
        <p>Total Tamu</p>
    </div>

    <div class="card">
        <h3>85</h3>
        <p>Tamu Hadir</p>
    </div>

    <div class="card">
        <h3>35</h3>
        <p>Belum Hadir</p>
    </div>

    <div class="card">
        <h3>QR</h3>
        <p>Undangan Digital</p>
    </div>
</div>

</div>

</body>
</html>