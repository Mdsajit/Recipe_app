<?php
    include 'db.php';
    session_start();
    if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}


    $msg = "";
    if(isset($_POST['submit'])){
        $name = mysqli_real_escape_string($connect, trim($_POST['name']));
        if($name == ''){
            $msg = "Ingredient name can't be empty.";
        } else {
            $check_ingredient = mysqli_query($connect, "SELECT id FROM ingredients WHERE name = '$name'");
            if(mysqli_num_rows($check_ingredient) > 0){
                $msg = "Your Ingredients already exists";
            } else {
                mysqli_query($connect, "INSERT INTO ingredients (name) VALUES ('$name')");
                $msg = "Ingredient added.";
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Add Ingredient</title>
    <link rel="stylesheet" href="./assets/style.css">
</head>
<body>
    <div class="container">
         <center><h2>Add Ingredient</h2></center>
        <p><a href="ingredients.php" class="recipe-btn">Back to Ingredients</a></p>
        <?php if($msg):?> 
        <p class="notice"><?php echo htmlspecialchars($msg); ?></p>
        <?php endif;?>

        <form action="" method="POST">
            <input type="text" name="name" placeholder="Ingredient name" required>
            <button  type="submit" name="submit">Add Ingredient</button>
        </form>
    </div>
</body>
</html>