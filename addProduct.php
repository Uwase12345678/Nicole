<?php

include 'db.php';

if(isset($_POST['add_btn'])){

    $productname = $_POST['productname'];

    $sql = "INSERT INTO Product(ProductName)
            VALUES('$productname')";

    $result = mysqli_query($conn,$sql);

    if($result){
        echo "Product Added";
    }else{
        echo "Failed";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">

    <title>Add Product</title>
</head>
<body>

<h1>ADD PRODUCT</h1>

<form method="POST">

    <input type="text" name="productname"
    placeholder="Enter Product Name"><br><br>

    <button name="add_btn">Add Product</button>

</form>

</body>
</html>