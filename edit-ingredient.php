<?php
    include 'db.php';
    session_start();
    if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
    }
    
    if (!isset($_GET['id'])) {
    header("Location: ingredients.php");
    exit();

    }
    
    $id = (int)$_GET['id'];
    $msg = "";

    $res = mysqli_query($connect, "SELECT * FROM ingredients WHERE id=$id");
    if(mysqli_num_rows($res) == 0){
        header("Location: ingredients.php");
        exit();
    }

    $row = mysqli_fetch_assoc($res);
    if(isset($_POST['submit'])){
        $name = mysqli_real_escape_string($connect, trim($_POST['name']));
        if($name === ''){
            $msg = "Name cannot be empty";
        } else {
            $check_edit_ingredient = mysqli_query($connect, "SELECT id FROM ingredients WHERE name='$name' AND id != $id");
            if(mysqli_num_rows($check_edit_ingredient) > 0){
                $msg = "Another ingredient with this name exists";
            } else {
                mysqli_query($connect, "UPDATE ingredients SET name='$name' WHERE id=$id");
                $msg = "Updated Successfully.";
                $res = mysqli_query($connect, "SELECT * FROM ingredients WHERE id=$id");
                $row = mysqli_fetch_assoc($res);
            }
        }
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Ingredient</title>
    <link rel="stylesheet" href="./assets/style.css">
</head>
<body>
    <div class="container">
        <center><h2>Edit Ingredient</h2></center>
        <p></p>
        <form action="" method="POST"> 
            <input type="text" name="name" value="" required>
            <button type="submit" name="submit">Update</button>
        </form>
    </div>
</body>
</html>