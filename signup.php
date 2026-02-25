<?php
session_start(); // Start session to store user info

$error = ""; // Initialize error message

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form data
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm = $_POST["confirm"];

    // Validation 1: All fields required
    if (empty($username) || empty($email) || empty($password) || empty($confirm)) {
        $error = "All fields are required.";

    // Validation 2: Valid email
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";

    // Validation 3: Password length
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";

    // Validation 4: Confirm password
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";

    } else {
        // Save user info in session
        $_SESSION["registered_user"] = $username;
        $_SESSION["registered_pass"] = $password;

        // Redirect to login page with GET parameter
        header("Location: login.php?status=registered");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Signup</title>
<style>
/* Center the form on the page */
body {
    font-family: Arial, sans-serif;
    background: #f2f2f2;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}

.container {
    background: white;
    padding: 30px;
    border-radius: 8px;
    width: 300px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    text-align: center;
}

input[type="text"], input[type="password"] {
    width: 100%;
    padding: 8px;
    margin: 6px 0;
    border-radius: 4px;
    border: 1px solid #ccc;
}

input[type="submit"] {
    width: 100%;
    padding: 10px;
    background: #2e86de;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

input[type="submit"]:hover { background: #2163b3; }

.error { color: red; margin-bottom: 10px; }
a { color: #2e86de; text-decoration: none; }
</style>
</head>
<body>

<div class="container">
<h2>Library E-Resource Signup</h2>

<!-- Show validation errors -->
<p class="error"><?php echo $error; ?></p>

<form method="POST">
    <input type="text" name="username" placeholder="Username"><br>
    <input type="text" name="email" placeholder="Email"><br>
    <input type="password" name="password" placeholder="Password"><br>
    <input type="password" name="confirm" placeholder="Confirm Password"><br>
    <input type="submit" value="Signup">
</form>

<p><a href="login.php">Go to Login</a></p>
</div>

</body>
</html>