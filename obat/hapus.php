<?php
include "../config/koneksi.php";

$id = $_GET['id'];

$query = mysqli_query($koneksi, "DELETE FROM obat WHERE id_obat='$id'");

if ($query) {
    header("Location: index.php");
    exit;
} else {
    echo "Gagal menghapus data obat!";
}
?>