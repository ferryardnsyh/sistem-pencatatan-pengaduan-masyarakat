<?php
session_start();
include "../config/database.php";

$nama = $_POST['nama'];
$email = $_POST['email'];
$password = md5($_POST['password']); // password disimpan dalam MD5
$role = 'masyarakat'; // default semua register sebagai masyarakat

// Cek email sudah ada atau belum
$cek = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
if(mysqli_num_rows($cek) > 0){
    echo "<script>alert('Email sudah terdaftar');window.location='../register.php';</script>";
    exit;
}

// Simpan ke database
mysqli_query($conn,"INSERT INTO users (nama,email,password,role) VALUES ('$nama','$email','$password','$role')");

// Redirect ke login
echo "<script>alert('Registrasi berhasil');window.location='../login.php';</script>";
?>