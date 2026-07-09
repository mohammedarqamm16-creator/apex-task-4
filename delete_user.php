<?php
include 'config.php';
session_start();

if(!isset($_SESSION['user']))
{
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

$sql = "DELETE FROM users WHERE id=$id";

if(mysqli_query($conn, $sql))
{
    header("Location: manage_users.php");
    exit();
}
else
{
    echo "Delete Failed!";
}
?>