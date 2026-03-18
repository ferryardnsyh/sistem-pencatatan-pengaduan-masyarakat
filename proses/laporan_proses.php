<?php
session_start();
include "../config/database.php";

if(!isset($_SESSION['user'])){
    header("location:../login.php");
    exit;
}

$user_id         = $_SESSION['user']['id'];
$judul           = trim($_POST['judul']);
$deskripsi       = trim($_POST['deskripsi']);
$tanggal_kejadian = $_POST['tanggal_kejadian'];
$lokasi_kejadian  = trim($_POST['lokasi_kejadian']);

// Handle upload foto
$foto = NULL;
if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0){
    $folder = "../uploads/";
    $filename = time() . "_" . basename($_FILES['foto']['name']);
    move_uploaded_file($_FILES['foto']['tmp_name'], $folder . $filename);
    $foto = $filename;
}

// Simpan ke database
$query = "INSERT INTO laporan 
(user_id, judul, deskripsi, tanggal_kejadian, lokasi_kejadian, foto, status) 
VALUES 
('$user_id', '$judul', '$deskripsi', '$tanggal_kejadian', '$lokasi_kejadian', '$foto', 'Menunggu')";

if(mysqli_query($conn, $query)){
    echo "<script>alert('Laporan berhasil dikirim');window.location='../masyarakat/dashboard.php';</script>";
}else{
    echo "<script>alert('Gagal mengirim laporan');window.history.back();</script>";
}
?>