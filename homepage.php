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

// Get the total number of images
$sql = "SELECT COUNT(*) as total FROM discoverycookies";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
$total_images = $row['total'];

// Get the current image index from the query parameter or default to 0
$current_index = isset($_GET['index']) ? (int)$_GET['index'] : 0;

// Fetch the image path for the current index
$sql = "SELECT image_path FROM discoverycookies LIMIT 1 OFFSET $current_index";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
$image_path = $row['image_path'];


// Calculate previous and next indices
$prev_index = $current_index - 1;
$next_index = $current_index + 1;

// Adjust indices to wrap around
if ($prev_index < 0) {
    $prev_index = $total_images - 1;
}
if ($next_index >= $total_images) {
    $next_index = 0;
}
$conn->close();

?>

<!DOCTYPE html>
<html lang="en">
  <head>
     <meta charset="UTF-8" />
    <meta http-equiv = "X-UA-Compatible" content= "IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href='https://fonts.googleapis.com/css?family=Cherry Bomb One' rel='stylesheet'>
    <link rel="stylesheet" type="text/css" href="//fonts.googleapis.com/css?family=Lobster" />
    <link href='https://fonts.googleapis.com/css?family=Chilanka' rel='stylesheet'>
    <link rel="stylesheet" href="styles\style2.css">
    <title>Cookie Monster Bakery Web</title>
  </head>
<body>
  <?php include("./includes/header.php")?>
    
  <section id="cookie-discover-section">
    <div class="hero-container">
        <img src="images/<?php echo basename($image_path); ?>" alt="Cookie Image">

        <div class="hero-content">
            <h3>Premium Quality Cookies</h3>
            <p>Indulge in the finest butter cookies, crafted with love since 2017.</p>
        </div>

        <a href="?index=<?php echo $prev_index; ?>" class="previous round">&#8249;</a>
        <a href="?index=<?php echo $next_index; ?>" class="next round">&#8250;</a>
    </div>
</section>

<section class="second-Sec" id="Second-sec-id">
        <div class="row">         
            <h2> Welcome to Cookie Monster </h2>
            <p1>Discover irresistible cookies baked with love. From classic favorites to gourmet delights, satisfy your sweet tooth with Cookie Monster's finest treats.</p1><br>

        </div>
        <div class="row-images">
            <div class="column">
              <img src="images\butter.png" alt="butter.png" style="width:100%">
              <h4>Finest Ingredients </h4>
              <p> No Pork, No Lark, Non-Alcoholic. We use premium ingredients to ensure delightful taste and texture. </p>
              
            </div>

            <div class="column">
              <img src="images\package.png" alt="package.png" style="width:100%">
              <h4>Well-Packaged </h4>
              <p>Your items are carefully packaged to preserve freshness and quality.</p>
            </div>

            <div class="column">
              <img src="images\delivery.png" alt="delivery.png" style="width:100%">
              <h4>Fast Delivery </h4>
              <p> Enjoy quick and reliable delivery straight to your door. </p>
            </div>
        </div>
  </section>

  <?php include("./bestSeller.php")?>

  <section  class = "about-us-section" >
  <h3> About Us </h3>
  <p> Welcome to CookieMonster ! We believe that cookies should bring joy to every moment! Our bakery crafts delicious, 
    handcrafted cookies using only the finest ingredients. Our bakery crafts delicious, handcrafted cookies using only 
    the finest ingredients. From classic chocolate chip to exciting new flavors, we make sure each bite is a delightful treat. </p>
    <a class="read-more-button" href="aboutus.php">Read More</a>
<br><br>
  </section>

  <?php include("./includes/footer.php")?>
  <script src = "homeScript.js"></script>
<script src='https://kit.fontawesome.com/a076d05399.js' crossorigin='anonymous'></script>

</body>

</html>
