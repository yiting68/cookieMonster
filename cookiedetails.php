<?php 

// start session
session_start();

$servername = "localhost";
$username = "root";
$password = ""; 
$dbname = "cookiemonster";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$cookie_id = $_GET['product_id'];
$sql = "SELECT * FROM product WHERE product_id = $cookie_id";
$result = $conn->query($sql);
$cookie = $result->fetch_assoc();

if (isset($_POST['add'])) {
	
	if (isset($_SESSION['cart'])) {
		
		$item_array_id = array_column($_SESSION['cart'], "product_id");
		
		// checks if the value of $_POST['product_id'] exists within the array $item_array_id.
		if(in_array($_POST['product_id'], $item_array_id)) {
			// If product is already in the cart, increase the quantity
			// $key represents index, $item is an associative array representing item in the cart
			foreach($_SESSION['cart'] as $key => $item){
				if ($item['product_id'] == $_POST['product_id']){
					$_SESSION['cart'][$key]['quantity'] += 1;
					$_SESSION['cart'][$key]['totalPricePerProduct'] += $_POST['product_price'];
					break;
				}
			}
			
			echo "<script>window.location='cookielisting.php'</script>";
		
		} else {
			// If product is not in the cart, add it with quantity 1
			$count = count($_SESSION['cart']);
			$item_array = array (
				'product_id'=>$_POST['product_id'],
				'quantity' => 1,
				'totalPricePerProduct' => $_POST['product_price']	
		);
		
		$_SESSION['cart'][$count] = $item_array;
		}
		
	} else {
		// If the cart session doesn't exist, create the first product entry with quantity 1
		// Create an array variable
		$item_array = array (
			'product_id'=>$_POST['product_id'],
			'quantity' => 1,
			'totalPricePerProduct' => $_POST['product_price']
		);
		
		// Create new session variable
		$_SESSION['cart'][0] = $item_array;
	}
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $cookie['product_name']; ?> - Details</title>
    <link rel="stylesheet" href="styles/CDstyles.css">
	
</head>
<style>
body {
    background-color: #d9b38c;
}
ul {
    list-style-type: none; /* Remove bullet points */
    padding: 0;
}

ul li {
    display: inline-block;
    margin: 0;
}

ul li a {
    display: inline-block;
    background-color: #f7f9e4; /* Green background */
    color: black; /* White text */
    padding: 10px 20px; /* Padding for the button */
    text-align: center;
    text-decoration: none; /* Remove underline */
    font-size: 16px; /* Font size */
    border-radius: 5px; /* Rounded corners */
    transition: background-color 0.3s ease; /* Smooth transition for hover effect */
}

ul li a:hover {
    background-color: #45a049; /* Darker green on hover */
}

.product-info h1{
	font-family: cursive;
}
.product-info p{
	font-family: Georgia, serif;
}

</style>

<body>

	<ul>
        <li><a href="cookielisting.php"> back to Menu </a></li>
      </ul>   
    <div class="product-detail">
	
        <div class="product-image">
            <img src="<?php echo $cookie['product_image']; ?>" alt="<?php echo $cookie['product_name']; ?>">
		</div>
        <div class="product-info">
            <h1><?php echo $cookie['product_name']; ?></h1>
			 <p>Indulge in a symphony of flavors with our mixed-flavor tin. 
			As you open it, the tantalizing aroma of chocolate, coffee, and classic butter cookies blend together, offering a delightful experience. 
			Enjoy the velvety richness of chocolate, the bold essence of coffee, and the timeless charm of classic butter cookies all in one tin. 
			It's a trio of delight, perfect for sharing and savoring every moment.</p>
			<h2>All Cookies - No Pork, No Lard and Non-Alcoholic.</h2>
            <p class="description"><?php echo $cookie['product_desc']; ?></p>
            <p style="font-family: Trebuchet MS; font-size:20pt"  class="price"> <?php echo "$" . $cookie['product_price']; ?></p>
          
		  <form method="post">
             
				<input type="hidden" name="cookie_id" value="<?php echo $cookie['product_id']; ?>">
                <!--<label for="quantity">Quantity:</label>
                <input type="number" name="quantity" id="quantity" value="1" min="1">
				-->
				<button type="submit" class="btn-add-to-cart" name="add">Add to Cart</button>
				<input type="hidden" name="product_id" value="<?php echo htmlspecialchars($cookie['product_id']); ?>">
				<input type="hidden" name="product_price" value="<?php echo htmlspecialchars($cookie['product_price']); ?>">
            </form>
			<p >Shipping Method:</p>
			<p>Normally DHL/GDex took 2-3 days to deliver, it's depend on GDex arrangement &#x1F60A;</p>
			

        </div>
    </div>
</body>
</html>
