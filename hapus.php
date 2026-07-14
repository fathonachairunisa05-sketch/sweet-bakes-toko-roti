<?php
// Mengambil koneksi database
include 'koneksi.php';

session_start();
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit; }

// Ambil ID roti yang mau dihapus dari URL browser
$id = $_GET['id'];

// Perintah SQL untuk menghapus roti berdasarkan ID-nya
$hapus = mysqli_query($koneksi, "DELETE FROM barang WHERE id_barang='$id'");

if ($hapus) {
    echo "<script>alert('Roti berhasil dihapus dari menu!'); window.location='dashboard.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus roti.'); window.location='dashboard.php';</script>";
}
?>