<?php
session_start();

if (isset($_COOKIE['remember_user']) && !isset($_SESSION['username'])) {
    $_SESSION['username'] = $_COOKIE['remember_user'];
    header("Location: welcome.php");
    exit();
}

if (isset($_SESSION['username'])) {
    header("Location: welcome.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="login-container">
    <h2>Login</h2>
    <?php
    if (isset($_GET['error'])) {
        echo "<p style='color:red;'>Invalid credentials!</p>";
    }
    ?>
    <form method="POST" action="login.php">
        <label>Username:</label>
        <input type="text" name="username" required><br>

        <label>Password:</label>
        <input type="password" name="password" required><br>

        <label>
            <input type="checkbox" name="remember"> Remember Me
        </label><br>

        <input type="submit" value="Login">
    </form>
</div>
</body>
</html>
