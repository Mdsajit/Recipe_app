<?php

    $host = "localhost";
    $user = "root";
    $pass = "";
    $dbname = "recipe_app";

    $connect = mysqli_connect($host, $user, $pass, $dbname);

    if(!$connect){
        die("Database connection failed: " . mysqli_connect_error());
    }

?>