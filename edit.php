<?php
include 'koneksi.php';
session_start();
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit; }

// Ambil ID roti yang mau diedit dari URL
$id = $_GET['id'];
// Mengambil data roti lama dari database berdasarkan ID tersebut
$query_roti = mysqli_query($koneksi, "SELECT * FROM barang WHERE id_barang='$id'");
$data = mysqli_fetch_assoc($query_roti);

// Jika tombol "Perbarui Roti" diklik
if (isset($_POST['update'])) {
    $nama_barang = $_POST['nama_barang'];
    $harga       = $_POST['harga'];
    $stok        = $_POST['stok'];
    $deskripsi   = $_POST['deskripsi'];

    // Perintah SQL untuk memperbarui data di database
    $update = mysqli_query($koneksi, "UPDATE barang SET nama_barang='$nama_barang', harga='$harga', stok='$stok', deskripsi='$deskripsi' WHERE id_barang='$id'");

    if ($update) {
        echo "<script>alert('Data roti berhasil diperbarui!'); window.location='dashboard.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Roti - Sweet Bakes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 600px;">
        <div class="card shadow p-4" style="border: 1px solid #d7ccc8;">
            <h3 class="text-center mb-4 fw-bold" style="color: #8b4513;">Edit Data Roti</h3>
            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label fw-bold">Nama Roti / Kue</label>
                    <input type="text" name="nama_barang" class="form-control" value="<?= $data['nama_barang']; ?>" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Harga Jual (Rp)</label>
                        <input type="number" name="harga" class="form-control" value="<?= $data['harga']; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Stok</label>
                        <input type="number" name="stok" class="form-control" value="<?= $data['stok']; ?>" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Deskripsi Varian Rasa & Bahan</label>
                    <textarea name="deskripsi" class="form-control" rows="3" required><?= $data['deskripsi']; ?></textarea>
                </div>
                <div class="d-flex justify-content-between mt-4">
                    <a href="dashboard.php" class="btn btn-secondary fw-bold">Batal</a>
                    <button type="submit" name="update" class="btn btn-warning fw-bold text-dark">Perbarui Roti</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>