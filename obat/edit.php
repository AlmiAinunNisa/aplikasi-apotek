<?php
include "../config/koneksi.php";

$id = $_GET['id'];

$query = mysqli_query($koneksi, "SELECT * FROM obat WHERE id_obat='$id'");
$data = mysqli_fetch_assoc($query);

$kategori = mysqli_query($koneksi, "SELECT * FROM kategori_obat");

if (isset($_POST['update'])) {
    $nama = $_POST['nama_obat'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $id_kategori = $_POST['id_kategori'];

    $query = mysqli_query($koneksi, "
        UPDATE obat SET
        nama_obat='$nama',
        harga='$harga',
        stok='$stok',
        id_kategori='$id_kategori'
        WHERE id_obat='$id'
    ");

    if ($query) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal mengubah data obat!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Data Obat</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>

    <div class="container">

        <h1>Edit Data Obat</h1>
        <p>Silakan ubah informasi obat berikut.</p>

        <form method="POST">

            <label>Nama Obat</label>
            <input type="text" name="nama_obat" value="<?= htmlspecialchars($data['nama_obat']); ?>" required>

            <label>Harga</label>
            <input type="number" name="harga" value="<?= $data['harga']; ?>" required>

            <label>Stok</label>
            <input type="number" name="stok" value="<?= $data['stok']; ?>" required>

            <label>Kategori</label>
            <select name="id_kategori" required>
                <?php while ($row = mysqli_fetch_assoc($kategori)) { ?>
                <option value="<?= $row['id_kategori']; ?>"
                    <?= ($row['id_kategori'] == $data['id_kategori']) ? 'selected' : ''; ?>>
                    <?= htmlspecialchars($row['nama_kategori']); ?>
                </option>
                <?php } ?>
            </select>

            <button type="submit" name="update">Simpan Perubahan</button>
            <a href="index.php">Kembali</a>

        </form>

    </div>

</body>

</html>