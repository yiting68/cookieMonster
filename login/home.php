<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: ./index.php"); // Redirect to login if not authenticated
    exit;
}

// Display the welcome message
echo "Welcome to the home page, " . htmlspecialchars($_SESSION['username']);

?>
