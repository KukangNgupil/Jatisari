<?php
session_start();
// if (!isset($_SESSION['loggedin'])) { header("Location: ../../login.html"); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Kelola Perangkat Desa - Admin</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../admin_style.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include '../sidebar.php'; ?>
        <main class="content">
            <div class="header">
                <h1>Daftar Perangkat Desa</h1>
                <a href="form.php" class="btn btn-primary">Tambah Perangkat Baru</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Nama Lengkap</th>
                        <th>Jabatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><img src="../../assets/images/foto-kepala-desa.jpg" alt="Foto" width="50"></td>
                        <td>Dr. H. Sutisna, M.Pd.</td>
                        <td>Kepala Desa</td>
                        <td>
                            <a href="form.php?id=1" class="btn-edit">Edit</a>
                            <a href="proses.php?aksi=hapus&id=1" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a>
                        </td>
                    </tr>
                    </tbody>
            </table>
        </main>
    </div>
</body>
</html>