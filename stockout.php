<?php

include 'db.php';

$product = mysqli_query($conn,"SELECT * FROM Product");

if(isset($_POST['save_btn'])){

    $code = $_POST['productcode'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];

    $total = $quantity * $price;

    $sql = "INSERT INTO ProductOut
    (ProductCode,DateTime,Quantity,UnitPrice,TotalPrice)

    VALUES('$code',NOW(),'$quantity','$price','$total')";

    $result = mysqli_query($conn,$sql);

    if($result){
        echo "Stock In Saved";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">

    <title>Stock In</title>
</head>
<body>

<h1>STOCK IN</h1>

<form method="POST">

<select name="productcode">

<?php while($row = mysqli_fetch_assoc($product)){ ?>

<option value="<?php echo $row['ProductCode']; ?>">

<?php echo $row['ProductName']; ?>

</option>

<?php } ?>

</select>

<br><br>

<input type="number" name="quantity"
placeholder="Quantity"><br><br>

<input type="number" name="price"
placeholder="Unit Price"><br><br>

<button name="save_btn">Save</button>

</form>

</body>
</html>