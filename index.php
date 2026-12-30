<?php
include 'koneksi.php';
$halaman = $_GET['halaman'] ?? 'tambah';

$data = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY id DESC");
$total = mysqli_num_rows($data);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD DATA BARANG</title>
    <link rel="stylesheet" href="style.css?v=88888">
</head>

<body>

</html>
<header>
    <div class="container">
        <h1 class="judul-logo">
            <img src="logo-kubus.png" alt="Logo">
            Aplikasi Data Barang🛒
        </h1>
        <p>kelola data barang dengan mudah dan praktis</p>
    </div>
</header>
<main class="container">
    <section class="card">
        <div class="table-header">
            <a class="edit" href="index.php?halaman=tambah">
                ➕ Tambah Barang
            </a>

            <a class="edit" href="index.php?halaman=daftar">
                📋 Daftar Barang
            </a>
        </div>
    </section>
    <?php if ($halaman == 'tambah') { ?>
        <section class="card">

            <h2>🧊Tambah barang</2>

                <form method="POST" action="tambah.php">
                    <input type="text" name="nama_barang" placeholder="Nama barang" required>

                    <input type="number" name="stok" placeholder="Stok" required>

                    <input type="number" name="harga" placeholder="Harga" required>
                    </div>

                    <button type="submit" name="tambah">+ simpan Barang</button>
                </form>
        </section>
    <?php } ?>
    <?php if ($halaman == 'daftar') { ?>
        <section class="card">
            <div class="table-header">
                <h2>📋Daftar barang</2>
                    <input type="search" placehorlder="cari nama barang...">
            </div>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>no</th>
                            <th>📦nama barang</th>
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
                                    <a class="edit" href="edit.php?id=<?= $barang['id']; ?>">✏️edit</a>
                                    <a class="delete"
                                        <a class="delete"
                                        href="hapus.php?id=<?= $barang['id']; ?>"
                                        onclick="return confirm('Yakin ingin menghapus barang ini?')">
                                        🗑️Hapus
                                    </a>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <p class="total">total barang: <?= $total; ?></p>
        </section>
    <?php } ?>
</main>
<footer>
    <p></p>

</footer>

</body>

</html>