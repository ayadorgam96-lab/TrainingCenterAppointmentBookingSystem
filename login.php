<?php
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);
    $found = false;

    $file = fopen("users.txt", "r");
    while (($line = fgets($file)) !== false) {
        list($user, $pwd) = explode(",", trim($line));
        if ($username == $user && $password == $pwd) {
            $found = true;
            break;
        }
    }
    fclose($file);

    if ($found) {
        $message = "Login successful. Welcome, $username!";
    } else {
        $message = "Login failed. Please check your username and password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h2>Trainee Login</h2>

<form method="post">
    <label>Username</label>
    <input type="text" name="username" value="" placeholder="Enter username" required>

    <label>Password</label>
    <input type="password" name="password" value="" placeholder="Enter password" required>

    <input type="submit" value="Login">
</form>

<div class="message">
    <?php echo $message; ?>
</div>

<br>
<a href="index.php">🏠 Back to Home</a>

</div>

</body>
</html>
