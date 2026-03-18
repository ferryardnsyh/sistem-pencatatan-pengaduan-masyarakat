<?php
session_start();
include "../config/database.php";

$email = $_POST['email'];
$password = md5($_POST['password']); // pakai MD5 sesuai database

$query = mysqli_query($conn,"SELECT * FROM users WHERE email='$email' AND password='$password'");
$data = mysqli_fetch_assoc($query);

if($data){
    $_SESSION['user'] = $data;
    if($data['role']=="admin"){
        header("location:../admin/dashboard.php");
    }else{
        header("location:../masyarakat/dashboard.php");
    }
}else{
    echo "<script>alert('Login gagal, email atau password salah');window.location='../login.php';</script>";
}
?>