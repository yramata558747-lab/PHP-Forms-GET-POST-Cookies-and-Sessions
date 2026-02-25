<?php
session_start(); // Start session to modify session data
unset($_SESSION["logged_in"]); // Remove only the login flag, keep registered user
header("Location: login.php"); // Redirect to login
exit();
?>