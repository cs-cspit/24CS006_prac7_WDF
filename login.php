<?php
session_start();
require 'users.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (isset($users[$username]) && $users[$username] === $password) {
        // Set session
        $_SESSION['username'] = $username;

        if (isset($_POST['remember'])) {
            setcookie("remember_user", $username, time() + (86400 * 7), "/"); 
        }

        header("Location: welcome.php");
        exit();
    } else {
      
        header("Location: index.php?error=1");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
