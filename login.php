<?php
session_start(); // Start session to access registered user data

$message = "";

// Show message if user just registered
if (isset($_GET["status"])) {
    $message = "Signup successful. Please login.";
}

// Login check
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    if (isset($_SESSION["registered_user"]) &&
        $username == $_SESSION["registered_user"] &&
        $password == $_SESSION["registered_pass"]) {

        $_SESSION["logged_in"] = true; // Mark user as logged in
        session_regenerate_id(true); // Regenerate session ID for security
        setcookie("library_user", $username, time() + 3600); // Set cookie for 1 hour
        header("Location: dashboard.php");
        exit();
    } else {
        $message = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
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

        input[type="text"],
        input[type="password"] {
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

        input[type="submit"]:hover {
            background: #2163b3;
        }

        .info {
            color: green;
            margin-bottom: 10px;
        }

        a {
            color: #2e86de;
            text-decoration: none;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Library E-Resource Login</h2>
        <p class="info"><?php echo $message; ?></p>

        <?php if (!empty($_POST)): ?>
            <pre style="text-align:left; background:#f0f0f0; padding:10px; border-radius:4px; font-size:13px;"><?php print_r($_POST); ?></pre>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Username">
            <input type="password" name="password" placeholder="Password"><br><br>
            <input type="submit" value="Login">
        </form>

        <p><a href="signup.php">Create account</a></p>
    </div>

</body>
</html>