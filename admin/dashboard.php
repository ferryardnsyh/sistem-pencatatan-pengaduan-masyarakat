<?php
session_start();
if(!isset($_SESSION['user'])){
    header("location:../login.php");
    exit;
}

include "../config/database.php";
?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

/* Navbar */
.navbar{
background: rgba(0,0,0,0.7) !important;
backdrop-filter: blur(5px);
}

/* Table wrapper */
.table-wrapper{
background:#e9ecef;
padding:20px;
border-radius:12px;
}

/* Button radius */
.btn{
border-radius:50px;
padding:6px 18px;
}

</style>

</head>

<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark shadow">
<div class="container">

<a class="navbar-brand fw-bold">Pengaduan Masyarakat</a>

<div class="text-white">
Admin |
<a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
</div>

</div>
</nav>

<div class="container mt-5">

<div class="table-wrapper shadow">

<h4 class="mb-3">Data Laporan Masyarakat</h4>

<table class="table table-bordered table-striped">

<thead class="table-secondary">
<tr>
<th>No</th>
<th>Judul</th>
<th>Deskripsi</th>
<th>Tanggal Kejadian</th>
<th>Lokasi Kejadian</th>
<th>Foto</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php

$no=1;
$data=mysqli_query($conn,"SELECT * FROM laporan");

while($d=mysqli_fetch_array($data)){

?>

<tr>

<td><?php echo $no++; ?></td>

<td><?php echo $d['judul']; ?></td>

<td><?php echo $d['deskripsi']; ?></td>

<td><?php echo $d['tanggal_kejadian']; ?></td>

<td><?php echo $d['lokasi_kejadian']; ?></td>

<td>

<?php
if($d['foto']!=""){
?>

<img src="../uploads/<?php echo $d['foto']; ?>" width="80" class="rounded shadow">

<?php
}else{
echo "Tidak ada foto";
}
?>

</td>

<td>

<?php
$status = $d['status'];

if($status=="Menunggu"){
echo "<span class='badge bg-warning text-dark'>Menunggu</span>";
}elseif($status=="Diproses"){
echo "<span class='badge bg-primary'>Diproses</span>";
}elseif($status=="Selesai"){
echo "<span class='badge bg-success'>Selesai</span>";
}else{
echo "<span class='badge bg-warning text-dark'>$status</span>";
}
?>

</td>

<td>

<a href="../proses/edit_laporan.php?id=<?php echo $d['id']; ?>" class="btn btn-primary btn-sm">Edit</a>

<a href="../proses/hapus_laporan.php?id=<?php echo $d['id']; ?>" 
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin hapus laporan?')">Hapus</a>

<a href="../proses/acc_laporan.php?id=<?php echo $d['id']; ?>" 
class="btn btn-success btn-sm">ACC</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</body>
</html>