<?php
session_start();
include '../config/database.php';

if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
}

$totalSales = $conn->query("SELECT SUM(total) as total FROM sales")->fetch_assoc()['total'];
$countSales = $conn->query("SELECT COUNT(*) as count FROM sales")->fetch_assoc()['count'];
?>

<link rel="stylesheet" href="../assets/style.css">

<div class="navbar">
    POS APP |
    <a href="../sales/index.php">Penjualan</a>
    <a href="../auth/logout.php">Logout</a>
</div>

<div class="container">
    <div class="card">
        <h2>Dashboard</h2>
        <p>Total Penjualan: Rp <?= $totalSales ?></p>
        <p>Jumlah Transaksi: <?= $countSales ?></p>
    </div>
</div>