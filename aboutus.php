<?php

// start session
session_start();

?>

<!DOCTYPE html> 
<html> 
<head> 
	<title>  
		Cookie Monster Bakery Web
	</title> 
	<link href='https://fonts.googleapis.com/css?family=Cherry Bomb One' rel='stylesheet'>
	<link rel="stylesheet" type="text/css" href="//fonts.googleapis.com/css?family=Lobster" />
	<link rel= "stylesheet" href = "styles\style2.css">
	<link rel= "stylesheet" href = "styles\aboutus-style.css">
</head> 

<body> 
<?php include("./includes/checkoutPageHeader.php")?>
<div class ="wrap">
	<div class ="image-section">
		<image src = "images\logo.jpg" alt="Cookie Monster Logo" >
	</div>
	<div class = "aboutus-content">
	<h1>About Us</h1> 
	<h2>Our Bakery</h2>
	<p>
		 Welcome to COOKIE MONSTER, where every cookie is a moment of joy! 
		 Established in 2020, our journey began with a simple yet powerful mission: to bring the most delightful cookies to your table, one batch at a time. 
		 Based in the vibrant city of Kuala Lumpur, our bakery combines traditional recipes with innovative flavors to create cookies that are not only delicious but also memorable. 
		 Each cookie is crafted with love and care, using the finest ingredients to ensure that every bite is a taste of perfection.
		 At COOKIE MONSTER, we believe that cookies are more than just a treat—they’re a way to connect, celebrate, and savor life’s little pleasures. Whether you’re enjoying a quiet moment 
		 alone or sharing with friends and family, our cookies are designed to make every occasion a little sweeter. 
 	</p> 
	</div>
</div>	
<br><br>
<?php include ('./includes/footer.php')?>
</body>
<script src = "homeScript.js"></script>
</html>
