<?php

include 'db.php';

$sql = "SELECT * FROM Product";

$result = mysqli_query($conn,$sql);

$rows = mysqli_fetch_all($result,MYSQLI_ASSOC);

if(isset($_POST['delete_btn'])){

    $id = $_POST['product_id'];

    $deleteQuery = "DELETE FROM Product
                    WHERE ProductCode='$id'";
                    
    $runDelete = mysqli_query($conn,$deleteQuery);

    if($runDelete){
        header("Location: viewProducts.php");
    }else{
        echo "Delete Failed";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="products-container">

    <div class="products-card">

        <div class="top-section">

            <h1>VIEW PRODUCTS</h1>

            <a href="dashboard.php" class="dashboard-back-btn">
    ← Back to Dashboard
</a>

            <a href="addProduct.php" class="add-product-btn">
                + Add Product
            </a>

        </div>

        <table class="product-table">

        <thead>

        <tr>
            <th>Code</th>
            <th>Product Name</th>
            <th>Action</th>
        </tr>

        </thead>

        <tbody>

        <?php

        foreach($rows as $row){

        ?>

        <tr>

        <td><?php echo $row['ProductCode']; ?></td>

        <td><?php echo $row['ProductName']; ?></td>

        <td>

        <form method="POST" class="action-form">

        <input type="hidden"
        name="product_id"
        value="<?php echo $row['ProductCode']; ?>">

        <button name="delete_btn" class="delete-btn">
            Delete
        </button>

        <a href="updateProduct.php?id=<?php echo $row['ProductCode']; ?>"
        class="edit-btn">
            Edit
        </a>

        </form>

        </td>

        </tr>

        <?php } ?>

        </tbody>

        </table>

    </div>

</div>

</body>
</html>