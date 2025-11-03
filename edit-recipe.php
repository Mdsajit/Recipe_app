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
$msg = "";

// load recipe
$res = mysqli_query($connect, "SELECT * FROM recipes WHERE id=$id");
if (mysqli_num_rows($res) == 0) {
    header("Location: index.php");
    exit();
}
$recipe = mysqli_fetch_assoc($res);
$selected_ids = json_decode($recipe['ingredient_ids'], true);
if (!is_array($selected_ids)) $selected_ids = [];

$ings = mysqli_query($connect, "SELECT * FROM ingredients ORDER BY name ASC");

if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($connect, trim($_POST['name']));
    $process = mysqli_real_escape_string($connect, trim($_POST['process']));
    $sel = isset($_POST['ingredients']) && is_array($_POST['ingredients']) ? $_POST['ingredients'] : [];

    $safe = [];
    foreach ($sel as $s) {
        $s = (int)$s;
        if ($s > 0) $safe[] = $s;
    }

    if ($name === '' || $process === '' || count($safe) === 0) {
        $msg = "Please fill all fields and select at least one ingredient.";
    } else {
        $json_ids = mysqli_real_escape_string($connect, json_encode($safe));
        mysqli_query($connect, "UPDATE recipes SET name='$name', ingredient_ids='$json_ids', process='$process' WHERE id=$id");
        $msg = "Recipe updated.";
        // reload
        $res = mysqli_query($connect, "SELECT * FROM recipes WHERE id=$id");
        $recipe = mysqli_fetch_assoc($res);
        $selected_ids = json_decode($recipe['ingredient_ids'], true);
        if (!is_array($selected_ids)) $selected_ids = [];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Recipe</title>
    <link rel="stylesheet" href="./assets/style.css">
</head>
<body>
<div class="container">
    <center><h2>Edit Recipe</h2></center>
    <p><a href="index.php">Back to Recipes</a></p>
    <?php if ($msg): ?><p class="notice"><?php echo htmlspecialchars($msg); ?></p><?php endif; ?>

    <form method="POST">
        <input type="text" name="name" value="<?php echo htmlspecialchars($recipe['name']); ?>" required>

        <label>Select Ingredients (Ctrl / Cmd + click for multiple):</label>
        <select name="ingredients[]" multiple size="6" required>
            <?php
            // rewind result set for ingredients
            mysqli_data_seek($ings, 0);
            while ($ing = mysqli_fetch_assoc($ings)):
                $sel = in_array($ing['id'], $selected_ids) ? 'selected' : '';
            ?>
                <option value="<?php echo $ing['id']; ?>" <?php echo $sel; ?>><?php echo htmlspecialchars($ing['name']); ?></option>
            <?php endwhile; ?>
        </select>

        <textarea name="process" rows="6" required><?php echo htmlspecialchars($recipe['process']); ?></textarea>

        <button type="submit" name="submit">Update Recipe</button>
    </form>
</div>
</body>
</html>
