<?php
    include 'db.php';
    session_start();
    $message = "";

    if(isset($_POST['login'])){
        $email = htmlspecialchars($_POST['email']);
        $password = htmlspecialchars($_POST['password']);
        
        $query = mysqli_query($connect, "SELECT * FROM users WHERE email='$email'");
        if(mysqli_num_rows($query) > 0){
            $user = mysqli_fetch_assoc($query);
            if(password_verify($password, $user['password'])){
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                header('Location: index.php');
                exit();
            } else {
                $message = "❌ Incorrect password!";
            }
        } else {
            $message = "❌ No user found with this email.";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="./assets/style.css">
</head>
<body>
    <section class="register-section">
        <div class="container-register"> 
            <center><h2>Login</h2></center>
            <p style="color:red;"><?php echo $message; ?></p>
            <form action="" method="POST">
                <input type="email" name="email" placeholder="Enter Your Email" required><br>
                <input type="password" name="password" placeholder="Enter Your Password" required><br>
                <button type="submit" name="login">Login</button>
            </form>
            <div class="footer-register-text">
            <p>Don't have an account? <a href="register.php">Register</a></p>
            </div>
        </div>
    </section>
</body>
</html>