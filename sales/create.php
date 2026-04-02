<?php
include '../config/database.php';

if (isset($_POST['save'])) {
    $name = $_POST['product_name'];
    $price = $_POST['price'];
    $qty = $_POST['quantity'];
    $total = $price * $qty;

    $conn->query("INSERT INTO sales (product_name,price,quantity,total)
                  VALUES ('$name','$price','$qty','$total')");

    header("Location: index.php");
}
?>

<form method="POST">
    <input type="text" name="product_name" placeholder="Produk">
    <input type="number" name="price" placeholder="Harga">
    <input type="number" name="quantity" placeholder="Qty">
    <button name="save">Simpan</button>
</form>