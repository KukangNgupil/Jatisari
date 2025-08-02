<?php
session_start();
// if (!isset($_SESSION['loggedin'])) { header("Location: ../../login.html"); exit; }
// Logika PHP untuk mode Tambah atau Edit...
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Form Perangkat Desa - Admin</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../admin_style.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include '../sidebar.php'; ?>
        <main class="content">
            <h1>Formulir Perangkat Desa</h1>
            <form action="proses.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" required>
                </div>
                <div class="form-group">
                    <label for="jabatan">Jabatan</label>
                    <input type="text" id="jabatan" name="jabatan" required>
                </div>
                <div class="form-group">
                    <label for="foto">Foto</label>
                    <input type="file" id="foto" name="foto" accept="image/*">
                </div>
                <button type="submit" class="btn btn-primary">Simpan Data</button>
            </form>
        </main>
    </div>
</body>
</html>