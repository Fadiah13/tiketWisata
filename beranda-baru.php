<?php
session_start();
require 'koneksi.php';
?>
<!DOCTYPE HTML>
<html>
<head>
    <title>Beranda</title>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Bootstrap -->
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>

<!-- Flot Charts (opsional jika memang digunakan) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/flot/0.8.3/jquery.flot.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/flot/0.8.3/jquery.flot.resize.min.js"></script>
    <style>
  body {
    /* background-image: url("http://www.banggaberubah.com/assets/article_image/original/UMN_1.png");
    background-color: #cccccc;
    background-size: 100%;
    background-color: #086197; */
    background: rgb(43,159,220);
    background: radial-gradient(circle, rgba(43,159,220,1) 0%, rgba(0,179,237,1) 93%, rgba(0,212,255,1) 100%);
    font-family: 'Segoe UI', sans-serif;
    color: white;
  }

  img {
    height: 60px;
    width: 60px;
  }

  img:hover {
  transform: scale(1.5); /* (150% zoom - Note: if the zoom is too large, it will go outside of the viewport) */
  }

  .spasi {
    height: 50px;
    width: 100%;
  }

  .atas {
    padding-top: 50px;
    text-align:center;
    padding-bottom: 60px;
  }

  .footer {
     position: fixed;
     left: 0;
     bottom: 0;
     width: 100%;
     color: white;
     text-align: center;
  }

  </style>
</head>
<body>
  <div class="atas">
    <center>
      <img src="images/logo-pantai-topejawa.jpg" class="img-fluid" style="width: 150px">
      <h2>Wisata Pantai TopeJawa Takalar
    </center>
  </div>
    <div class="container">
    <div class="row">
    <div class="col-sm col-md-2 col-lg-3 mt-3 text-center">
    <a href="pesantiket.php">
    <img src="images/book.png" class="img-fluid" alt="Responsive image" onclick="location.href='pesantiket.php';">
    </a>
    <p><h4>Pesan Tiket</h4>
    </div>
    <div class="col-sm col-md-2 col-lg-3 mt-3 text-center">
    <a href="cetaktiket.php">
    <img src="images/lihattiket.png" class="img-fluid" alt="Responsive image">
    </a>
    <p><h4>Lihat Tiket</h4>
    </div>
    <div class="col-sm col-md-2 col-lg-3 mt-3 text-center">
    <a href="daftarharga.php">
    <img src="images/price.png" class="img-fluid" alt="Responsive image">
    </a>
    <p><h4>Daftar Harga <br>Tiket</h4>
    </div>
    <div class="col-sm col-md-2 col-lg-3 mt-3 text-center">
    <a href="keluar.php" onclick="confirmLogout()">
    <img src="images/logout.png" class="img-fluid" alt="Responsive image">
    </a>
    <p><h4>Log Out</h4>
    
    </div>
  </div>
</div>


<script>
function confirmLogout() {
    if (confirm("Apakah Anda yakin ingin keluar?")) {
        window.location.href = "keluar.php";
    }
}
</script>
<div class="footer">
  <p>© 2025 Wisata Pantai Topejawa</p>
</div>
</body>
</html>
