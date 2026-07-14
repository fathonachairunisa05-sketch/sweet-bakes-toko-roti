<?php
// Mengambil koneksi database
include 'koneksi.php';

// Memulai sesi
session_start();

// KEAMANAN: Jika belum login, tendang ke login.php
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Mengecek apakah tombol "Simpan Roti" sudah diklik
if (isset($_POST['simpan'])) {
    $nama_barang = $_POST['nama_barang'];
    $harga       = $_POST['harga'];
    $stok        = $_POST['stok'];
    $deskripsi   = $_POST['deskripsi'];

    // Perintah SQL untuk memasukkan data inputan ke dalam tabel barang
    $query = mysqli_query($koneksi, "INSERT INTO barang (nama_barang, harga, stok, deskripsi) VALUES ('$nama_barang', '$harga', '$stok', '$deskripsi')");

    if ($query) {
        echo "<script>alert('Roti berhasil ditambahkan ke menu!'); window.location='dashboard.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan roti.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Roti Baru - Sweet Bakes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5" style="max-width: 600px;">
        <div class="card shadow p-4" style="border: 1px solid #d7ccc8;">
            <h3 class="text-center mb-4 fw-bold" style="color: #8b4513;">Tambah Roti Baru</h3>
            
            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label fw-bold">Nama Roti / Kue</label>
                    <input type="text" name="nama_barang" class="form-control" required placeholder="Contoh: Roti Tawar Gandum">
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Harga Jual (Rp)</label>
                        <input type="number" name="harga" class="form-control" required placeholder="Contoh: 15000">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Stok Awal</label>
                        <input type="number" name="stok" class="form-control" required placeholder="Contoh: 30">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Deskripsi Varian Rasa & Bahan</label>
                    <textarea name="deskripsi" class="form-control" rows="3" required placeholder="Jelaskan tekstur, varian rasa, atau detail roti..."></textarea>
                </div>
                
                <div class="d-flex justify-content-between mt-4">
                    <a href="dashboard.php" class="btn btn-secondary fw-bold">&larr; Batal</a>
                    <button type="submit" name="simpan" class="btn btn-success fw-bold">Simpan Roti</button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>