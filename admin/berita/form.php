<?php
session_start();
// if (!isset($_SESSION['loggedin'])) { header("Location: ../../login.html"); exit; }

// Logika PHP untuk menentukan mode Tambah atau Edit
// $isEditMode = isset($_GET['id']);
// if ($isEditMode) {
//    // Ambil data dari database berdasarkan ID
//    // $berita = ...
// }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title><?php // echo $isEditMode ? 'Edit' : 'Tambah'; ?> Berita - Admin</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../admin_style.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include '../sidebar.php'; ?>
        <main class="content">
            <h1><?php // echo $isEditMode ? 'Edit Berita' : 'Tambah Berita Baru'; ?></h1>
            <form action="proses.php" method="POST" enctype="multipart/form-data">
                <?php // if ($isEditMode) echo '<input type="hidden" name="id" value="' . $_GET['id'] . '">'; ?>

                <div class="form-group">
                    <label for="judul">Judul Berita</label>
                    <input type="text" id="judul" name="judul" value="<?php // echo $isEditMode ? $berita['judul'] : ''; ?>" required>
                </div>
                <div class="form-group">
                    <label for="isi">Isi Berita</label>
                    <textarea id="isi" name="isi" rows="10" required><?php // echo $isEditMode ? $berita['isi'] : ''; ?></textarea>
                </div>
                <div class="form-group">
                    <label for="gambar">Gambar Utama</label>
                    <input type="file" id="gambar" name="gambar" accept="image/*">
                    <?php // if ($isEditMode && $berita['gambar']) echo '<p>Gambar saat ini: <img src="../../assets/images/' . $berita['gambar'] . '" width="100"></p>'; ?>
                </div>
                <button type="submit" class="btn btn-primary">Simpan Berita</button>
            </form>
        </main>
    </div>
</body>
</html>