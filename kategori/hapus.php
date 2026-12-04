<?php
include "../config/koneksi.php";

// Ambil ID kategori dari URL
$id = $_GET['id'];

// Hapus data kategori berdasarkan ID
$query = mysqli_query($koneksi, "DELETE FROM kategori_obat WHERE id_kategori='$id'");

if ($query) {
    header("Location: index.php");
    exit;
} else {
    echo "Gagal menghapus kategori!";
}
?>