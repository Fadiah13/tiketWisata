<!DOCTYPE html>
<html>
<head>
    <title>Daftar Harga Tiket & Penginapan</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <style>
        body {
            background: rgb(43,159,220);
    background: radial-gradient(circle, rgba(43,159,220,1) 0%, rgba(0,179,237,1) 93%, rgba(0,212,255,1) 100%);
    font-family: 'Segoe UI', sans-serif;
    color: white;
        }
        h3 {
            margin-top: 40px;
        }
        table {
            background: white;
        }
    </style>
</head>
<body>
<div class="col-md col-sm-3 mt-4 text-right">
      <p>	<button type="button" class="btn btn-info" onclick=location.href='beranda-baru.php'>< Kembali ke beranda</button> <p>
      </div>
<div class="container">
    <h3>Harga Tiket Masuk</h3>
    <table class="table table-bordered">
        <thead class="thead-light">
            <tr>
                <th>Jenis</th>
                <th>Harga</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Dewasa</td>
                <td>Rp. 35.000</td>
            </tr>
            <tr>
                <td>Anak-anak</td>
                <td>Rp. 20.000</td>
            </tr>
        </tbody>
    </table>

    <h3>Harga Penginapan</h3>
    <table class="table table-bordered">
        <thead class="thead-light">
            <tr>
                <th>Lantai</th>
                <th>View</th>
                <th>Harga</th>
            </tr>
        </thead>
        <tbody>
            <tr><td>1</td><td>View Pantai</td><td>Rp. 560.000</td></tr>
            <tr><td>1</td><td>View Gunung</td><td>Rp. 350.000</td></tr>
            <tr><td>2</td><td>View Gunung</td><td>Rp. 670.000</td></tr>
            <tr><td>2</td><td>View Pantai</td><td>Rp. 790.000</td></tr>
        </tbody>
    </table>
</div>

</body>
</html>
