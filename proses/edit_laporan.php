<?php
session_start();
include "../config/database.php";

$id = $_GET['id'];
$data = mysqli_query($conn,"SELECT * FROM laporan WHERE id='$id'");
$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Edit Laporan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

/* Navbar */
.navbar{
background: rgba(0,0,0,0.7) !important;
backdrop-filter: blur(5px);
}

/* Card form */
.form-wrapper{
background:#e9ecef;
padding:25px;
border-radius:12px;
max-width:600px;
margin:auto;
}

/* Button */
.btn{
border-radius:50px;
padding:8px 20px;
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

<div class="form-wrapper shadow">

<h3 class="mb-4 text-center">Edit Laporan</h3>

<form method="POST">

<label class="fw-bold">Judul</label>
<input type="text" name="judul" class="form-control mb-3" value="<?php echo $d['judul']; ?>" required>

<label class="fw-bold">Deskripsi</label>
<textarea name="deskripsi" class="form-control mb-3" required><?php echo $d['deskripsi']; ?></textarea>

<div class="d-flex justify-content-between">

<a href="../admin/dashboard.php" class="btn btn-secondary">
Kembali
</a>

<button type="submit" name="update" class="btn btn-success">
Update
</button>

</div>

</form>

</div>

</div>

</body>
</html>

<?php

if(isset($_POST['update'])){

$judul = $_POST['judul'];
$deskripsi = $_POST['deskripsi'];

mysqli_query($conn,"UPDATE laporan SET
judul='$judul',
deskripsi='$deskripsi'
WHERE id='$id'");

echo "<script>
alert('Data berhasil diupdate');
window.location='../admin/dashboard.php';
</script>";

}

?>