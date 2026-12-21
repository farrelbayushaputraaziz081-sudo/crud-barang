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
            <form>
                <div class="form-group">
                    <input type="text" placeholder="nama barang">
                    <input type="number" placeholder="stok">
                    <input type="number" placeholder="harga">
                </div>
                <button type="button">+tambah barang </button>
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
                    <tr>
                        <td>1</td>
                        <td>pensil</td>
                        <td>50</td>
                        <td>rp 2.000</td>
                        <td>
                            <button class="edit">Edit</button>
                            <button class="delete">hapus</button>
                        </td>
                    </tr>
                    <td>2</td>
                    <td>buku tulis</td>
                    <td>30</td>
                    <td>rp 5.000</td>
                    <td>
                        <button class="edit">edit</button>
                        <button class="delete">hapus</button>
                    </td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>penghapus</td>
                        <td>40</td>
                        <td>rp 1.000</td>
                        <td>
                            <button class="edit">edit</button>
                            <button class="delete">hapus</button>
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>
        <p class="total">total barang :3</p>
    </section>

</main>
<footer>
    <p></p>

</footer>
</body>
</html>