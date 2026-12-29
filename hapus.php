<?php
include 'koneksi.php';
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$query = mysqli_prepare($koneksi, "DELETE FROM barang where id = ?");
mysqli_stmt_bind_param($query, "i", $id);

if (mysqli_stmt_execute($query)) {
    header("location: index.php");
    exit;
} else {
    echo "gagal menghapus data barang";
}
