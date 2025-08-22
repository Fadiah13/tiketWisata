<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['penggunaID']) || $_SESSION['role'] !== 'pengunjung') {
    echo "<script>alert('Silakan login terlebih dahulu'); window.location='index.php';</script>";
    exit();
}

$pengunjung_id = $_SESSION['penggunaID'];

// Ambil semua tiket milik pengunjung ini
$sql = "SELECT * FROM pesantiket WHERE pengunjung_id = ? ORDER BY tanggalkunjungan DESC";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("i", $pengunjung_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tiket Saya</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <style>
        body {
            background: rgb(43,159,220);
            background: radial-gradient(circle, rgba(43,159,220,1) 0%, rgba(0,179,237,1) 93%, rgba(0,212,255,1) 100%);
            font-family: 'Segoe UI', sans-serif;
            padding: 40px;
        }
        .ticket-card {
            background: white;
            border-left: 6px solidrgb(0, 90, 187);
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            max-width: 400px;
            margin: auto;
        }
        .ticket-card h4 {
            color: #007bff;
        }
        .ticket-card .info {
            margin-bottom: 10px;
        }
        .ticket-card .badge {
            font-size: 0.9em;
        }
    </style>
</head>
<body>
   <div class="mt-2 text-right">
      <p><button type="button" class="btn btn-info" onclick=location.href='beranda-baru.php'>< Kembali ke beranda</button> <p>
    </div>

<?php while ($data = $result->fetch_assoc()): ?>
    <div class="container mt-4">
    <div class="row">
        <?php while ($data = $result->fetch_assoc()): ?>
        <div class="col-md-4 mb-4">
            <div class="ticket-card h-100">
                <center><h4 class="text-primary">Tiket Wisata Pantai Topejawa</h4></center>
                <div class="info"><strong>Nama:</strong> <?= htmlspecialchars($data['namalengkap']) ?></div>
                <div class="info"><strong>Tanggal Kunjungan:</strong> <?= htmlspecialchars($data['tanggalkunjungan']) ?></div>
                <div class="info"><strong>Tiket Dewasa:</strong> <?= $data['tiketdewasa'] ?></div>
                <div class="info"><strong>Tiket Anak:</strong> <?= $data['tiketanak'] ?></div>
                <div class="info"><strong>Penginapan:</strong>
                    <?= $data['pilihpenginapan'] == 'Tidak' ? 'Tidak Menginap' : 'Lantai '.$data['lantai'].', View '.$data['view'].', '.$data['tipewaktu'] ?>
                </div>
                <div class="info"><strong>Metode Pembayaran:</strong> <?= htmlspecialchars($data['metodepembayaran']) ?></div>
                <div class="info"><strong>Total Bayar:</strong> Rp<?= number_format($data['totalbayar'], 0, ',', '.') ?></div>
                <div class="info"><strong>Status:</strong>
                    <?php if ($data['status'] == 'sudah bayar'): ?>
                        <span class="badge badge-success">Sudah Bayar</span>
                    <?php else: ?>
                        <span class="badge badge-warning">Belum Bayar</span>
                    <?php endif; ?>
                </div>

                <?php if ($data['status'] == 'sudah bayar'): ?>
                    <a href="#<?= $data['id'] ?>" class="btn btn-primary btn-block mt-3">Cetak Tiket</a>
                <?php else: ?>
                    <div class="alert alert-info mt-3">Silakan selesaikan pembayaran untuk cetak tiket.</div>
                <?php endif; ?>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php endwhile; ?>

</body>
</html>
