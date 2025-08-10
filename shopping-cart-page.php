<?php

session_start();

require_once("php/CreateDb.php");
require_once("php/component.php");

$db = new CreateDb(dbname:"cookiemonster", tablename:"product");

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
					break;
				}
			}
		}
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
	}
} 

// Remove the product if remove button is selected
if (isset($_POST['remove'])) {
	
	if ($_GET['action'] == 'remove') {
		foreach ($_SESSION['cart'] as $key=>$value) {
			if ($value['product_id'] == $_GET['product_id']) {
				unset($_SESSION['cart'][$key]);
				echo "<script>alert('Product has been removed')</script>";
			}
		}
	}
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Shopping Cart</title>
<link rel="stylesheet" href="styles/shopping-cart-styles.css">
<style>
 
</style>

</head>
<body>

<?php include('includes/checkoutPageheader.php'); ?>

<div class="cartPageContainer">

	<table class="cartPageTable">
		<thead class="cartPageTableHeader">
			<tr>
				<th>Product</th>
				<th>Unit Price</th>
				<th>Quantity</th>
				<th>Total Price</th>
				<th>Actions</th>
			</tr>
		</thead>
		<tbody class="cartPageTableBody">
		<?php
		$total = 0;
		if (isset($_SESSION['cart'])) {
			
			$result = $db->getData();
			while($row = mysqli_fetch_assoc($result)) {
				foreach ($_SESSION['cart'] as $item) {
					if ($row['product_id'] == $item['product_id']) {
						cartPageElement($row['product_image'], $row['product_name'], $row['product_price'], $row['product_desc'], $row['product_id'], $item['quantity'], number_format($item['totalPricePerProduct'], 2));
						$total += $row['product_price'] * $item['quantity'];
					}
				}
			}
		} else {
			echo "<h5>Cart is empty. </h5>";
		}
		?>

		</tbody>
	</table>
	
	<div class="cartTotalPriceDetails">
		<a href="cookielisting.php">
			<button class="continueShoppingBtn">Continue Shopping</button>
		</a>
		
		<div class="checkoutBox">
			<div class="checkoutPriceInfo">
				<?php
				 if (isset($_SESSION['cart'])) {
					 $count = count($_SESSION['cart']);
					 echo "<span>Price($count items): </span>";
				 } else {
					 echo "<span>Price(0 items): </span>";
				 }
				?>
				<span>$<?php echo number_format($total, 2); ?></span>
			</div>
			<a href="form.php">
				<button class="checkoutBtn">Checkout</button>
			</a>
		</div>
	
	</div>
	
	<script src="app.js"></script>
</div>
<?php include ('./includes/footer.php')?>
</body>
</html>

