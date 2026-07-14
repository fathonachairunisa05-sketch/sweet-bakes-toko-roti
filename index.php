<?php
include 'koneksi.php';
$query = mysqli_query($koneksi, "SELECT * FROM barang");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sweet Bakes - Fathona Chairuni'sa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body style="background-color: #fff9f0;">

    <div class="p-5 text-center text-white" style="background-color: #8b4513;">
        <h1 class="fw-bold">Sweet Bakes</h1>
        <h4 class="fst-italic opacity-75">By: Fathona Chairuni'sa</h4>
        <p class="lead mt-3">Roti Hangat & Kue Segar Setiap Hari Untuk Anda</p>
        
        <div class="mt-4">
            <a href="https://wa.me/6282311055479?text=Halo%20Admin%20Sweet%20Bakes..." target="_blank" class="btn btn-success fw-bold me-2 shadow-sm">
                <i class="fab fa-whatsapp me-2"></i>Chat Admin via WA
            </a>
            <a href="https://instagram.com/thona_26" target="_blank" class="btn btn-danger fw-bold shadow-sm" style="background-color: #d62976; border: none;">
                <i class="fab fa-instagram me-2"></i>Cek Instagram Kami
            </a>
        </div>
    </div>

    <div class="container mt-5">
        <h2 class="text-center mb-4" style="color: #5d4037;">Menu Roti Pilihan</h2>
        <div class="row">
            <?php while($d = mysqli_fetch_array($query)){ ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm" style="border: 1px solid #d7ccc8;">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="card-title fw-bold" style="color: #8b4513;"><?=$d['nama_barang'];?></h5>
                            <p class="text-muted small"><?=$d['deskripsi'];?></p>
                            <h6 class="text-success fw-bold">Rp <?=number_format($d['harga'], 0, ',', '.');?></h6>
                            <span class="badge bg-warning text-dark mb-3">Sisa Stok: <?=$d['stok'];?> pcs</span>
                        </div>
                        <a href="pesan.php?id=<?=$d['id_barang'];?>" class="btn btn-primary w-100 fw-bold" style="background-color: #8b4513; border: none;">Pesan Kue</a>
                    </div>
                </div>
            </div>
            <?php } ?>

            <?php if(mysqli_num_rows($query) == 0) { 
                echo "<div class='col-12 text-center text-muted'><p>Toko sedang mempersiapkan roti segar. Datang lagi nanti ya!</p></div>"; 
            } ?>
        </div>
    </div>

    <footer class="text-center py-4 mt-5 bg-light border-top">
        <p class="text-muted mb-1">&copy; 2026 Sweet Bakes Bakery - Fathona Chairuni'sa. All Rights Reserved.</p>
        <a href="login.php" class="text-muted text-decoration-none small">Masuk Sebagai Admin</a>
    </footer>

</body>
</html>