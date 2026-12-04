<?php
include "../config/koneksi.php";

$query = mysqli_query($koneksi, "
    SELECT obat.*, kategori_obat.nama_kategori
    FROM obat
    LEFT JOIN kategori_obat
    ON obat.id_kategori = kategori_obat.id_kategori
");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Obat</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>

    <div class="container">
        <h2>Data Obat</h2>

        <a href="tambah.php" class="btn">Tambah Obat</a>
        <a href="../index.php" class="btn">Kembali</a>

        <table>
            <tr>
                <th>No</th>
                <th>Nama Obat</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Kategori</th>
                <th>Aksi</th>
            </tr>

            <?php
        $no = 1;
        while ($data = mysqli_fetch_assoc($query)) {
        ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $data['nama_obat']; ?></td>
                <td><?= $data['harga']; ?></td>
                <td><?= $data['stok']; ?></td>
                <td><?= $data['nama_kategori']; ?></td>
                <td>
                    <a href="edit.php?id=<?= $data['id_obat']; ?>">Edit</a>
                    |
                    <a href="hapus.php?id=<?= $data['id_obat']; ?>"
                        onclick="return confirm('Yakin ingin menghapus obat ini?')">
                        Hapus
                    </a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>

</body>

</html>