<?php
session_start();
// if (!isset($_SESSION['loggedin'])) { header("Location: ../../login.html"); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Kelola Berita - Admin</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../admin_style.css"> </head>
<body>
    <div class="admin-wrapper">
        <?php include '../sidebar.php'; ?> <main class="content">
            <div class="header">
                <h1>Daftar Berita</h1>
                <a href="form.php" class="btn btn-primary">Tambah Berita Baru</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Judul Berita</th>
                        <th>Tanggal Publikasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Kegiatan Gotong Royong Membersihkan Sungai</td>
                        <td>01 Agustus 2025</td>
                        <td>
                            <a href="form.php?id=1" class="btn-edit">Edit</a>
                            <a href="proses.php?aksi=hapus&id=1" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus berita ini?');">Hapus</a>
                        </td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Peringatan HUT RI ke-80 di Desa Maju Jaya</td>
                        <td>17 Agustus 2025</td>
                        <td>
                            <a href="form.php?id=2" class="btn-edit">Edit</a>
                            <a href="proses.php?aksi=hapus&id=2" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus berita ini?');">Hapus</a>
                        </td>
                    </tr>
                    </tbody>
            </table>
        </main>
    </div>
</body>

</html>