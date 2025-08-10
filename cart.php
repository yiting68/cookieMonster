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
			// echo "<script>alert('Product is already added in the cart')</script>";
			echo "<script>window.location='index.php'</script>";
		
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
		echo "<script>window.location='index.php'</script>";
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

/*
// Remove the product if remove button is selected
if (isset($_POST['remove'])) {
	
	//if ($_GET['action'] == 'remove') {
		foreach ($_SESSION['cart'] as $key=>$value) {
			if ($value['product_id'] == $_GET['product_id']) {
				unset($_SESSION['cart'][$key]);
				echo "<script>alert('Product has been removed')</script>";
			}
		}
	// }
}
*/

// Remove the product if remove button is selected
if (isset($_POST['remove'])) {
    // Check if 'action' and 'product_id' are set in the query string
    if (isset($_GET['action']) && $_GET['action'] == 'remove' && isset($_GET['product_id'])) {
        $product_id = $_GET['product_id'];
        
        // Ensure 'product_id' is sanitized to prevent security issues
        $product_id = htmlspecialchars($product_id);
        
        // Remove the product from the cart
        foreach ($_SESSION['cart'] as $key => $value) {
            if ($value['product_id'] == $product_id) {
                unset($_SESSION['cart'][$key]);
                echo "<script>alert('Product has been removed')</script>";
                break; // Stop the loop once the product is removed
            }
        }
    } else {
        // Handle cases where 'action' or 'product_id' are missing or incorrect
        echo "<script>alert('Invalid action or product ID')</script>";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
	<title>Cookie Monster</title>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width-device-width, initial-scale=1.0">
	<link rel="stylesheet" href="style.css">
	
</head>
<body>

	<?php require_once("includes/header.php");?>
	<div class="container">
		
		<div class="menu">
		<!--menu items will load here-->
		<?php
			
			$products = $database->getData();
			while($product=mysqli_fetch_assoc($products)){
				component($product['product_image'], $product['product_name'], $product['product_price'], $product['product_desc'], $product['product_id']);
			}
		?>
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
					} else {
						echo "<span class='cartListEmptyMessage'>Your cart is empty. </span>";
					}
				?>
			</div>
			
			<div class="cartOperations">
				<div class="showTotalPrice">
					<span class="totalPriceHeader">Total Price: </span>
					<span>RM</span>
					<span class="total"><?php echo number_format($total, 2); ?></span>	
				</div>	
				<a href="shopping-cart-page.php" target="_blank">
					<button class="viewCart">View Cart</button>
				</a>
				<a href="form.php" target="_blank">
					<button class="checkout">Checkout</button>
				</a>
			</div>
		</div>
	</div>
	
	<script src="app.js"></script>
	<?php include ('./includes/footer.php')?>
</body>

</html>