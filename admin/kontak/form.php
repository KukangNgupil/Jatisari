<?php
session_start();
// if (!isset($_SESSION['loggedin'])) { header("Location: ../../login.html"); exit; }
// Logika PHP untuk mode Tambah atau Edit...
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Form Kontak - Admin</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../admin_style.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include '../sidebar.php'; ?>
        <main class="content">
            <h1>Formulir Kontak</h1>
            <form action="proses.php" method="POST">
                <div class="form-group">
                    <label for="jenis">Jenis Kontak</label>
                    <input type="text" id="jenis" name="jenis" placeholder="Contoh: Email, Telepon, WhatsApp" required>
                </div>
                <div class="form-group">
                    <label for="detail">Detail Kontak</label>
                    <input type="text" id="detail" name="detail" placeholder="Contoh: info@desa.id atau 08123456789" required>
                </div>
                <button type="submit" class="btn btn-primary">Simpan Kontak</button>
            </form>
        </main>
    </div>
</body>
</html>