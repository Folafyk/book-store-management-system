<?php
session_start();
include("../config/db.php");

$message = "";

if (isset($_POST['register']))
{
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password))
    {
        $message = "Please fill in all fields.";
    }
    else
    {
        $check = "SELECT * FROM users WHERE username='$username'";
        $result = mysqli_query($conn, $check);

        if (mysqli_num_rows($result) > 0)
        {
            $message = "Username already exists.";
        }
        else
        {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users(username, password)
                    VALUES('$username', '$hashedPassword')";

            if (mysqli_query($conn, $sql))
            {
                $_SESSION['username'] = $username;

                header("Location: ../index.php");
                exit();
            }
            else
            {
                $message = "Registration failed.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Register</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="container">

    <h2>Create Account</h2>

    <?php
    if ($message != "")
    {
        echo "<p class='error'>$message</p>";
    }
    ?>

    <form method="POST">

        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit" name="register">
            Register
        </button>

    </form>

    <p class="bottom-text">
        Already have an account?
        <a href="login.php">Login Here</a>
    </p>

</div>

</body>
</html>