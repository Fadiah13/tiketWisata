<?php
session_start();
require 'koneksi.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Ambil data dari form
    $namalengkap        = $_POST['namalengkap'];
    $nokontak           = $_POST['nokontak'];
    $alamat             = $_POST['alamat'];
    $tanggalkunjungan   = $_POST['tanggalkunjungan'];
    $tiketdewasa        = (int)$_POST['tiketdewasa'];
    $tiketanak          = (int)$_POST['tiketanak'];
    $pilihpenginapan    = $_POST['pilihpenginapan'];
    $lantai             = $_POST['lantai'] ?? null;
    $view               = $_POST['view'] ?? null;
    $tipewaktu          = $_POST['tipewaktu'] ?? null;
    $metodepembayaran   = $_POST['metodepembayaran'];
    $status             = 'belum bayar'; // default
    $pengunjung_id = $_SESSION['penggunaID']; // Ambil ID pengunjung dari session


    // Hitung total pembayaran
    $harga_dewasa = 35000;
    $harga_anak = 20000;
    $total_tiket = ($tiketdewasa * $harga_dewasa) + ($tiketanak * $harga_anak);

    $biaya_penginapan = 0;
    if ($pilihpenginapan === "Penginapan") {
        if ($lantai == "1" && $view == "Gunung") {
            $biaya_penginapan = 350000;
        } elseif ($lantai == "1" && $view == "Pantai") {
            $biaya_penginapan = 560000;
        } elseif ($lantai == "2" && $view == "Gunung") {
            $biaya_penginapan = 670000;
        } elseif ($lantai == "2" && $view == "Pantai") {
            $biaya_penginapan = 790000;
        }
    }

    $totalbayar = $total_tiket + $biaya_penginapan;

    // Siapkan query SQL
    $sql = "INSERT INTO pesantiket (
        namalengkap, nokontak, alamat, tanggalkunjungan, tiketdewasa, tiketanak,
        pilihpenginapan, lantai, view, tipewaktu, metodepembayaran, totalbayar, status, pengunjung_id
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $koneksi->prepare($sql);
    if (!$stmt) {
        die("Query error: " . $koneksi->error);
    }

    $stmt->bind_param(
        "ssssiisssssisi",
        $namalengkap,
        $nokontak,
        $alamat,
        $tanggalkunjungan,
        $tiketdewasa,
        $tiketanak,
        $pilihpenginapan,
        $lantai,
        $view,
        $tipewaktu,
        $metodepembayaran,
        $totalbayar,
        $status,
        $pengunjung_id
    );

    if ($stmt->execute()) {
        $id = $stmt->insert_id;
        header("Location: pembayaran.php?id=$id");
        exit();
    } else {
        echo "<script>alert('Gagal menyimpan pemesanan!'); window.history.back();</script>";
    }

    $stmt->close();
} else {
    echo "<script>alert('Akses tidak sah'); window.location='index.php';</script>";
}
?>
