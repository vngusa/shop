<?php
$conn = new mysqli("MySQL-8.0", "root", "", "electronic-shop");

$result = $conn->query("SELECT * FROM products");

$products = $result->fetch_all(MYSQLI_ASSOC);
?>