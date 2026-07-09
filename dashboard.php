<?php
session_start();

if (!isset($_SESSION['user']))
{
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h2>Welcome <?php echo $_SESSION['user']; ?></h2>

    <br>

    <a href="manage_users.php">Manage Users</a>

    <br><br>

    <a href="logout.php">Logout</a>

</div>
<--test-->
</body>
</html>