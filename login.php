<?php

session_start();

include 'db.php';

if(isset($_POST['login_btn'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM Shopkeeper
            WHERE UserName='$username'
            AND Password='$password'";

    $result = mysqli_query($conn,$sql);

    $rows = mysqli_num_rows($result);

    if($rows > 0){

        $_SESSION['user'] = $username;

        header("Location: dashboard.php");

    }else{
        echo "Invalid Username or Password";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">

    <title>Login</title>
</head>
<body>

<h1>LOGIN PAGE</h1>

<form method="POST">

    <input type="text" name="username" placeholder="Enter Username"><br><br>

    <input type="password" name="password" placeholder="Enter Password"><br><br>

    <button name="login_btn">Login</button>

</form>

</body>
</html>
