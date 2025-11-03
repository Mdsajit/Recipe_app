<?php
    include 'db.php';
    session_start();
    if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
    }

    $ingredients = mysqli_query($connect, "SELECT * FROM ingredients ORDER BY id DESC");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ingredients</title>
    <link rel="stylesheet" href="./assets/style.css">
</head>
<body>
    <div class="container">
        <h2>Ingredients</h2>
         <p class="entry-option">Welcome, <?php echo isset($_SESSION['name']) ? htmlspecialchars($_SESSION['name']) : 'Guest'; ?> | <a href="index.php">Recipes</a> | <a href="logout.php">Logout</a></p>
        <div><a href="add-ingredient.php" class="recipe-btn">Add Ingredient</a>

        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Created</th>
                <th>Action</th>
            </tr>
            <?php while($row = mysqli_fetch_assoc($ingredients)):?>
            <tr>
                <td><?php echo $row['id'];?></td>
                <td><?php echo htmlspecialchars($row['name']);?></td>
                <td><?php echo $row['created_at'];?></td>
                <td><div class="button-edit-delete">
                    <a class="edit" href="edit-ingredient.php?id=<?php echo $row['id'];?>">Edit</a>
                    <a class="delete" href="delete-ingredient.php?id=<?php echo $row['id'];?>" onclick="return confirm('Delete this ingredient?This will also remove it from any recipe.')">Delete</a>
                    </div>
                </td>
            </tr>
            <?php endwhile;?>
        </table>

    </div>
</body>
</html>