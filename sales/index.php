<?php
session_start();
include '../config/database.php';

$data = $conn->query("SELECT * FROM sales");
?>

<link rel="stylesheet" href="../assets/style.css">

<div class="navbar">
    <a href="../dashboard/index.php">Dashboard</a>
    <a href="create.php">Tambah</a>
</div>

<div class="container">
    <div class="card">
        <h2>Data Penjualan</h2>
        <table border="1" width="100%">
            <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Qty</th>
                <th>Total</th>
                <th>Aksi</th>
            </tr>

            <?php while($row = $data->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['product_name'] ?></td>
                <td><?= $row['price'] ?></td>
                <td><?= $row['quantity'] ?></td>
                <td><?= $row['total'] ?></td>
                <td>
                    <a href="edit.php?id=<?= $row['id'] ?>">Edit</a>
                    <a href="delete.php?id=<?= $row['id'] ?>">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</div>