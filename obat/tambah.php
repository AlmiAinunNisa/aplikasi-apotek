<?php
include "../config/koneksi.php";

$kategori = mysqli_query($koneksi, "SELECT * FROM kategori_obat");

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_obat'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $id_kategori = $_POST['id_kategori'];

    $query = mysqli_query($koneksi, "
        INSERT INTO obat
        (nama_obat, harga, stok, id_kategori)
        VALUES
        ('$nama', '$harga', '$stok', '$id_kategori')
    ");

    if ($query) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal menambahkan obat!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tambah Obat</title>
</head>

<body>

    <h2>Tambah Obat</h2>

    <form method="POST">
        <label>Nama Obat</label><br>
        <input type="text" name="nama_obat" required><br><br>

        <label>Harga</label><br>
        <input type="number" name="harga" required><br><br>

        <label>Stok</label><br>
        <input type="number" name="stok" required><br><br>

        <label>Kategori</label><br>
        <select name="id_kategori" required>
            <option value="">Pilih Kategori</option>

            <?php while ($data = mysqli_fetch_assoc($kategori)) { ?>
            <option value="<?= $data['id_kategori']; ?>">
                <?= $data['nama_kategori']; ?>
            </option>
            <?php } ?>
        </select><br><br>

        <button type="submit" name="simpan">Simpan</button>
        <a href="index.php">Kembali</a>
    </form>

</body>

</html>