<?php
$koneksi = mysqli_connect("localhost", "root", "", "db_barang");

if (!$koneksi) {
    die("koneksi database gagal: " . mysqli_connect_error());
}
?>