<?php
include 'koneksi.php';

// Mengambil ID roti yang dipilih dari halaman depan
$id_roti = isset($_GET['id']) ? $_GET['id'] : '';

// Mengambil data semua roti untuk pilihan di form (dropdown)
$query_roti = mysqli_query($koneksi, "SELECT * FROM barang");

// Jika tombol "Pesan Sekarang" diklik
if (isset($_POST['proses_pesan'])) {
    $nama_pembeli = $_POST['nama_pembeli'];
    $nomor_hp     = $_POST['nomor_hp'];
    $id_barang    = $_POST['id_barang'];
    $jumlah       = $_POST['jumlah'];

    // Cek stok roti terlebih dahulu
    $cek_stok = mysqli_query($koneksi, "SELECT stok FROM barang WHERE id_barang='$id_barang'");
    $roti = mysqli_fetch_assoc($cek_stok);

    if ($roti['stok'] < $jumlah) {
        echo "<script>alert('Maaf, stok roti tidak mencukupi!'); window.history.back();</script>";
    } else {
        // 1. Masukkan data pesanan ke tabel pesanan
        $simpan_pesanan = mysqli_query($koneksi, "INSERT INTO pesanan (nama_pembeli, nomor_hp, id_barang, jumlah) VALUES ('$nama_pembeli', '$nomor_hp', '$id_barang', '$jumlah')");
        
        // 2. Potong stok roti yang ada di tabel barang otomatis
        $stok_baru = $roti['stok'] - $jumlah;
        mysqli_query($koneksi, "UPDATE barang SET stok='$stok_baru' WHERE id_barang='$id_barang'");

        if ($simpan_pesanan) {
            // Kode di bawah ini sudah otomatis mengarahkan pelanggan langsung ke halaman struk belanja (nota.php)
            echo "<script>alert('Pesanan Anda berhasil dikirim!'); window.location='nota.php';</script>";
        } else {
            echo "<script>alert('Gagal memproses pesanan.');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Pemesanan - Sweet Bakes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #fff9f0;">

    <div class="container mt-5" style="max-width: 500px;">
        <div class="card shadow p-4" style="border: 1px solid #d7ccc8;">
            <h3 class="text-center mb-4 fw-bold" style="color: #8b4513;">Form Pemesanan Kue</h3>
            <p class="text-center text-muted small">Silakan isi data diri Anda untuk melakukan pemesanan.</p>
            
            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label fw-bold">Nama Lengkap Anda</label>
                    <input type="text" name="nama_pembeli" class="form-control" required placeholder="Masukkan nama Anda">
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Nomor HP / WhatsApp</label>
                    <input type="number" name="nomor_hp" class="form-control" required placeholder="Contoh: 0823xxx">
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Pilih Kue / Roti</label>
                    <select name="id_barang" class="form-select" required>
                        <option value="">-- Pilih Kue --</option>
                        <?php while($r = mysqli_fetch_array($query_roti)) { ?>
                            <option value="<?=$r['id_barang'];?>" <?= ($id_roti == $r['id_barang']) ? 'selected' : ''; ?>>
                                <?=$r['nama_barang'];?> (Rp <?=number_format($r['harga'], 0, ',', '.');?>)
                            </option>
                        <?php } ?>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Jumlah Pembelian (Pcs)</label>
                    <input type="number" name="jumlah" class="form-control" min="1" required placeholder="Mau beli berapa pcs?">
                </div>
                
                <div class="d-flex justify-content-between mt-4">
                    <a href="index.php" class="btn btn-secondary fw-bold">Batal</a>
                    <button type="submit" name="proses_pesan" class="btn btn-warning fw-bold text-dark" style="background-color: #ffc107; border: none;">Pesan Sekarang</button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>