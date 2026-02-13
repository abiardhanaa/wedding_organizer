<?php
session_start();
if(isset($_SESSION['login'])){
    header("Location: ../admin/dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login | Wedding Organizer Digital</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

body{
    margin:0;
    height:100vh;
    background:linear-gradient(120deg,#ff9a9e,#fad0c4);
    display:flex;
    justify-content:center;
    align-items:center;
}

.login-card{
    background:white;
    width:360px;
    padding:35px;
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

.login-card h2{
    text-align:center;
    margin-bottom:10px;
    color:#ff5a7a;
}

.login-card p{
    text-align:center;
    font-size:14px;
    color:#777;
    margin-bottom:25px;
}

.form-group{
    margin-bottom:18px;
}

.form-group label{
    font-size:14px;
}

.form-group input{
    width:100%;
    padding:10px;
    margin-top:5px;
    border-radius:8px;
    border:1px solid #ccc;
    outline:none;
}

.form-group input:focus{
    border-color:#ff5a7a;
}

.btn-login{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    background:#ff5a7a;
    color:white;
    font-size:16px;
    cursor:pointer;
    transition:0.3s;
}

.btn-login:hover{
    background:#ff2f5f;
}

.footer-text{
    margin-top:20px;
    text-align:center;
    font-size:13px;
    color:#888;
}
</style>
</head>

<body>

<div class="login-card">
    <h2>Wedding Organizer</h2>
    <p>Silakan login untuk melanjutkan</p>

    <form action="proses_login.php" method="POST">
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="Masukkan email" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password" required>
        </div>

        <button type="submit" class="btn-login">Login</button>
    </form>

    <div class="footer-text">
        © <?php echo date("Y"); ?> Wedding Organizer Digital
    </div>
</div>

</body>
</html>