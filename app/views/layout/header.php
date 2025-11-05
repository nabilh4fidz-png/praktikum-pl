<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Destinasi Wisata</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <nav>
                <ul>
                    <li><a href="index.php?c=destinations&a=index">Daftar Destinasi</a></li>
                    <li><a href="index.php?c=destinations&a=create">Tambah Destinasi</a></li>
                    <!-- LINK BARU UNTUK TUGAS 7 (Recycle Bin) -->
                    <li><a href="index.php?c=destinations&a=recycleBin" style="background-color: #ffc107; color: #333;">Recycle Bin</a></li>
                </ul>
            </nav>
        </header>
        <main>
            <?php
            // Tampilkan flash message jika ada
            if (isset($_SESSION['flash_message'])) {
                echo '<div class="alert alert-success">' . $_SESSION['flash_message'] . '</div>';
                unset($_SESSION['flash_message']); // Hapus pesan setelah ditampilkan
            }
            ?>
