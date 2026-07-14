<?php
include 'koneksi.php';

// Mengambil data pesanan terakhir yang baru saja dimasukkan oleh pelanggan
$query = mysqli_query($koneksi, "SELECT pesanan.*, barang.nama_barang, barang.harga FROM pesanan JOIN barang ON pesanan.id_barang = barang.id_barang ORDER BY pesanan.id_pesanan DESC LIMIT 1");
$data = mysqli_fetch_assoc($query);

// Jika tidak ada data pesanan, tendang kembali ke halaman depan
if (!$data) {
    header("Location: index.php");
    exit;
}

$total_bayar = $data['harga'] * $data['jumlah'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Belanja - Sweet Bakes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body style="background-color: #f8f9fa;">

    <div class="container mt-5" style="max-width: 500px;">
        <div class="card p-4 shadow border-0" style="background-color: #ffffff; border-radius: 15px;">
            
            <!-- Header Struk -->
            <div class="text-center mb-4 border-bottom pb-3">
                <h3 class="fw-bold mb-0" style="color: #8b4513;">Sweet Bakes</h3>
                <small class="text-muted">By: Fathona Chairuni'sa</small>
                <p class="mb-0 small text-secondary">Nota Pemesanan Online Resmi</p>
            </div>

            <!-- Rincian Transaksi -->
            <div class="mb-3 small">
                <div class="d-flex justify-content-between">
                    <span class="text-muted">No. Nota:</span>
                    <span class="fw-bold">#SB-00<?= $data['id_pesanan']; ?></span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Waktu:</span>
                    <span><?= $data['tgl_pesan']; ?></span>
                </div>
            </div>

            <div class="mb-4 p-3 bg-light rounded small">
                <div class="mb-1"><strong>Nama Pelanggan:</strong> <?= $data['nama_pembeli']; ?></div>
                <div><strong>No. WhatsApp:</strong> <?= $data['nomor_hp']; ?></div>
            </div>

            <!-- Detail Barang -->
            <div class="border-bottom pb-2 mb-3">
                <div class="d-flex justify-content-between fw-bold small">
                    <span>Menu Roti</span>
                    <span>Total</span>
                </div>
                <div class="d-flex justify-content-between mt-2">
                    <div>
                        <span class="d-block fw-bold" style="color: #8b4513;"><?= $data['nama_barang']; ?></span>
                        <small class="text-muted"><?= $data['jumlah']; ?> pcs x Rp <?= number_format($data['harga'], 0, ',', '.'); ?></small>
                    </div>
                    <span class="fw-bold">Rp <?= number_format($total_bayar, 0, ',', '.'); ?></span>
                </div>
            </div>

            <!-- Total Pembayaran -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <span class="h6 mb-0 fw-bold">Total Belanja</span>
                <span class="h5 mb-0 fw-bold text-success">Rp <?= number_format($total_bayar, 0, ',', '.'); ?></span>
            </div>

            <div class="alert alert-warning text-center small mb-4" style="border: none; background-color: #fff9f0; color: #8b4513;">
                <strong>Status: Pesanan Diproses</strong><br>
                Admin akan segera menghubungi WhatsApp Anda untuk konfirmasi pengiriman & pembayaran.
            </div>

            <!-- Tombol Aksi -->
            <div class="d-grid gap-2 no-print">
                <button onclick="window.print()" class="btn btn-outline-secondary fw-bold">🖨️ Cetak / Simpan PDF</button>
                <a href="index.php" class="btn btn-primary fw-bold" style="background-color: #8b4513; border: none;">Kembali ke Toko</a>
            </div>

        </div>
    </div>

</body>
</html>