<?php
// 1. Selalu mulai sesi di awal script
session_start();

// 2. Hapus semua variabel sesi yang sudah terdaftar
$_SESSION = array();

// 3. Hancurkan sesi. Ini akan menghapus semua data yang terkait dengan sesi pengguna.
session_destroy();

// 4. Arahkan pengguna kembali ke halaman login.
//    Gunakan path absolut untuk memastikan tujuan selalu benar.
header("Location: /Webjatisari/index.html");
exit; // Pastikan tidak ada kode lain yang dieksekusi setelah redirect.
?>