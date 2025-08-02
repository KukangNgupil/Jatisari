<?php
// admin/sidebar.php

// Definisikan base URL proyek Anda di sini
// Ini membuat kode lebih mudah dipelihara jika nama folder berubah
$baseURL = "/Webjatisari/admin"; 
?>

<aside class="sidebar">
    <h3>Menu Admin</h3>
    <a href="<?php echo $baseURL; ?>/dashboard.php">Dashboard</a>
    <a href="<?php echo $baseURL; ?>/berita/index.php">Kelola Berita</a>
    <a href="<?php echo $baseURL; ?>/perangkat/index.php">Kelola Perangkat Desa</a>
    <a href="<?php echo $baseURL; ?>/kontak/index.php">Kelola Kontak</a>
    <hr>
    <a href="<?php echo $baseURL; ?>/logout.php">Keluar</a>
</aside>