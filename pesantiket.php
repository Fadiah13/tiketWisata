  <?php
  session_start();
	require 'koneksi.php';
	?> 
<!DOCTYPE html>
<html>
<head>
  <title>Pemesanan Tiket Wisata Pantai</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">

  <style>
    body {
      background: radial-gradient(circle, #2b9fdc 0%, #00b3ed 93%, #00d4ff 100%);
      font-family: 'Segoe UI', sans-serif;
      padding-top: 30px;
    }
    .container {
      background: white;
      border-radius: 10px;
      padding: 30px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    h3 {
      margin-top: 30px;
    }
  </style>
</head>
<body>

      <div class="col-md col-sm-3 mt-4 text-right">
      <p>	<button type="button" class="btn btn-info" onclick=location.href='beranda-baru.php'>< Kembali ke beranda</button> <p>
      </div>

<div class="container">
  <h2 class="text-center">Form Pemesanan Tiket Wisata Pantai TopeJawa</h2>
  <form action="proses-pesantiket.php" method="post">
    
    <!-- Bagian 1: Data Pengunjung -->
    <h3>1. Data Pengunjung</h3>
    <div class="form-group">
      <label>Nama Lengkap</label>
      <input type="text" class="form-control" name="namalengkap" required>
    </div>
    <div class="form-group">
      <label>Nomor Kontak</label>
      <input type="text" class="form-control" name="nokontak" required>
    </div>
    <div class="form-group">
      <label>Alamat</label>
      <textarea class="form-control" name="alamat" rows="2" required></textarea>
    </div>

    <!-- Bagian 2: Tiket -->
    <h3>2. Pemesanan Tiket</h3>
    <div class="form-group">
      <label>Tanggal Kunjungan</label>
      <input type="date" class="form-control" name="tanggalkunjungan" required>
    </div>
    <div class="form-row">
      <div class="form-group col-md-6">
        <label>Jumlah Dewasa</label>
        <input type="number" class="form-control" name="tiketdewasa" min="0" required>
      </div>
      <div class="form-group col-md-6">
        <label>Jumlah Anak-anak</label>
        <input type="number" class="form-control" name="tiketanak" min="0" required>
      </div>
    </div>
    <div class="form-group">
      <label>Jenis Tiket</label>
      <select class="form-control" name="pilihpenginapan" required>
        <option value="">-- Pilih --</option>
        <option value="Tiket Masuk">Tiket Masuk</option>
        <option value="Penginapan">Penginapan</option>
      </select>
    </div>

    <!-- Bagian 3: Opsi Penginapan -->
    <div id="penginapan-options" style="display: none;">
      <h3>3. Detail Penginapan</h3>
      <div class="form-group">
        <label>Lantai</label>
        <select class="form-control" name="lantai">
          <option value="">-- Pilih Lantai --</option>
          <option value="1">Lantai 1</option>
          <option value="2">Lantai 2</option>
        </select>
      </div>
      <div class="form-group">
        <label>View</label>
        <select class="form-control" name="view">
          <option value="">-- Pilih View --</option>
          <option value="Pantai">Pantai</option>
          <option value="Taman">Taman</option>
        </select>
      </div>
      <div class="form-group">
        <label>Tipe Waktu</label>
        <select class="form-control" name="tipewaktu">
          <option value="">-- Pilih Waktu --</option>
          <option value="Siang">Siang</option>
          <option value="Malam">Malam</option>
        </select>
      </div>
    </div>

    <!-- Bagian 4: Pembayaran -->
    <h3>4. Pembayaran</h3>
    <div class="form-group">
      <label>Metode Pembayaran</label>
      <select class="form-control" name="metodepembayaran" required>
        <option value="">-- Pilih --</option>
        <option value="Transfer Bank">Transfer Bank</option>
        <option value="QRIS">QRIS</option>
      </select>
    </div>

    <button type="submit" class="btn btn-primary btn-block">Pesan Tiket</button>
  </form>
</div>

<script>
  // Tampilkan bagian penginapan jika pilihannya adalah "Penginapan"
  document.querySelector('select[name="pilihpenginapan"]').addEventListener('change', function () {
    const penginapanSection = document.getElementById('penginapan-options');
    if (this.value === 'Penginapan') {
      penginapanSection.style.display = 'block';
    } else {
      penginapanSection.style.display = 'none';
      penginapanSection.querySelectorAll('select').forEach(input => input.value = '');
    }
  });
</script>
</body>
</html>
