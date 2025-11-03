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
    //Remove this ingredient id from any recipes
    $recipes = mysqli_query($connect, "SELECT id, ingredient_ids FROM recipes");
    while($recipes_id = mysqli_fetch_assoc($recipes)){
        $ids = json_decode($recipes_id['ingredient_ids'], true);
        if(is_array($ids)){
            $new = array_values(array_filter($ids, function($x) use ($id){
                return((int)$x !== $id);
            }));
            // update if changed
            if(count($new) !== count($ids)){
               $new_json =  json_encode($new);
               mysqli_query($connect, "UPDATE recipes SET ingredient_ids = '" . mysqli_real_escape_string($connect, $new_json) . "' WHERE id = " . (int)$recipes_id['id']);
            }
        }
    }

    // finally delete ingredient
    mysqli_query($connect, "DELETE FROM ingredients WHERE id=$id");
    header("Location: ingredients.php");
    exit();

?>