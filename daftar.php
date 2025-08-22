<!DOCTYPE HTML>
<html>
<head>
    <title>Pendaftaran Akun Pengunjung</title>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <style>
      body {
        font-family: 'Segoe UI', sans-serif;
        background: radial-gradient(circle, rgba(43,159,220,1) 0%, rgba(0,179,237,1) 93%, rgba(0,212,255,1) 100%);
        padding-top: 30px;
      }
      .center {
        margin: 0 auto;
      }
      img {
        width: 25%;
      }
    </style>
</head>
<body>

<div class="container text-center center">
  <a href="index.php">
    <img src="images/logo-pantai-topejawa.jpg" class="img-fluid" style="width: 150px">
  </a>
  <p><br></p>
  
  <form action="proses-daftar.php" method="post">
      <div class="col-sm-4 mx-auto mt-3">
        <input type="text" class="form-control" name="namalengkap" placeholder="Nama Lengkap" required>
      </div>
      <div class="col-sm-4 mx-auto mt-3">
        <input type="text" class="form-control" name="alamat" placeholder="Alamat" required>
      </div>
      <div class="col-sm-4 mx-auto mt-3">
        <input type="text" class="form-control" name="noKTP" placeholder="No KTP" required>
      </div>
      <div class="col-sm-4 mx-auto mt-3">
        <select class="form-control" name="jeniskelamin" placeholder="Nomor Kontak" required>
        <option value="">Jenis Kelamin</option>
        <option value="perempuan">Perempuan</option>
        <option value="laki-laki">Laki-Laki</option>
      </select>
      </div>
      <div class="col-sm-4 mx-auto mt-3">
        <input type="text" class="form-control" name="nokontak" placeholder="Nomor Kontak" required>
      </div>
      <div class="col-sm-4 mx-auto mt-3">
        <input type="text" class="form-control" name="status" placeholder="Status" required>
      </div>
      <div class="col-sm-4 mx-auto mt-3">
        <input type="password" class="form-control" name="password" placeholder="Password" required>
      </div>
      <div class="col-sm-4 mx-auto mt-3">
        <button type="submit" class="btn btn-success w-100">Daftar</button>
      </div>
      <div class="col-sm-4 mx-auto mt-3">
        <p style="color: white;">Sudah punya akun? <a href="index.php" style="color: #ffd700;">Masuk di sini</a></p>
      </div>
  </form>
</div>

</body>
</html>
