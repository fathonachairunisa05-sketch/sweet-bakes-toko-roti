<?php
include 'koneksi.php';
session_start();

// KEAMANAN: Jika belum login, tendang kembali ke login.php
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Ambil data roti
$query_roti = mysqli_query($koneksi, "SELECT * FROM barang");

// Ambil data pesanan terbaru dari pelanggan (di-join agar muncul nama rotinya)
$query_pesanan = mysqli_query($koneksi, "SELECT pesanan.*, barang.nama_barang FROM pesanan JOIN barang ON pesanan.id_barang = barang.id_barang ORDER BY pesanan.id_pesanan DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Sweet Bakes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-light">

    <!-- Navbar Atas -->
    <nav class="navbar navbar-dark bg-dark px-4">
        <span class="navbar-brand fw-bold">Sweet Bakes Admin Control</span>
        <a href="logout.php" class="btn btn-danger btn-sm">Keluar (Logout)</a>
    </nav>

    <div class="container mt-5">
        
        <!-- SEKSI 1: TABEL INVENTARIS STOK ROTI -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2>Manajemen Stok Roti</h2>
                <p class="text-muted">Kelola data menu roti toko Anda di sini.</p>
            </div>
            <a href="tambah.php" class="btn btn-success fw-bold">+ Tambah Roti Baru</a>
        </div>

        <div class="card shadow-sm p-3 mb-5">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Roti</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while($d = mysqli_fetch_array($query_roti)){ ?>
                    <tr>
                        <td><?=$no++;?></td>
                        <td class="fw-bold"><?=$d['nama_barang'];?></td>
                        <td class="text-success fw-bold">Rp <?=number_format($d['harga'], 0, ',', '.');?></td>
                        <td><?=$d['stok'];?> pcs</td>
                        <td>
                            <a href="edit.php?id=<?=$d['id_barang'];?>" class="btn btn-warning btn-sm fw-bold">Edit</a>
                            <a href="hapus.php?id=<?=$d['id_barang'];?>" class="btn btn-danger btn-sm fw-bold" onclick="return confirm('Hapus?')">Hapus</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <hr style="border: 2px solid #8b4513;" class="my-5">

        <!-- SEKSI 2: TABEL DAFTAR PESANAN MASUK DARI PELANGGAN -->
        <div class="mb-4">
            <h2 class="fw-bold text-primary">Daftar Pesanan Masuk (Real-time)</h2>
            <p class="text-muted">Berikut adalah daftar pelanggan yang memesan secara online melalui halaman depan.</p>
        </div>

        <div class="card shadow-sm p-3 bg-white mb-5">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-primary text-dark">
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Pembeli</th>
                        <th>Nomor HP / WA</th>
                        <th>Kue yang Dipesan</th>
                        <th>Jumlah (Pcs)</th>
                        <th>Waktu Pesan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no_p = 1; 
                    while($p = mysqli_fetch_array($query_pesanan)){ 
                    ?>
                    <tr>
                        <td><?=$no_p++;?></td>
                        <td class="fw-bold"><?=$p['nama_pembeli'];?></td>
                        <td>
                            <!-- Tombol Otomatis Chat WhatsApp Pembeli -->
                            <a href="https://wa.me/<?=$p['nomor_hp'];?>" target="_blank" class="btn btn-sm btn-success fw-bold">
                                <i class="fab fa-whatsapp me-1"></i> Hubungi via WA (<?=$p['nomor_hp'];?>)
                            </a>
                        </td>
                        <td class="text-primary fw-bold"><?=$p['nama_barang'];?></td>
                        <td class="fw-bold text-center"><?=$p['jumlah'];?> pcs</td>
                        <td><small class="text-muted"><?=$p['tgl_pesan'];?></small></td>
                    </tr>
                    <?php } ?>
                    
                    <?php if(mysqli_num_rows($query_pesanan) == 0) { 
                        echo "<tr><td colspan='6' class='text-center text-muted py-4'>Belum ada pesanan masuk dari pembeli. Silakan coba pesan lewat halaman depan!</td></tr>"; 
                    } ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>