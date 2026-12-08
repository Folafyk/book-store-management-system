<?php
session_start();

include("../config/db.php");

$message="";

if(isset($_POST['login']))
{
    $username=$_POST['username'];
    $password=$_POST['password'];

    $sql="SELECT * FROM users WHERE username='$username'";

    $result=mysqli_query($conn,$sql);

    if(mysqli_num_rows($result)==1)
    {
        $user=mysqli_fetch_assoc($result);

        if(password_verify($password,$user['password']))
        {
            $_SESSION['username']=$username;

            header("Location: ../index.php");
            exit();
        }
        else
        {
            $message="Incorrect password.";
        }
    }
    else
    {
        $message="Username not found.";
    }
}
?>

<!DOCTYPE html>

<html>

    <head>

    <title>Login</title>

        <link rel="stylesheet" href="../css/style.css">

    </head>

    <body>

        <div class="container">

        <h2>Bookstore Login</h2>

        <form method="POST">

            <label>Username</label>

            <input type="text" name="username" required>

            <label>Password</label>

            <input type="password" name="password" required>

            <input type="submit" name="login" value="Login">

        </form>

    <div class="message">

    <?php echo $message; ?>

    </div>

    <div class="links">

    Don't have an account?

    <br><br>

    <a href="register.php">Register Here</a>

    </div>

    </div>

    </body>

</html>