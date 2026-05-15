<?php

include 'db.php';

$stockin = mysqli_query($conn,"SELECT * FROM ProductIn");

$stockout = mysqli_query($conn,"SELECT * FROM ProductOut");

?>

<!DOCTYPE html>
<html>
<head>
     <link rel="stylesheet" href="style.css">
    <title>Reports</title>
</head>
<body>

<h1>STOCK IN REPORT</h1>

<table border="2" cellpadding="10">

<tr>
    <th>Product Code</th>
    <th>Quantity</th>
    <th>Total Price</th>
</tr>

<?php while($row = mysqli_fetch_assoc($stockin)){ ?>

<tr>

<td><?php echo $row['ProductCode']; ?></td>

<td><?php echo $row['Quantity']; ?></td>

<td><?php echo $row['TotalPrice']; ?></td>

</tr>

<?php } ?>

</table>

<br><br>

<h1>STOCK OUT REPORT</h1>

<table border="2" cellpadding="10">

<tr>
    <th>Product Code</th>
    <th>Quantity</th>
    <th>Total Price</th>
</tr>

<?php while($row = mysqli_fetch_assoc($stockout)){ ?>

<tr>

<td><?php echo $row['ProductCode']; ?></td>

<td><?php echo $row['Quantity']; ?></td>

<td><?php echo $row['TotalPrice']; ?></td>

</tr>

<?php } ?>

</table>

</body>
</html>
