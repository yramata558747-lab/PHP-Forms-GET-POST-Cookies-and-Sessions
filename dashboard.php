<?php
session_start();

// Protect dashboard: only logged-in users
if (!isset($_SESSION["logged_in"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Library E-Resource Dashboard</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f2f2f2;
    margin: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

.dashboard-container {
    background: white;
    padding: 40px;
    border-radius: 12px;
    width: 400px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    text-align: center;
}

.dashboard-container img {
    width: 150px; 
    margin-bottom: 20px;
}

h2 {
    color: #2e86de;
    margin-bottom: 20px;
}

.welcome-text {
    font-size: 18px;
    margin-bottom: 30px;
    color: #333;
}

.logout-btn {
    display: inline-block;
    padding: 10px 20px;
    background: #e74c3c;
    color: white;
    border-radius: 6px;
    text-decoration: none;
    font-weight: bold;
}

.logout-btn:hover {
    background: #c0392b;
}
</style>
</head>
<body>

<div class="dashboard-container">
    
    <img src="logo.png" alt="YIE-Library Logo">

    <h2>Library E-Resource Dashboard</h2>

    <p class="welcome-text">Welcome, <?php echo $_SESSION["registered_user"]; ?>!</p>

    <a class="logout-btn" href="logout.php">Logout</a>
</div>

</body>
</html>