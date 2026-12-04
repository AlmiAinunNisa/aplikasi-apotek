<?php
include "../config/koneksi.php";

// Ambil ID kategori dari URL
$id = $_GET['id'];

// Ambil data kategori berdasarkan ID
$query = mysqli_query($koneksi, "SELECT * FROM kategori_obat WHERE id_kategori='$id'");
$data = mysqli_fetch_assoc($query);

// Proses update jika tombol simpan ditekan
if (isset($_POST['update'])) {
    $nama = $_POST['nama_kategori'];

    mysqli_query($koneksi, "UPDATE kategori_obat SET nama_kategori='$nama' WHERE id_kategori='$id'");

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Kategori Obat</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>

    <div class="container">

        <h1>Edit Kategori Obat</h1>
        <p>Silakan ubah informasi kategori obat.</p>

        <form method="POST">

            <label>Nama Kategori</label>
            <input type="text" name="nama_kategori" value="<?php echo htmlspecialchars($data['nama_kategori']); ?>"
                required>

            <button type="submit" name="update">Simpan Perubahan</button>
            <a href="index.php">Kembali</a>

        </form>

    </div>

</body>

</html>