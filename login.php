<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Login</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<?php 
session_start();
require "user.php";

$user = new User();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $message = $user->login($username, $password);

    if ($message == "Login successful") {
        $_SESSION["username"] = $username;
        header("Location: library.php");
        exit();
    } else {
        echo "<p style='color:red;'>$message</p>";
    }
}
?>

<h1 class="login-header">Library Book List</h1>
<h2 class="login-header2">Log In</h2>

<form method="POST" action="login.php">
    <input class="username" type="text" placeholder="Username" name="username" required><br><br>
    <input class="password" type="password" placeholder="Password" name="password" required><br><br>
    <button class="login-btn" type="submit">Login</button>
</form>

<br>
<p class="register-btn">Don’t have an account? <a href="registration.php">Register</a></p>

</body>
</html>