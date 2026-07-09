<?php
include 'config.php';

if(isset($_POST['register']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users(name,email,password)
            VALUES('$name','$email','$password')";

    if(mysqli_query($conn,$sql))
    {
        echo "Registration Successful!";
    }
    else
    {
        echo "Error!";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
    <script src="validation.js"></script>
</head>

<body>

<div class="container">

<h2>User Registration</h2>

<form method="POST" onsubmit="return validateForm();">

    Name:<br>
    <input type="text" id="name" name="name" required><br><br>

    Email:<br>
    <input type="email" id="email" name="email" required><br><br>

    Password:<br>
    <input type="password" id="password" name="password" required><br><br>

    <input type="submit" name="register" value="Register">

</form>

</div>

</body>
</html>