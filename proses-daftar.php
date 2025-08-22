<?php
session_start();
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $namalengkap   = $_POST['namalengkap'];
    $alamat        = $_POST['alamat'];
    $noKTP         = $_POST['noKTP'];
    $jeniskelamin  = $_POST['jeniskelamin'];
    $nokontak      = $_POST['nokontak'];
    $status        = $_POST['status'];
    $password      = $_POST['password'];

    $sql = "INSERT INTO pengunjung 
            (namalengkap, alamat, noKTP, jeniskelamin, nokontak, status, password) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $koneksi->prepare($sql);
    if (!$stmt) {
        die("Prepare gagal: " . $koneksi->error);
    }

    $stmt->bind_param("sssssss", $namalengkap, $alamat, $noKTP, $jeniskelamin, $nokontak, $status, $password);

    if ($stmt->execute()) {
        echo "<script>alert('Pendaftaran berhasil!'); window.location='index.php';</script>";
    } else {
        die("Execute gagal: " . $stmt->error);
    }
} else {
    echo "<script>alert('Akses tidak sah!'); window.location='daftar.php';</script>";
}

?>
