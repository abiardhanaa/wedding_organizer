<?php
error_reporting(E_ALL);
ini_set('display_errors',1);

session_start();
include "../config/koneksi.php";

$email    = $_POST['email'];
$password = $_POST['password'];

$query = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$email'");
$user  = mysqli_fetch_assoc($query);

if($user){

    if(password_verify($password, $user['password'])){

        $_SESSION['login'] = true;
        $_SESSION['id']    = $user['id'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role']  = $user['role'];

        header("Location: ../admin/dashboard.php");
        exit;

    }else{
        echo "<script>alert('Password salah');window.location='login.php';</script>";
    }

}else{
    echo "<script>alert('Email tidak ditemukan');window.location='login.php';</script>";
}
?>