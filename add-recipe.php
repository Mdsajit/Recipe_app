<?php
include 'db.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$msg = "";
$ings = mysqli_query($connect, "SELECT * FROM ingredients ORDER BY name ASC");

if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($connect, trim($_POST['name']));
    $process = mysqli_real_escape_string($connect, trim($_POST['process']));
    $selected = isset($_POST['ingredients']) && is_array($_POST['ingredients']) ? $_POST['ingredients'] : [];

    // ensure selected are integers and exist
    $safe_ids = [];
    foreach ($selected as $s) {
        $s = (int)$s;
        if ($s > 0) $safe_ids[] = $s;
    }

    if ($name === '' || $process === '' || count($safe_ids) === 0) {
        $msg = "Please fill all fields and select at least one ingredient.";
    } else {
        $json_ids = mysqli_real_escape_string($connect, json_encode($safe_ids));
        mysqli_query($connect, "INSERT INTO recipes (name, ingredient_ids, process) VALUES ('$name', '$json_ids', '$process')");
        $msg = "Recipe added.";
        // optional: clear form inputs (but since redirect isn't used, we just show message)
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Recipe</title>
    <link rel="stylesheet" href="./assets/style.css">
</head>
<body>
<div class="container">
    <center><h2>Add Recipe</h2></center>
    <p><a href="index.php">Back to Recipes</a></p>
    <?php if ($msg): ?><p class="notice"><?php echo htmlspecialchars($msg); ?></p><?php endif; ?>

    <form method="POST">
        <input type="text" name="name" placeholder="Recipe name" required>

        <label>Select Ingredients (Ctrl / Cmd + click for multiple):</label>
        <select name="ingredients[]" multiple size="6" required>
            <?php while ($ing = mysqli_fetch_assoc($ings)): ?>
                <option value="<?php echo $ing['id']; ?>"><?php echo htmlspecialchars($ing['name']); ?></option>
            <?php endwhile; ?>
        </select>

        <textarea name="process" rows="6" placeholder="Cooking process / steps" required></textarea>

        <button type="submit" name="submit">Add Recipe</button>
    </form>
</div>
</body>
</html>
