<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cookiemonster";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch products from the database
$sql = "SELECT product_name, product_desc, product_price, product_image FROM product WHERE product_name IN ('Signature Mix Butter Cookies', 'Cranberry Cheese Butter Cookies', 'Handcrafted Butter Cookies Gift Box')";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Best Seller Cookies</title>
    <style>

    .best-seller h3 {
        font-size: 35px;
        color: rgb(144, 27, 27);
        margin-bottom: 10px;
        text-align : left;
        margin-left :2%;
        font-weight: bold;
        font-family: 'Cherry Bomb One';
    }

    .best-seller p {
        font-size: 25px;
        color: black;
        text-align : left;
        margin-left : 2%;
        margin-bottom :10px;
        font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
    }

    .products {
        display: flex;
        justify-content: space-around;
        gap: 20px;
        margin-bottom: 40px;
    }

    .product {
        background-color: #fff;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 20px;
        text-align: center;
        width: 30%;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .product img {
        max-width: 100%;
        height: auto;
        border-radius: 4px;
        margin-bottom: 20px;
    }

    .product h4 {
        text-align: left;
        font-size: 1.5em;
        margin-bottom: 10px;
    }

    .product p {
        font-size: 20px;
    }

    .product button {
        background-color: #fff;
        border: 1px solid #7e503f;
        color: #7e503f;
        padding: 10px 20px;
        border-radius: 20px;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    .product button:hover {
        background-color: rgb(199, 159, 159);
        color: #fff;
    }

    .view-all {
        background-color:  rgb(102, 26, 26);
        color: #fff;
        border: none;
        padding: 15px 30px;
        border-radius: 20px;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    .view-all:hover {
        background-color:  rgb(199, 159, 159);
    }
    </style>
</head>
<body>
    <section class="best-seller">
        <h3>Best seller</h3>
        <p>Our butter cookies provide a delightful, melt-in-your-mouth experience that brings satisfaction with every bite.</p>
        <div class="products">
            <?php
            if ($result->num_rows > 0) {
                
                while($row = $result->fetch_assoc()) {
                    echo '<div class="product">';
                    echo '<img src="'.$row["product_image"].'" alt="'.$row["product_name"].'">';
                    echo '<h4>'.$row["product_name"].'</h4>';
                    echo '<p>$'.$row["product_price"].'</p>';
					
                    echo '</div>';
                }
            } else {
                echo "No products found.";
            }
            $conn->close();
            ?>
        </div>
        <a class="view-all" href="cookielisting.php">View all</a>

    </section>
</body>
</html>
