<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sistem Pengaduan Masyarakat</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
/* Background Vanta Fog */
#vanta-bg{
  min-height: 100vh;
  color: white;
  overflow-x: hidden;
  position: relative;
}

/* Hero section */
.hero{
  padding-top: 220px;
  padding-bottom: 120px;
  position: relative;
  z-index: 1;
  text-align: center;
}

/* Navbar transparan agar Vanta terlihat */
.navbar{
  background: rgba(0,0,0,0.7) !important;
  backdrop-filter: blur(5px);
  position: relative;
  z-index: 2;
}

/* Hero teks */
.hero h1{
  font-weight: bold;
  font-size: 3rem;
}

.hero p{
  font-size: 1.2rem;
  color: #f0f0f0;
}

/* Tombol Mulai Lapor */
.hero a.btn-lg{
  padding: 1rem 2.5rem;
  font-size: 1.2rem;
  margin-top: 25px;
  border-radius: 50px; /* sama dengan navbar */
  background-color: #ff9800;
  border: none;
  transition: 0.3s;
}

.hero a.btn-lg:hover{
  background-color: #e68a00;
}

/* Tombol Login & Register di Navbar */
.navbar .btn{
  border-radius: 50px; /* samakan radius semua tombol */
  transition: 0.3s;
}

.navbar .btn:hover{
  opacity: 0.85;
}
</style>
</head>

<body id="vanta-bg">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark shadow">
  <div class="container">
    <a class="navbar-brand fw-bold">Pengaduan Masyarakat</a>
    <div>
      <a href="login.php" class="btn btn-outline-light me-2">Login</a>
      <a href="register.php" class="btn btn-success">Register</a>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<section class="hero">
  <div class="container">
    <div class="row align-items-center justify-content-center">
      <div class="col-md-8">
        <h1>Sistem Pengaduan Masyarakat</h1>
        <p>Laporkan masalah di lingkungan Anda dengan mudah dan cepat.</p>
        <a href="login.php" class="btn btn-lg">Mulai Lapor</a>
      </div>
    </div>
  </div>
</section>

<!-- Vanta.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r134/three.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/vanta@latest/dist/vanta.fog.min.js"></script>

<script>
VANTA.FOG({
  el: "#vanta-bg",
  mouseControls: true,
  touchControls: true,
  gyroControls: false,
  minHeight: 200.00,
  minWidth: 200.00,
  highlightColor: 0xe8a910,
  midtoneColor: 0xa21301,
  lowlightColor: 0x0,
  blurFactor: 0.63,
  speed: 2.30,
  zoom: 0.40
})
</script>

</body>
</html>