<?php

session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}

?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">

    <title>Dashboard</title>
</head>
<body>

<h1>WELCOME TO XY_STORE LTD</h1>

<a href="addProduct.php">Add Product</a><br><br>

<a href="viewProducts.php">View Products</a><br><br>

<a href="stockin.php">Stock In</a><br><br>

<a href="stockout.php">Stock Out</a><br><br>

<a href="report.php">Reports</a><br><br>

<a href="logout.php">Logout</a>

</body>
</html>