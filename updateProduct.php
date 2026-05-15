<?php

include 'db.php';

$id = $_GET['id'];

$select = "SELECT * FROM Product
           WHERE ProductCode='$id'";

$result = mysqli_query($conn,$select);

$row = mysqli_fetch_assoc($result);

if(isset($_POST['update_btn'])){

    $name = $_POST['productname'];

    $update = "UPDATE Product
               SET ProductName='$name'
               WHERE ProductCode='$id'";

    $runUpdate = mysqli_query($conn,$update);

    if($runUpdate){
        header("Location: viewProducts.php");
    }else{
        echo "Update Failed";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>UPDATE PRODUCT</h1>

<form method="POST">

<input type="text"
name="productname"
value="<?php echo $row['ProductName']; ?>">

<br><br>

<button name="update_btn">Update</button>

</form>

</body>
</html>