<?php

function cartElement($product_image, $product_name, $product_price, $product_desc, $product_id, $quantity, $totalPricePerProduct){
	$element = "
		<a href=\"cookiedetails.php?product_id=$product_id\" style=\"text-decoration: none;\">
		<li>
		
			<form id=\"cartForm_$product_id\" method=\"post\" class=\"cartListItems\" onsubmit=\"return handleCartAction(event, '$product_id');\">
				
				<div class=\"cartListItemBox\">
				
					<div>
						<img src=\"$product_image\" alt=\"$product_name\"/>
					</div>
					<div class=\"cartListItemDetails\">
						<div class=\"cartListItemName\">$product_name</div>
						<div class=\"cartListItemDesc\">$product_desc</div>
						<div class=\"cartListItemPricePerQty\">$$product_price</div>
						
						<div class=\"changeQtyOperations\">
							<div class=\"quantityBox\">
								<button type=\"submit\" class=\"quantity-btn\" name=\"minusQuantity\">-</button>
								<input type=\"hidden\" name=\"product_id\" value=\"" . htmlspecialchars($product_id) . "\">
								<input type=\"hidden\" name=\"product_price\" value=\"" . htmlspecialchars($product_price) . "\">
								<span>$quantity</span>
								<button type=\"submit\" class=\"quantity-btn\" name=\"addQuantity\">+</button>
								<input type=\"hidden\" name=\"product_id\" value=\"" . htmlspecialchars($product_id) . "\">
								<input type=\"hidden\" name=\"product_price\" value=\"" . htmlspecialchars($product_price) . "\">
							</div>
						</div>
						
					</div>
					<div>$$totalPricePerProduct</div>
				
				</div>
			</form>
		
		</li>
			</a>";


echo $element;
}

function cartPageElement($product_image, $product_name, $product_price, $product_desc, $product_id, $quantity, $totalPricePerProduct){
	$element = "<tr>
					<form action=\"shopping-cart-page.php?action=remove&product_id=$product_id\" method=\"post\" class=\"cartListItems\">
						<td>
							<a href=\"cookiedetails.php?product_id=$product_id\" target=\"_blank\">
								<div class=\"cartPageProduct\">
									<img src=\"$product_image\" alt=\"$product_name\" class=\"product-image\"/>
									
									<div class=\"productName\">$product_name</div>
								</div>
							</a>
						</td>
						<td>RM$product_price</td>
						<td>
							<div class=\"quantityBox\">
								<button type=\"submit\" class=\"quantity-btn\" name=\"minusQuantity\">-</button>
								<input type=\"hidden\" name=\"product_id\" value=\"" . htmlspecialchars($product_id) . "\">
								<input type=\"hidden\" name=\"product_price\" value=\"" . htmlspecialchars($product_price) . "\">
								
								<span>$quantity</span>
								
								<button type=\"submit\" class=\"quantity-btn\" name=\"addQuantity\">+</button>
								<input type=\"hidden\" name=\"product_id\" value=\"" . htmlspecialchars($product_id) . "\">
								<input type=\"hidden\" name=\"product_price\" value=\"" . htmlspecialchars($product_price) . "\">
							</div>
						</td>

						<td>$$totalPricePerProduct</td>
						<td class=\"delete\">
							
							<button type=\"submit\" name=\"remove\">
								<img src=\"icons-image/trash-delete\"/>
							</button>
						</td>
					</form>
				</tr>";
	
	echo $element;	
}

function paymentPageElement($product_image, $product_name, $product_price, $product_desc, $product_id, $quantity, $totalPricePerProduct){

	$element = 
		"<li>
			<div class=\"cartListItemBox\">
				<div class=\"cartListItemBoxLeft\">
					<div>
						<img src=\"" . htmlspecialchars($product_image) . "\" alt=\"$product_name\"/>
						
					</div>
					<div class=\"cartListItemDetails\">
						<div class=\"cartListItemName\">" . htmlspecialchars($product_name) . "</div>
						<div class=\"cartListItemDesc\">" . htmlspecialchars($product_desc) . "</div>
						<div class=\"cartListItemPricePerQty\">$" . htmlspecialchars($product_price) . "</div>
					</div>
				</div>
				
				<div class=\"cartListItemBoxRight\">
					<span>" . htmlspecialchars($quantity) . "</span>
					<div>$" . htmlspecialchars($totalPricePerProduct) . "</div>
				</div>
			</div>
		</li>";

	echo $element;
}
?>