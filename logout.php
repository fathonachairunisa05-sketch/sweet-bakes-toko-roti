<?php
session_start();
session_destroy(); // Menghapus status login admin
header("Location: index.php"); // Melempar kembali ke tampilan depan toko
exit;
?>