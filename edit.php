<?php
include 'koneksi.php';
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$data = mysqli_query($koneksi, "SELECT * FROM barang WHERE id =$id");
$barang = mysqli_fetch_assoc($data);

if (!$barang) {
    die("Data barang tidak ditemukan");
}
if (isset($_POST['update'])) {
    $nama = $_POST['nama_barang'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];

    $query = mysqli_prepare(
        $koneksi,
        "UPDATE barang SET nama_barang= ?, stok = ?, harga = ? WHERE id =?"
    );

    mysqli_stmt_bind_param($query, "sidi", $nama, $stok, $harga, $id);

    if (mysqli_stmt_execute($query)) {
        header("Location: index.php");
        exit;
    } else {
        echo "gagal mengubah data";
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>EDIT barang</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h2>EDIT DATA BARANG</h2>
    <form method="POST">
        <input type="text" name="nama_barang" value="<?= htmlspecialchars($barang['nama_barang']); ?>
        >" requered>

        <input type="number" name="stok"
            value="<? $barang['stok']; ?>" required>

        <input type="number" name="harga"
            value="<?= $barang['harga']; ?>" required>

        <button type="submit" name="update">simpan perubahan</button>
    </form>
    </form>
</body>

</html>