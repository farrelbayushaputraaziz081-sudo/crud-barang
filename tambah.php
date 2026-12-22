
<?php
include 'koneksi.php';

if (isset($_POST['tambah'])) {

    $nama = $_POST['nama_barang'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];

    $query = mysqli_prepare(
        $koneksi,
        "INSERT INTO barang (nama_barang, stok, harga) VALUES (?, ?, ?)"
    );

    mysqli_stmt_bind_param($query, "sid", $nama, $stok, $harga);

    if (mysqli_stmt_execute($query)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal menambahkan barang: " . mysqli_error($koneksi);
    }
}
?>
