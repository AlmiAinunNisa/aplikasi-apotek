<?php
include 'config/koneksi.php';

$query_kategori = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM kategori_obat");
$data_kategori = mysqli_fetch_assoc($query_kategori);

$query_obat = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM obat");
$data_obat = mysqli_fetch_assoc($query_obat);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Apotek</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

    <div class="container">
        <h1>Dashboard Apotek</h1>
        <p>Selamat Datang di Aplikasi Manajemen Apotek</p>

        <h2>Data Apotek</h2>

        <p>Jumlah Kategori:
            <?php echo $data_kategori['total']; ?>
        </p>

        <p>Jumlah Obat:
            <?php echo $data_obat['total']; ?>
        </p>

        <h2>Menu</h2>

        <a href="kategori/index.php">Kelola Kategori Obat</a>
        <br><br>
        <a href="obat/index.php">Kelola Data Obat</a>
    </div>

</body>

</html>