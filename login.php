<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login - Sistem Pengaduan Masyarakat</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
/* Background Vanta Fog */
#vanta-bg{
  min-height: 100vh;
  position: relative;
  color: white;
  overflow-x: hidden;
}

/* Container login */
.login-container{
  padding-top: 200px; /* geser form agak ke bawah */
  text-align: center;
  position: relative;
  z-index: 1;
}

/* Card login */
.card{
  background: rgba(0,0,0,0.7); /* transparan supaya Vanta terlihat */
  border-radius: 20px;
}

.card h3{
  color: #fff;
}

/* Input form */
.card input.form-control{
  border-radius: 50px; /* samakan radius tombol */
  padding: 0.75rem 1rem;
}

/* Tombol Login */
.card button.btn{
  border-radius: 50px; /* samakan radius tombol */
  background-color: #ff9800;
  border: none;
  font-size: 1.1rem;
  padding: 0.75rem 0;
  transition: 0.3s;
}

.card button.btn:hover{
  background-color: #e68a00;
}
</style>
</head>

<body id="vanta-bg">

<div class="login-container">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-4">
        <div class="card shadow">
          <div class="card-body">
            <h3 class="text-center mb-4">Login</h3>
            <form action="proses/login_proses.php" method="POST">
              <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
              <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
              <button class="btn w-100">Login</button>
            </form>
            <p class="mt-3 text-white">Belum punya akun? <a href="register.php" class="text-warning">Daftar</a></p>
          </div>
        </div>
      </div>
    </div>
  </div>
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