<?php

include 'db.php';

if(isset($_POST['register_btn'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "INSERT INTO Shopkeeper(UserName, Password)
            VALUES('$username','$password')";

    $result = mysqli_query($conn,$sql);

    if($result){
        echo "Registered Successfully";
    }else{
        echo "Registration Failed";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">

    <title>Register</title>
</head>
<body>

<h1>REGISTER PAGE</h1>

<form method="POST">

    <input type="text" name="username" placeholder="Enter Username"><br><br>

    <input type="password" name="password" placeholder="Enter Password"><br><br>

    <button name="register_btn">Register</button>

</form>

<a href="login.php">Login Here</a>

</body>
</html>