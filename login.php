<?php
// Mengambil koneksi database
include 'koneksi.php';

// Memulai sesi untuk mencatat status login admin
session_start();

// Mengamankan: Jika admin sudah login sebelumnya, langsung lempar ke dashboard
if (isset($_SESSION['admin'])) {
    header("Location: dashboard.php");
    exit;
}

// Mengecek apakah tombol "Masuk" sudah diklik
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Mencari di gudang data apakah ada username dan password yang cocok
    $query  = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$username' AND password='$password'");
    $cek    = mysqli_num_rows($query);

    if ($cek > 0) {
        // Jika cocok, catat namanya di session
        $_SESSION['admin'] = $username;
        echo "<script>alert('Login Berhasil!'); window.location='dashboard.php';</script>";
    } else {
        // Jika salah, beri peringatan
        echo "<script>alert('Username atau Password Salah!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin - Sweet Bakes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #fff9f0;">

    <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="card p-4 shadow-sm" style="width: 100%; max-width: 400px; border: 1px solid #d7ccc8;">
            <div class="text-center mb-4">
                <h3 class="fw-bold" style="color: #8b4513;">Login Admin</h3>
                <small class="text-muted">Sweet Bakes Management System</small>
            </div>
            
            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required placeholder="Masukkan username admin">
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required placeholder="Masukkan password">
                </div>
                <button type="submit" name="login" class="btn btn-primary w-100 mb-3" style="background-color: #8b4513; border: none;">Masuk</button>
                <div class="text-center">
                    <a href="index.php" class="text-muted small text-decoration-none">&larr; Kembali ke Etalase Toko</a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>