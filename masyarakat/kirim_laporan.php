<?php
session_start();
if(!isset($_SESSION['user'])){
    header("location:../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Kirim Laporan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

/* Navbar */
.navbar{
background: rgba(0,0,0,0.7) !important;
backdrop-filter: blur(5px);
}

/* Card Form */
.form-card{
background:#e9ecef;
padding:2rem;
border-radius:15px;
max-width:600px;
margin:auto;
}

/* Input */
.form-control{
border-radius:8px;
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
Halo, <?php echo $_SESSION['user']['nama']; ?> |
<a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
</div>

</div>
</nav>

<div class="container mt-5">

<div class="form-card shadow">

<h4 class="mb-4 text-center">Buat Laporan</h4>

<form action="../proses/laporan_proses.php" method="POST" enctype="multipart/form-data">

<label class="fw-bold">Judul</label>
<input type="text" name="judul" class="form-control mb-3" placeholder="Judul laporan" required>

<label class="fw-bold">Deskripsi</label>
<textarea name="deskripsi" class="form-control mb-3" rows="4" placeholder="Jelaskan masalah yang terjadi..." required></textarea>

<label class="fw-bold">Tanggal Kejadian</label>
<input type="date" name="tanggal_kejadian" class="form-control mb-3" required>

<label class="fw-bold">Lokasi Kejadian</label>
<input type="text" name="lokasi_kejadian" class="form-control mb-3" placeholder="Contoh: Jalan Raya Sukabumi No.10" required>

<label class="fw-bold">Foto (Opsional)</label>
<input type="file" name="foto" class="form-control mb-4" accept="image/*">

<div class="d-flex justify-content-between">

<a href="dashboard.php" class="btn btn-secondary">
Kembali
</a>

<button type="submit" class="btn btn-success">
Kirim Laporan
</button>

</div>

</form>

</div>

</div>

</body>
</html>