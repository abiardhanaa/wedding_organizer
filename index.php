<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Wedding Organizer Digital</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body{
    margin:0;
    font-family:'Segoe UI', sans-serif;
    background:linear-gradient(120deg,#f857a6,#ff5858);
    color:white;
}

header{
    padding:60px 20px;
    text-align:center;
}

header h1{
    font-size:42px;
    margin-bottom:10px;
}

header p{
    font-size:18px;
    opacity:0.9;
}

.btn{
    display:inline-block;
    margin-top:25px;
    padding:12px 30px;
    background:white;
    color:#ff4b6e;
    border-radius:30px;
    text-decoration:none;
    font-weight:bold;
    transition:0.3s;
}

.btn:hover{
    background:#ffe6ee;
}

section{
    padding:60px 20px;
    background:white;
    color:#333;
}

.features{
    max-width:1000px;
    margin:auto;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
}

.card{
    background:#fafafa;
    padding:25px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

footer{
    background:#222;
    color:#ccc;
    text-align:center;
    padding:20px;
}
</style>

</head>
<body>

<header>
    <h1>Wedding Organizer Digital</h1>
    <p>Mengelola Pernikahan Lebih Mudah, Cepat & Modern</p>
    <a href="auth/login.php" class="btn">Login</a>
</header>

<section>
<h2 style="text-align:center;">Fitur Unggulan</h2>
<br>

<div class="features">
    <div class="card">
        <h3>Manajemen Tamu</h3>
        <p>Kelola daftar tamu dengan mudah dan cepat.</p>
    </div>

    <div class="card">
        <h3>Undangan Digital</h3>
        <p>Buat undangan online lengkap dengan QR Code.</p>
    </div>

    <div class="card">
        <h3>Scan Kehadiran</h3>
        <p>Pantau tamu hadir melalui QR Code.</p>
    </div>

    <div class="card">
        <h3>Laporan Kehadiran</h3>
        <p>Lihat statistik tamu secara realtime.</p>
    </div>
</div>
</section>

<footer>
<p>© <?php echo date("Y"); ?> Wedding Organizer Digital</p>
</footer>

</body>
</html>