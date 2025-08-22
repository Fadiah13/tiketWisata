<?php
session_start();
require 'koneksi.php';

$identitas = $_POST['identitas'];
$password = $_POST['sandi'];
$kategori = $_POST['kategori'];

if ($kategori == "1") {
    // Login sebagai Admin
    $sql = "SELECT * FROM admin WHERE username = ?";
    $stmt = $koneksi->prepare($sql);
    if (!$stmt) die("Query error (admin): " . $koneksi->error);
    $stmt->bind_param("s", $identitas);
    $stmt->execute();
    $result = $stmt->get_result(); 

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if ($password === $row['password']) {
        $_SESSION['penggunaID'] = $row['id'];
        $_SESSION['namalengkap'] = $row['username'];
        $_SESSION['role'] = 'admin';
        header("Location: admin/data-pemesanan.php");
            exit();
        } else {
            echo "<script>alert('Password admin salah'); window.location='index.php';</script>";
        }
    } else {
        echo "<script>alert('Admin tidak ditemukan'); window.location='index.php';</script>";
    }

} elseif ($kategori == "2") {
    // Login sebagai Pengunjung (pakai nomor kontak)
     $sql = "SELECT * FROM pengunjung WHERE nokontak = ?";
    $stmt = $koneksi->prepare($sql);
    if (!$stmt) die("Query error (pengunjung): " . $koneksi->error);
    $stmt->bind_param("s", $identitas);
    $stmt->execute();
    $result = $stmt->get_result();


    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if ($password === $row['password']) { 
            $_SESSION['penggunaID'] = $row['id'];
            $_SESSION['namalengkap'] = $row['namalengkap'];
            $_SESSION['role'] = 'pengunjung';
            header("Location: beranda-baru.php");
            exit();
        } else {
            echo "<script>alert('Password pengunjung salah'); window.location='index.php';</script>";
        }
    } else {
        echo "<script>alert('Pengunjung tidak ditemukan'); window.location='index.php';</script>";
    }
}else {
    echo "<script>alert('Kategori tidak valid'); window.location='index.php';</script>";
}

?>
