<?php
    include 'db.php';
    $message = "";

    if(isset($_POST['register'])){
        $name = htmlspecialchars($_POST['name']);
        $email = htmlspecialchars($_POST['email']);
        $password = htmlspecialchars($_POST['password']);
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        // check if email already exists
        $check = mysqli_query($connect, "SELECT * FROM users WHERE email='$email'");
        if(mysqli_num_rows($check) > 0){
            $message = "❌ Email already registered!";
        } else {
            $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$hashed')";
            if(mysqli_query($connect, $sql)){
                $message = "✅ Registration successful! <a href='login.php'>Login</a>";
            } else {
                $message = "❌ Something went wrong.";
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="./assets/style.css">
</head>
<body>
    <section class="register-section">
    <div class="container-register">
        <center><h2>Register</h2></center>
        <p style="color:red;">
            <?php echo $message;?>
        </p>
        <form action="" method="POST">
            <input type="text" name="name" placeholder="Full Name" required><br>
            <input type="email" name="email" placeholder="Email Address" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <button type="submit" name="register">Register</button>
        </form>
        <div class="footer-register-text"><p>Already have an account?<a href="login.php">Login here</a></p></div>
    </div>
    </section>
</body>
</html>