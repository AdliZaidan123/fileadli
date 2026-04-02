<?php
session_start();
include '../config/database.php';

if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $data = $conn->query("SELECT * FROM users WHERE username='$user'");
    $row = $data->fetch_assoc();

    if ($row && password_verify($pass, $row['password'])) {
        $_SESSION['user'] = $row['username'];
        header("Location: ../dashboard/index.php");
    } else {
        echo "Login gagal";
    }
}
?>

<form method="POST">
    <h2>Login</h2>
    <input type="text" name="username">
    <input type="password" name="password">
    <button name="login">Login</button>
</form>