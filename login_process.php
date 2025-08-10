<?php

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cookiemonster";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve form data
$user = $_POST['username'];
$pass = $_POST['password'];

// Check if form data is received
if (empty($user) || empty($pass)) {
    die("Username or password not provided.");
}

// Prepare and execute SQL statement
$sql = "SELECT password_hash FROM users WHERE username = ?";
$stmt = $conn->prepare($sql);

if ($stmt === false) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("s", $user);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows == 1) {
    $stmt->bind_result($hashed_password);
    $stmt->fetch();
    
    // Verify password
    if (password_verify($pass, $hashed_password)) {
        // Password is correct, start session and redirect user
        session_start();
        $_SESSION['username'] = $user;
        header("Location: ./homepage.php"); // Redirect to homepage.php
        exit;
    } else {
        echo '<script>alert("Invalid username or password");
		      window.location.href = "index.php";</script>';
    }
} else {
	 
    echo  '<script>
                alert("Invalid username or password");
                window.location.href = "index.php"; // Redirect to login.php after alert
              </script>';
}

$stmt->close();
$conn->close();
?>
