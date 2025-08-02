<?php
// Mulai sesi
session_start();

// Hubungkan ke database (kode koneksi biasanya ada di file terpisah)
// include 'koneksi.php';

// Data dari form login
$username = $_POST['username'];
$password = $_POST['password'];

// INI HANYA CONTOH, JANGAN GUNAKAN DI PRODUKSI
// Nantinya, Anda akan memeriksa ke database
if ($username === 'admin' && $password === 'desa123') {
    // Jika berhasil, simpan informasi ke sesi
    $_SESSION['loggedin'] = true;
    $_SESSION['username'] = $username;

    // Arahkan ke dashboard admin
    header("Location: dashboard.php");
    exit;
} else {
    // Jika gagal, kembalikan ke halaman login
    header("Location: ../login.html?error=1");
    exit;
}
?>