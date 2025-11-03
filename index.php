<?php
    include 'db.php';
    session_start();
    if(!isset($_SESSION['user_id'])){
        header("Location: login.php");
        exit();
    }

   $recipes = mysqli_query($connect, "SELECT * FROM recipes ORDER BY id DESC");
    if (!$recipes) {
    die("Query failed: " . mysqli_error($connect));
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recipe List</title>
    <link rel="stylesheet" href="./assets/style.css">
</head>
<body>
    <div class="container">
        <h2 class="page-title">All Recipes</h2>
        <p class="entry-option">
            Welcome, 
            <?php echo isset($_SESSION['name']) ? htmlspecialchars($_SESSION['name']) : 'User'; ?> 
            | <a href="logout.php">Logout</a>
            </p>
        <div style="display:flex; justify-content:space-between;"><a href="add-recipe.php" class="recipe-btn">Add Recipe</a>
        <a href="ingredients.php" class="manage-btn">Manage Ingredients</a></div>
        <hr>

        <table border="1" width="100%">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Ingredients</th>
                <th>Process</th>
                <th>Action</th>
            </tr>

           <?php if($recipes && mysqli_num_rows($recipes) > 0):?>
           <?php while($row = mysqli_fetch_assoc($recipes)): ?>
            <?php
            $names = [];
            if (!empty($row['ingredient_ids'])) {
                $ids = json_decode($row['ingredient_ids'], true);
                if (is_array($ids)) {
                    foreach ($ids as $id) {
                        $query_name = mysqli_query($connect, "SELECT name FROM ingredients WHERE id=$id");
                        $row_name = mysqli_fetch_assoc($query_name);
                        if ($row_name) {
                            $names[] = $row_name['name'];
                        }
                    }
                }
            }
            ?>

            <tr>
            <td><?php echo htmlspecialchars($row['id'], ENT_QUOTES); ?></td>
            <td><?php echo htmlspecialchars($row['name'], ENT_QUOTES); ?></td>
            <td><?php echo htmlspecialchars(implode(', ', $names), ENT_QUOTES); ?></td>
            <td><?php echo nl2br(htmlspecialchars($row['process'], ENT_QUOTES)); ?></td>
                <td><div class="button-edit-delete">
                    <a class="edit" href="edit-recipe.php?id=<?php echo $row['id'];?>">Edit</a>
                    <a class="delete" href="delete-recipe.php?id=<?php echo $row['id'];?>" onclick="return confirm('Delete this recipe?');">Delete</a>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
            <?php else:?>
                <tr><td colspan="5">No recipes found!</td></tr>
            <?php endif;?>
        </table>
    </div>
</body>
</html>