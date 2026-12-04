<?php
include '../config/koneksi.php';

$query = mysqli_query($koneksi, "SELECT * FROM kategori_obat");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Kategori Obat</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>

    <div class="container">
        <h1>Data Kategori Obat</h1>

        <a href="tambah.php" class="btn">Tambah Kategori</a>
        <a href="../index.php" class="btn">Kembali</a>

        <table>
            <tr>
                <th>No</th>
                <th>Nama Kategori</th>
                <th>Aksi</th>
            </tr>

            <?php
        $no = 1;
        while ($data = mysqli_fetch_assoc($query)) {
        ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($data['nama_kategori']); ?></td>
                <td>
                    <a href="edit.php?id=<?= $data['id_kategori']; ?>">Edit</a> |
                    <a href="hapus.php?id=<?= $data['id_kategori']; ?>"
                        onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>

</body>

</html>