<?php
session_start();
if(!isset($_SESSION['user'])){
    header("location:../login.php");
    exit;
}
include "../config/database.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard Masyarakat</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

/* Navbar */
.navbar{
  background: rgba(0,0,0,0.7) !important;
  backdrop-filter: blur(5px);
}

/* Radius semua button */
.btn{
  border-radius:50px;
  padding:8px 20px;
}

/* Card laporan */
.card{
  border-radius: 20px;
  background: rgba(0,0,0,0.7);
  padding: 1.5rem;
  width: 100%;
  max-width: 300px;
  margin: 0 auto;
  text-align: center;
  color: white;
}

/* Judul card */
.card h5{
  font-size: 1.1rem;
  margin-bottom: 0.5rem;
}

/* Paragraf card */
.card p{
  font-size: 0.9rem;
  margin-bottom: 1rem;
}

/* Tombol card */
.card a.btn{
  font-weight: bold;
  font-size: 0.95rem;
}

/* Wrapper tabel */
.table-wrapper{
  background: #e9ecef;
  border-radius: 15px;
  padding: 1rem;
  margin-top: 2rem;
  overflow-x: auto;
}

/* Header tabel */
.table thead{
  background: #ced4da;
}

/* Isi tabel */
.table tbody tr{
  background: #f8f9fa;
}

/* Hover tabel */
.table tbody tr:hover{
  background: #dee2e6;
}

/* Text tabel */
.table th, .table td{
  color: #000;
  vertical-align: middle;
}

/* Badge status */
.badge{
  font-weight: bold;
}

/* Gambar */
img{
  border-radius: 8px;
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

<div class="container mt-4">

  <!-- Card Buat Laporan -->
  <div class="row justify-content-center">
    <div class="col-auto">
      <div class="card shadow">
        <h5>Buat Laporan</h5>
        <p>Laporkan masalah di lingkungan Anda</p>
        <a href="kirim_laporan.php" class="btn btn-primary w-100">Buat Laporan</a>
      </div>
    </div>
  </div>

  <!-- Tabel laporan -->
  <div class="table-wrapper shadow">
    <h4 class="mb-3">Daftar Laporan</h4>
    <table class="table table-bordered table-hover">
      <thead>
        <tr>
          <th>No</th>
          <th>Judul</th>
          <th>Deskripsi</th>
          <th>Tanggal Kejadian</th>
          <th>Lokasi Kejadian</th>
          <th>Foto</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
      <?php
      $no=1;
      $data = mysqli_query($conn,"SELECT * FROM laporan WHERE user_id='".$_SESSION['user']['id']."'");
      while($d=mysqli_fetch_array($data)){
      ?>
        <tr>
          <td><?php echo $no++; ?></td>
          <td><?php echo $d['judul']; ?></td>
          <td><?php echo $d['deskripsi']; ?></td>
          <td><?php echo $d['tanggal_kejadian']; ?></td>
          <td><?php echo $d['lokasi_kejadian']; ?></td>
          <td>
            <?php if($d['foto']!=""){ ?>
            <img src="../uploads/<?php echo $d['foto']; ?>" width="80" class="shadow">
            <?php }else{ echo "Tidak ada foto"; } ?>
          </td>
          <td>
            <span class="badge bg-warning text-dark">
              <?php echo $d['status']; ?>
            </span>
          </td>
        </tr>
      <?php } ?>
      </tbody>
    </table>
  </div>

</div>

</body>
</html>