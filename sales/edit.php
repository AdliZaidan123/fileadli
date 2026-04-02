<?php
include '../config/database.php';

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM sales WHERE id=$id")->fetch_assoc();

if (isset($_POST['update'])) {
    $name = $_POST['product_name'];
    $price = $_POST['price'];
    $qty = $_POST['quantity'];
    $total = $price * $qty;

    $conn->query("UPDATE sales SET 
        product_name='$name',
        price='$price',
        quantity='$qty',
        total='$total'
        WHERE id=$id");

    header("Location: index.php");
}
?>

<form method="POST">
    <input type="text" name="product_name" value="<?= $data['product_name'] ?>">
    <input type="number" name="price" value="<?= $data['price'] ?>">
    <input type="number" name="quantity" value="<?= $data['quantity'] ?>">
    <button name="update">Update</button>
</form>