<?php 

// start session
session_start();

require_once("php/CreateDb.php");
require_once("./php/component.php");

// create instance of CreateDb class
$database = new CreateDb(dbname:"cookiemonster", tablename:"product");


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

// Decrement the product quantity if minus button is selected
if (isset($_POST['minusQuantity'])) {
	
	if (isset($_SESSION['cart'])) {
		foreach($_SESSION['cart'] as $key => $item){
			if ($item['product_id'] == $_POST['product_id']){
				// Remove the product if the quantity <= 0
				if ($_SESSION['cart'][$key]['quantity'] == 1){
					unset($_SESSION['cart'][$key]);
				} // Decrement the product if the quantity != 0
				else{
					$_SESSION['cart'][$key]['quantity'] -= 1;
					$_SESSION['cart'][$key]['totalPricePerProduct'] -= $_POST['product_price'];
				}
				break;
			}
			
		}
		echo "<script>window.location='cookielisting.php'</script>";
	}	
}

// Increment the product quantity if add button is selected
if (isset($_POST['addQuantity'])) {
	
    if (isset($_SESSION['cart'])) {
		foreach($_SESSION['cart'] as $key => $item){
			if ($item['product_id'] == $_POST['product_id']){
				$_SESSION['cart'][$key]['quantity'] += 1;
				$_SESSION['cart'][$key]['totalPricePerProduct'] += $_POST['product_price'];
				break;
			}
		}
		echo "<script>window.location='cookielisting.php'</script>";
	}
} 

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Our Cookies</title>
	<link rel="stylesheet" href="styles/CLstyles.css">
</head>

<style>
body {
    background-color: #d9b38c;
}
h1 {
	text-align: center;
	color:rgb(102, 26, 26);
	margin-bottom: 30px;
	font-size: 60px;
	font-family: cursive;
}
p{
	font-family: fantasy;
	color:rgb(102, 26, 26);
	font-size: 20px;
}
a{
	padding: 0;
}

</style>

<body>

	<?php require_once("includes/checkoutPageHeader.php");?>
	<br>
	<h1 >Our Cookie</h1>
	<p class="listparag">If you love cookies and want to try out some of the best on the market, then Cookie Monster is here for you. 
	We created this business with the idea to offer customers access to the best cookies out there. Whether you love butter cookies, cranberry cornflake cookies, 
	almond chocolate cookies and many others, you are in the right place.</p>
	<br>

    <div class="cookie-grid">
       <?php 
		$result = $database->getData();
		while($row = $result->fetch_assoc()) { ?>
			<div class="cookie-item">
				<form action="cookielisting.php" method="post">
					<img src="<?php echo htmlspecialchars($row['product_image']); ?>" alt="<?php echo htmlspecialchars($row['product_name']); ?>">
					<div class="cookie-details">
						<h2><?php echo htmlspecialchars($row['product_name']); ?></h2>
						<h3><?php echo htmlspecialchars($row['product_desc']); ?></h3>
						<h4 class="price">$<?php echo htmlspecialchars($row['product_price']); ?></h4>
						<a class="button" href="cookiedetails.php?product_id=<?php echo htmlspecialchars($row['product_id']); ?>" target="_blank">View Details</a>
						<button type="submit" class="button" name="add">Add to Cart</button>
						<input type="hidden" name="product_id" value="<?php echo htmlspecialchars($row['product_id']); ?>">
						<input type="hidden" name="product_price" value="<?php echo htmlspecialchars($row['product_price']); ?>">
					</div>
				</form>
			</div>
		<?php } ?>

    </div>
	
			<div class="cart">
			<div class="cartHeader">
				<div><span>Your Cart</span></div>
				<div><img src="icons-image/close.svg" alt="close" class="closeShopping"></div>
			</div>
			<div class="cartListBox">
				<ul class="cartList"></ul>
				<!--cart items will load here-->
				<?php
					$total = 0;
					if (isset($_SESSION['cart'])) {
					
						$result = $database->getData();
						while($row = mysqli_fetch_assoc($result)) {
							foreach ($_SESSION['cart'] as $item) {
								if ($row['product_id'] == $item['product_id']) {
								cartElement($row['product_image'], $row['product_name'], $row['product_price'], $row['product_desc'], $row['product_id'], $item['quantity'], number_format($item['totalPricePerProduct'], 2));
								$total += $row['product_price'] * $item['quantity'];
								}
							}
						}
						// Format the total to two decimal places
						$total = number_format($total, 2);
					}
				?>
			</div>
			
			<div class="cartOperations">
				<div class="showTotalPrice">
					<span class="totalPriceHeader">Total Price: </span>
					<span class="total">$<?php echo number_format($total, 2); ?></span>	
				</div>	
				<a href="shopping-cart-page.php">
					<button class="viewCart">View Cart</button>
				</a>
				<a href="form.php" target="_blank">
					<button class="checkout">Checkout</button>
				</a>
			</div>
		</div>
		<br>
		<br>

	
	<script src="app.js"></script>
</body>
<?php include ('./includes/footer.php')?>
</html>
