<?php
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    if ($username != "" && $password != "") {
        $file = fopen("users.txt", "a");
        fwrite($file, $username . "," . $password . "\n");
        fclose($file);

        $message = "Registration completed successfully!";
    } else {
        $message = "Please fill in all fields.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h2>Trainee Registration</h2>

<form method="post">
    <label>Username</label>
    <input type="text" name="username" value="" placeholder="Enter username" required>

    <label>Password</label>
    <input type="password" name="password" value="" placeholder="Enter password" required>

    <input type="submit" value="Register">
</form>

<div class="message">
    <?php echo $message; ?>
</div>

<br>
<a href="index.php">🏠 Back to Home</a>

</div>

</body>
</html>
