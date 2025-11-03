<?php
include 'db.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}
$id = (int)$_GET['id'];
mysqli_query($connect, "DELETE FROM recipes WHERE id=$id");
header("Location: index.php");
exit();
?>
