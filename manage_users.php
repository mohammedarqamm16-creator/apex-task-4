<?php
include 'config.php';
session_start();

if(!isset($_SESSION['user']))
{
    header("Location: login.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM users");
?>

<!DOCTYPE html>
<html>

<head>
    <title>Manage Users</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h2>Manage Users</h2>

<table border="1" cellpadding="10" cellspacing="0" width="100%">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Action</th>
    </tr>

<?php
while($row = mysqli_fetch_assoc($result))
{
?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td>
            <a href="edit_user.php?id=<?php echo $row['id']; ?>">Edit</a> |
            <a href="delete_user.php?id=<?php echo $row['id']; ?>">Delete</a>
        </td>
    </tr>

<?php
}
?>

</table>

<br>

<a href="dashboard.php">Dashboard</a> |
<a href="logout.php">Logout</a>

</div>

</body>
</html>