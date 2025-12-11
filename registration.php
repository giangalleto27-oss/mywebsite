<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Registration</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php 
require "user.php";
$user = new User();

$successMessage = "";
$errorMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    if ($password !== $confirm_password) {
        $errorMessage = "Passwords do not match!";
    } else {
        $message = $user->register($username, $password);

        if ($message === "Registration successful") {
            $successMessage = 
                "<div class='success-box'>
                    Registration Successful!<br>
                    <a href='login.php'>Login Now</a>
                </div>";
        } else {
            $errorMessage = $message;
        }
    }
}
?>

    <div class="registration-container">

    <?php 
        if (!empty($errorMessage)) echo "<p class='error-msg'>$errorMessage</p>";
        if (!empty($successMessage)) echo $successMessage;
    ?>

    <h1 class="reg-header">Create Your Library<br>Account</h1>
    <p class="reg-p">Get started with your Library. Create an<br>account to manage and track your favorite<br>books.</p>

    <form class="reg-form" method="POST" action="registration.php">

        <div class="input-group">
            <i class='bx bx-user'></i>
            <input class="username-reg" type="text" name="username" placeholder="Enter Username" required>
        </div>

        <div class="input-group">
            <i class='bx bx-lock-alt'></i>
            <input class="password-reg" type="password" name="password" placeholder="Enter Password" required>
        </div>

        <div class="input-group">
            <i class='bx bx-lock-alt'></i>
            <input class="comfirm-pass" type="password" name="confirm_password" placeholder="Confirm Password" required>
        </div>

        <div class="button-wrapper">
            <button class="cancel-btn" type="button" onclick="window.location.href='login.php'">Cancel</button>
            <button class="create-btn" type="submit">Create</button>
        </div>

    </form>
</div>

</body>
</html>