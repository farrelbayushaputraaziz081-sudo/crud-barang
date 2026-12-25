<?php
include 'koneksi.php';

$data = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY id DESC");
$total = mysqli_num_rows($data);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale==1.0">
    <title>CRUD DATA BARANG</title>
    <link rel="stylesheet" href="style.css">

</head>

</html>
<header>
    <div class="container">
        <h1> Aplikasi Crud Data Barang</h1>
    </div>
</header>
<main class="container">
    <section class="card">
        <h2>Tambah barang</2>
            <form method="POST" action="tambah.php">
                <input type="text" name="nama_barang" placeholder="Nama barang" required>

                <input type="number" name="stok" placeholder="Stok" required>

                <input type="number" name="harga" placeholder="Harga" required>
                </div>

                <button type="submit" name="tambah">+ Tambah Barang</button>
            </form>
    </section>
    <section class="card">
        <div class="table-header">
            <h2>Daftar barang</2>
                <input type="search" placehorlder="cari nama barang...">
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>no</th>
                        <th>nama barang</th>
                        <th>stok</th>
                        <th>harga</th>
                        <th>aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    while ($barang = mysqli_fetch_assoc($data)) {
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($barang['nama_barang']); ?></td>
                            <td><?= $barang['stok']; ?></td>
                            <td>Rp <?= number_format($barang['harga'], 0, ',', '.'); ?></td>
                            <td>
                                <a class="edit" href="edit.php?id=<?= $barang['id']; ?>">edit</a>
                                <button class="delete">Hapus</button>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <p class="total">total barang: <?= $total; ?></p>
    </section>

</main>
<footer>
    <p></p>

</footer>
</body>

</html>