<?php
$conn = new mysqli("localhost", "adli", "sistem", "pos_app");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>