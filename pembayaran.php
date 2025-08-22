<?php
session_start();
require 'koneksi.php';

// Cek apakah user login
if (!isset($_SESSION['penggunaID']) || $_SESSION['role'] !== 'pengunjung') {
    echo "<script>alert('Silakan login terlebih dahulu'); window.location='index.php';</script>";
    exit();
}

$pengunjung_id = $_SESSION['penggunaID'];

// Ambil ID pemesanan dari URL
if (!isset($_GET['id'])) {
    echo "<script>alert('ID tidak ditemukan'); window.location='pesantiket.php';</script>";
    exit();
}
$id = $_GET['id'];

// Ambil data pemesanan milik pengunjung yang login
$sql = "SELECT * FROM pesantiket WHERE id = ? AND pengunjung_id = ?";
$stmt = $koneksi->prepare($sql);
if (!$stmt) {
    die("Query prepare gagal: " . $koneksi->error);
}
$stmt->bind_param("ii", $id, $pengunjung_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "<script>alert('Data tidak ditemukan atau bukan milik Anda'); window.location='index.php';</script>";
    exit();
}
$data = $result->fetch_assoc();
$metode = $data['metodepembayaran'] ?? 'Tidak diketahui';
$status = $data['status'] ?? 'belum bayar';
$total  = $data['totalbayar'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Halaman Pembayaran</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <style>
        body {
            background: radial-gradient(circle, #2b9fdc 0%, #00b3ed 93%, #00d4ff 100%);
            font-family: 'Segoe UI', sans-serif;
            padding: 30px;
        }
        .container {
            background: white;
            border-radius: 10px;
            padding: 30px;
            max-width: 600px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="col-md col-sm-3 mt-4 text-right">
      <p>	<button type="button" class="btn btn-info" onclick=location.href='beranda-baru.php'>< Kembali ke beranda</button> <p>
      </div>
<div class="container">
    <h3 class="text-center">Pembayaran Tiket</h3>
    <p><strong>Nama:</strong> <?= htmlspecialchars($data['namalengkap']) ?></p>
    <p><strong>Tanggal Kunjungan:</strong> <?= htmlspecialchars($data['tanggalkunjungan']) ?></p>
    <p><strong>Total Bayar:</strong> Rp<?= number_format($total, 0, ',', '.') ?></p>
    <p><strong>Metode Pembayaran:</strong> <?= htmlspecialchars($metode) ?></p>

    <?php if ($metode == 'QRIS'): ?>
        <p>Silakan scan QR Code berikut untuk membayar:</p>
        <center><img src="generate-qr.php?id=<?= $id ?>.png" alt="QR Code Pembayaran"  width="200"></center>
    <?php else : ?>
        <p>Transfer ke rekening: <strong>123-456-7890 (BANK XYZ a.n. Pantai Topejawa)</strong></p>
        <p>Jumlah: <strong>Rp<?= number_format($total, 0, ',', '.') ?></strong></p>
    <?php endif; ?>

    <?php if ($data['status'] == 'sudah bayar'): ?>
    <a href="cetaktiket.php?id=<?= $data['id'] ?>" class="btn btn-primary">Cetak Tiket</a>
    <?php else: ?>
    <div class="alert alert-info">Silakan selesaikan pembayaran untuk mencetak tiket.</div>
    <?php endif; ?>


</div>
</body>
</html>