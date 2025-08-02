<?php
session_start();
// if (!isset($_SESSION['loggedin'])) { header("Location: ../../login.html"); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Kelola Kontak - Admin</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../admin_style.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include '../sidebar.php'; ?>
        <main class="content">
            <div class="header">
                <h1>Daftar Kontak Desa</h1>
                <a href="form.php" class="btn btn-primary">Tambah Kontak Baru</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Jenis Kontak</th>
                        <th>Detail</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                     <tr>
                        <td>Email Resmi</td>
                        <td>kontak@desamajujaya.id</td>
                        <td>
                            <a href="form.php?id=1" class="btn-edit">Edit</a>
                            <a href="proses.php?aksi=hapus&id=1" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a>
                        </td>
                    </tr>
                     <tr>
                        <td>Telepon Kantor</td>
                        <td>(021) 123-4567</td>
                        <td>
                            <a href="form.php?id=2" class="btn-edit">Edit</a>
                            <a href="proses.php?aksi=hapus&id=2" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a>
                        </td>
                    </tr>
                    </tbody>
            </table>
        </main>
    </div>
</body>
</html>