<?php
// Connect to the database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cookiemonster";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve all products from the database to be outputted as menu
function getData() {
	$sql = "SELECT * FROM product";
	$products = mysqli_query($conn, $sql);
	
	if (mysqli_num_rows($products) > 0) {
		return $products;
	}
}

// Get the data from the POST request
$product_id = $_POST['product_id'];
$quantity = $_POST['quantity'];
$user_id = $_POST['user_id'];

// Insert or update the cartLine table
$sql = "INSERT INTO cartLine (product_id, quantity, user_id) VALUES (?, ?, ?)
        ON DUPLICATE KEY UPDATE quantity = quantity + VALUES(quantity)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iii", $product_id, $quantity, $user_id);

if ($stmt->execute()) {
    echo "success";
} else {
    echo "error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
