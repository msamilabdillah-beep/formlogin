<!DOCTYPE html>
<?php
  session_start();
  if(!isset($_SESSION['email'])){
    header('Location: index.php');
  }
?>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Masuk Akun</title>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css" />
    <link rel="stylesheet" type="text/css" href="fontawesome/css/font-awesome.min.css">
    <script src="js/bootstrap.bundle.min.js"></script>
  </head>
  <body>
    <div class="container-fluid">
      <div class="text-center px-4 py-5">
        <img class="d-block mx-auto mb-3" src="assets/iconbc.jpeg" width="200" height="125">
        <span class="badge rounded-pill text-bg-primary mb-0">
          Selamat Datang
          <?php
            echo $_SESSION['email']
          ?>
        </span>
        <h1 class="fw-bold text-body-emphasis mt-0">Next Gen Web Developer</h1>
        <div class=" col-lg-6 mx-auto">
          <p class="lead">
          Halaman utama setelah Pengguna masuk Menggunakan akun yang sudah terdaftar pada penyimpanan webiste
          </p>
        </div>
        <a href="logout.php" class="btn btn-danger mt-3">
          <i class="fa fa-sign-out"></i>
          Keluar
        </a>
      </div>
    </div>
  </body>
</html>
