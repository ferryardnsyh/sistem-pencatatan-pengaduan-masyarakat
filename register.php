<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Register - Sistem Pengaduan Masyarakat</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
/* Background Vanta Fog */
#vanta-bg{
  min-height: 100vh;
  position: relative;
  color: white;
  overflow-x: hidden;
  display: flex;
  justify-content: center;
  align-items: center; /* vertikal center */
}

/* Card register */
.card{
  background: rgba(0,0,0,0.7); /* transparan supaya Vanta terlihat */
  border-radius: 20px;
  padding: 2rem;
  width: 100%;
  max-width: 450px;
}

.card h3{
  color: #fff;
  margin-bottom: 1.5rem;
}

/* Input form */
.card input.form-control{
  border-radius: 50px; /* samakan radius tombol */
  padding: 0.75rem 1rem;
  margin-bottom: 1rem;
}

/* Tombol Daftar */
.card button.btn{
  border-radius: 50px; /* sama dengan tombol landing page dan login */
  background-color: #ff9800;
  border: none;
  font-size: 1.1rem;
  padding: 0.75rem 0;
  width: 100%;
  transition: 0.3s;
}

.card button.btn:hover{
  background-color: #e68a00;
}

/* Link login */
.card p{
  color: #fff; /* teks utama jadi putih */
  margin-top: 1rem;
}
.card p a{
  color: #ff9800; /* link tetap oranye */
  font-weight: bold;
  text-decoration: none;
}
.card p a:hover{
  color: #e68a00;
}
</style>
</head>

<body id="vanta-bg">

<div class="card shadow">
  <h3 class="text-center">Register Akun</h3>

  <form action="proses/register_proses.php" method="POST">
    <input type="text" name="nama" class="form-control" placeholder="Nama" required>
    <input type="email" name="email" class="form-control" placeholder="Email" required>
    <input type="password" name="password" class="form-control" placeholder="Password" required>
    <button class="btn mt-3">Daftar</button>
  </form>

  <p class="text-center">Sudah punya akun? <a href="login.php">Login di sini</a></p>
</div>

<!-- Vanta.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r134/three.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/vanta@latest/dist/vanta.fog.min.js"></script>

<script>
VANTA.FOG({
  el: "#vanta-bg",
  mouseControls: true,
  touchControls: true,
  gyroControls: false,
  minHeight: 200,
  minWidth: 200,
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