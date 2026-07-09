<?php
include 'config.php';
session_start();

if(!isset($_SESSION['user']))
{
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

if(isset($_POST['update']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];

    $sql = "UPDATE users SET name='$name', email='$email' WHERE id=$id";

    if(mysqli_query($conn, $sql))
    {
        header("Location: manage_users.php");
        exit();
    }
    else
    {
        echo "Update Failed!";
    }
}

$result = mysqli_query($conn, "SELECT * FROM users WHERE id=$id");
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit User</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h2>Edit User</h2>

<form method="POST">

    Name:<br>
    <input type="text" name="name" value="<?php echo $user['name']; ?>" required><br><br>

    Email:<br>
    <input type="email" name="email" value="<?php echo $user['email']; ?>" required><br><br>

    <input type="submit" name="update" value="Update">

</form>

<br>

<a href="manage_users.php">Back to Manage Users</a>

</div>

</body>
</html>