<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location: ../auth/login.php");
    exit;
}

include "../config/koneksi.php";

// Hapus data
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($koneksi,"DELETE FROM tamu WHERE id_tamu='$id'");
    header("Location: data_tamu.php");
}

// Tambah data
if(isset($_POST['simpan'])){
    $nama  = $_POST['nama'];
    $email = $_POST['email'];
    $hp    = $_POST['no_hp'];

    mysqli_query($koneksi,"INSERT INTO tamu (nama,email,no_hp,status_hadir) 
                            VALUES ('$nama','$email','$hp','belum')");
    header("Location: data_tamu.php");
}

// Ambil data
$data = mysqli_query($koneksi,"SELECT * FROM tamu ORDER BY id_tamu DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<title>Data Tamu</title>


<style>
body{
    font-family:'Segoe UI',sans-serif;
    background:#f4f6f9;
}

.container{
    width:90%;
    margin:auto;
}

h2{
    margin-top:20px;
}

form{
    background:white;
    padding:20px;
    border-radius:10px;
    margin-bottom:30px;
}

input{
    padding:10px;
    margin:5px;
}

button{
    padding:10px 15px;
    background:#ff5a7a;
    border:none;
    color:white;
    border-radius:6px;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
}

th,td{
    padding:12px;
    border:1px solid #ddd;
}

th{
    background:#ff5a7a;
    color:white;
}

a{
    color:red;
    text-decoration:none;
}
.btn-edit{
    background:#ffc107;
    color:black;
    padding:8px 10px;
    border-radius:6px;
    text-decoration:none;
    margin-right:10px;
}

.btn-hapus{
    background:#dc3545;
    color:white;
    padding:8px 10px;
    border-radius:6px;
    text-decoration:none;
}

.btn-edit:hover{
    background:#e0a800;
}

.btn-hapus:hover{
    background:#c82333;
}
</style>

</head>
<body>

<div class="container">

<h2>Data Tamu</h2>
<a href="dashboard.php">⬅ Kembali ke Dashboard</a>

<form method="POST">
    <input type="text" name="nama" placeholder="Nama Tamu" required>
    <input type="email" name="email" placeholder="Email">
    <input type="text" name="no_hp" placeholder="No HP">
    <button type="submit" name="simpan">Tambah Tamu</button>
</form>

<table>
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Email</th>
    <th>No HP</th>
    <th>Status Hadir</th>
    <th>Aksi</th>
</tr>

<?php
$no=1;
while($row=mysqli_fetch_assoc($data)){
?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['nama']; ?></td>
    <td><?= $row['email']; ?></td>
    <td><?= $row['no_hp']; ?></td>
    <td><?= $row['status_hadir']; ?></td>
    <td align="center">
    <a href="edit_tamu.php?id=<?= $row['id_tamu']; ?>" 
       class="btn-edit">
       <i class="fa-solid fa-pen"></i>
    </a>

    <a href="hapus_tamu.php?id=<?= $row['id_tamu']; ?>" 
       onclick="return confirm('Hapus data ini?')" 
       class="btn-hapus">
       <i class="fa-solid fa-trash"></i>
    </a>
</td>
    </td>
</tr>
<?php } ?>

</table>

</div>

</body>
</html>