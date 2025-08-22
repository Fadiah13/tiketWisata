<!DOCTYPE HTML>
<html>
<head>
    <title>Pemesanan Tiket Wisata</title>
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
    font-family: 'Segoe UI', sans-serif;
    padding-top:50px;
    background: rgb(43,159,220);
    background: radial-gradient(circle, rgba(43,159,220,1) 0%, rgba(0,179,237,1) 93%, rgba(0,212,255,1) 100%);
  }
  div.center {
    margin: 0 auto;
  }

  .footer {
     position: fixed;
     left: 0;
     bottom: 0;
     width: 100%;
     color: white;
     text-align: center;
  }

  img {
    width: 25%;
  }

</style>
</head>
<body>
    <?php
    require 'koneksi.php';
    ?>
    <div class="container text-center center">
      <a href="index.php">
      <center><img src="images/logo-pantai-topejawa.jpg" class="img-fluid" style="width: 200px"></center>
    </a><p><p>
      <form action="masuk-beranda.php" method="post">
          <div class="col-xs-10 col-md-3 center">
            <label for="selectionType" style="color:white;">Masuk Sebagai</label>
            <select class="form-control input-small" name="kategori" id="selectionType">
                <option value="2">Pengunjung</option>
                <option value="1">Admin</option>
            </select>
          </div>
            <div class="col-sm-3 mt-3 center">
              <input type="text" class="form-control" name="identitas" placeholder="Nomor Kontak" required="" id="inputBox">
            </div>
            <div class="col-sm-3 mt-3 center">
                <input type="password" class="form-control" name="sandi" placeholder="Password" required="">
            </div>
            <div class="col-sm-3 mt-3 center">
                <button type="submit" class="btn btn-success w-100">Masuk</button>
            </div>
            <div class="col-sm-3 mt-3 center">
              <p style="color: white;">Belum punya akun? <a href="daftar.php" style="color: #ffd700;">Daftar di sini</a></p>
            </div>
        </form>
    </div>
    <div class="footer">
      <p>© 2025 Wisata Pantai Topejawa </p>
    </div>
        <script>
        const placeholderText = {
            "Pengunjung": "Masukkan No Kontak",
            "Admin": "Masukkan Username"
        };

        document.getElementById("selectionType").addEventListener("change", function () {
            const selected = this.options[this.selectedIndex].text;
            const inputBox = document.getElementById("inputBox");
            if (placeholderText[selected]) {
                inputBox.placeholder = placeholderText[selected];
            }
        });
    </script>
</body>
</html>
