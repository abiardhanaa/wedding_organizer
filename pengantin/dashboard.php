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
<title>Dashboard Pengantin</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body{
    margin:0;
    font-family:'Segoe UI', sans-serif;
    background:#f4f6f9;
}

/* Header */
.header{
    background:linear-gradient(120deg,#ff9a9e,#fad0c4);
    padding:30px;
    color:white;
}

.header h2{
    margin:0;
}

.logout{
    float:right;
    color:white;
    text-decoration:none;
    font-weight:bold;
}

/* Content */
.content{
    padding:30px;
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
    font-size:26px;
    color:#ff5a7a;
}

.card p{
    margin-top:10px;
    color:#777;
}

/* Table */
table{
    width:100%;
    border-collapse:collapse;
    background:white;
    margin-top:30px;
    border-radius:10px;
    overflow:hidden;
}

th,td{
    padding:12px;
    border-bottom:1px solid #ddd;
}

th{
    background:#ff5a7a;
    color:white;
}

</style>
</head>

<body>

<div class="header">
    <h2>Dashboard Pengantin</h2>
    <a href="../auth/logout.php" class="logout">Logout</a>
    <p>Selamat datang, <?php echo $_SESSION['email']; ?></p>
</div>

<div class="content">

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
</div>

<h3 style="margin-top:40px;">Daftar Kehadiran Tamu</h3>

<table>
<tr>
    <th>Nama Tamu</th>
    <th>Email</th>
    <th>Status</th>
</tr>

<tr>
    <td>Contoh Tamu</td>
    <td>tamu@email.com</td>
    <td>Hadir</td>
</tr>

</table>

</div>

</body>
</html>