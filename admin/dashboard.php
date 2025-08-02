<?php
session_start();
// Cek apakah pengguna sudah login, jika belum, lempar ke halaman login
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: ../login.html");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="admin_style.css">
</head>

<body>
    <div class="admin-wrapper">
        <?php include 'sidebar.php'; ?>
        <main class="content">
            <h1>Selamat Datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
            <p>Selamat datang di Halaman Administrasi Website Desa. Silakan pilih menu untuk mengelola konten website.</p>
        </main>
    </div>
</body>

</html>