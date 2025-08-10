<?php
	require_once("php/CreateDb.php");
	// require_once("./php/component.php");

	// create instance of CreateDb class
	$database = new CreateDb(dbname:"cookiemonster", tablename:"product");

?>

<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" href="styles/style.css">
	<link rel="stylesheet" href="styles/style2.css">
</head>
<body>
 <div class ="alert">
    <div class="container">
      <p class = "alert-text"> Enjoy Free Shipping for all orders over RM60 (Malaysia only) </p>
    </div>

<header>
	<div class = "logo-container">
      <img src="images\logo2.png" alt="CookieMonsterLogo.jpg" class = "logo">
    </div>
	
	<div class = "hamburger">
      <div class = "line"></div>
      <div class = "line"></div>
      <div class = "line"></div>
    </div>
    <nav class = "nav-bar">
      
      <ul>
        <li><a href="homepage.php" class ="active">Home</a></li>
        <li><a href="cookielisting.php"> Menu </a></li>
        <li><a href="aboutus.php"> About Us</a></li>
        <li><a href="contactus.php"> Contact Us </a></li>
		<li><a href="shopping-cart-page.php"> View Cart </a></li>
		<li><a href="form.php"> Checkout </a></li>
      </ul>
      
    </nav>

   
	<div> <!--navigation links-->
		<ul class="nav_links">
			<li>
				<div class="shoppingIcon"> <!--shoppingCart icon-->
					<a href="shopping-cart-page.php"><img src="icons-image/shoppingCart.svg" alt="shoppingCart"></a>

					<?php
					
					$totalQuantity = 0;
					if (isset($_SESSION['cart'])) {
						
						$result = $database->getData();
						while($row = mysqli_fetch_assoc($result)) {
							foreach ($_SESSION['cart'] as $item) {
								if ($row['product_id'] == $item['product_id']) {
									$totalQuantity += $item['quantity'];
								}
							}
						}
						echo "<span class='quantity'>" . $totalQuantity . "</span>";
					} else {
						echo "<span class='quantity'>0</span>";
					}
					
					?>
				</div>
			</li>
		</ul>
	</div>
</header>
<script src = "homeScript.js"></script>
</body>
</html>