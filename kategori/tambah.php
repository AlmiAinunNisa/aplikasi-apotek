<?php
include '../config/koneksi.php';

if (isset($_POST['simpan'])) {
    $nama_kategori = $_POST['nama_kategori'];

    $query = mysqli_query($koneksi, "INSERT INTO kategori_obat (nama_kategori) VALUES ('$nama_kategori')");

    if ($query) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal menambahkan kategori!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tambah Kategori</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>

    <div class="container">
        <h1>Tambah Kategori Obat</h1>

        <form method="POST">
            <label>Nama Kategori</label>
            <input type="text" name="nama_kategori" required>

            <br><br>
            <button type="submit" name="simpan">Simpan</button>
            <a href="index.php">Kembali</a>
        </form>
    </div>

</body>

</html>