<?php

session_start();
require_once("php/CreateDb.php");
require_once("./php/component.php");

// create instance of CreateDb class
$db = new CreateDb(dbname: "cookiemonster", tablename: "product");

include("includes/checkoutPageHeader.php");

// Define variables and set to empty values
$fullNameErr = $phoneNumberErr = $stateAreaErr =  $postalCodeErr = $addressDetailsErr = $paymentMessage = "";
$fullName = $phoneNumber = $stateArea = $postalCode = $addressDetails = "";

// Function to sanitize input data
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Validate name
    if (empty($_POST["fullName"])) {
        $fullNameErr = "Name is required";
    } else {
        $fullName = test_input($_POST["fullName"]);
        if (!preg_match("/^[a-zA-Z ]*$/", $fullName)) {
            $fullNameErr = "Only letters and white space allowed";
        }
    }

    // Validate phone number
    if (empty($_POST["phoneNumber"])) {
        $phoneNumberErr = "Phone number is required";
    } else {
        $phoneNumber = test_input($_POST["phoneNumber"]);
        if (!preg_match("/^[0-9]{10}$/", $phoneNumber)) {
            $phoneNumberErr = "Invalid phone number";
        }
    }

    // Validate state and area
    if (empty($_POST["stateArea"])) {
        $stateAreaErr = "State and area are required";
    } else {
        $stateArea = test_input($_POST["stateArea"]);
    }

    // Validate postal code
    if (empty($_POST["postalCode"])) {
        $postalCodeErr = "Postal code is required";
    } else {
        $postalCode = test_input($_POST["postalCode"]);
        if (!preg_match("/^[0-9]{5}$/", $postalCode)) {
            $postalCodeErr = "Invalid postal code";
        }
    }

    // Validate address details
    if (empty($_POST["addressDetails"])) {
        $addressDetailsErr = "Address details are required";
    } else {
        $addressDetails = test_input($_POST["addressDetails"]);
    }

    // If no errors, redirect to the checkout complete page
    if (empty($fullNameErr) && empty($phoneNumberErr) && empty($stateAreaErr) && empty($postalCodeErr) && empty($addressDetailsErr)) {
        header("Location: checkout_complete.php");
        exit;
    } else {
        $paymentMessage = "Payment Unsuccessful!";
    }
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Checkout - Cookie Monster</title>
    <link rel="stylesheet" href="styles/checkoutForm.css">
</head>

<body>
    <div class="container">
        <div class="paymentContainer">
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" id="deliveryAddressForm">
                <div class="contactFormArea">
                    <h2>Contact</h2>

                    <div id="fullNameInput">
                        <label for="fullName">Full Name</label>
                        <input type="text" name="fullName" id="fullName" value="<?php echo htmlspecialchars($fullName); ?>">
                        <div class="error"><?php echo $fullNameErr; ?></div>
                    </div>

                    <div id="phoneNumberInput">
                        <label for="phoneNumber">Phone Number</label>
                        <input type="tel" name="phoneNumber" id="phoneNumber" value="<?php echo htmlspecialchars($phoneNumber); ?>">
                        <div class="error"><?php echo $phoneNumberErr; ?></div>
                    </div>
                </div>

                <div class="deliveryAddressFormArea">
                    <h2>Billing Address</h2>

                    <div id="stateAreaInput">
                        <label for="stateArea">State, Area</label>
                        <input type="text" name="stateArea" id="stateArea" value="<?php echo htmlspecialchars($stateArea); ?>">
                        <div class="error"><?php echo $stateAreaErr; ?></div>
                    </div>

                    <div id="postalCodeInput">
                        <label for="postalCode">Postal Code</label>
                        <input type="text" name="postalCode" id="postalCode" value="<?php echo htmlspecialchars($postalCode); ?>">
                        <div class="error"><?php echo $postalCodeErr; ?></div>
                    </div>

                    <div id="unitNoInput">
                        <label for="unitNo">Unit No (Optional)</label>
                        <input type="text" name="unitNo" id="unitNo">
                        <div class="error"></div>
                    </div>

                    <div id="addressDetailsInput">
                        <label for="addressDetails">House Number, Building, Street Name</label>
                        <input type="text" name="addressDetails" id="addressDetails" value="<?php echo htmlspecialchars($addressDetails); ?>">
                        <div class="error"><?php echo $addressDetailsErr; ?></div>
                    </div>

                    <input type="submit" value="Pay Now">
                    <div class="paymentMessage"><?php echo $paymentMessage; ?></div>
					
                </div>

            </form>
        </div>

        <div class="productContainer">
            <h2>Product Summary</h2>

            <ul class="paymentProductList">
                <?php 
                $total = 0;
                $quantity = 0;
                if (isset($_SESSION['cart'])) {
                    $result = $db->getData();
                    while ($row = mysqli_fetch_assoc($result)) {
                        foreach ($_SESSION['cart'] as $item) {
                            if ($row['product_id'] == $item['product_id']) {
                                paymentPageElement($row['product_image'], $row['product_name'], $row['product_price'], $row['product_desc'], $row['product_id'], $item['quantity'], number_format($item['totalPricePerProduct'], 2));
                                $total += $row['product_price'] * $item['quantity'];
                                $quantity += $item['quantity'];
                            }
                        }
                    }
                }
                ?>
            </ul>

            <div class="paymentTotal">
                <h3>Total (<?php echo ($quantity); ?> items): </h3>
                <h3>$<?php echo htmlspecialchars(number_format($total, 2)); ?></h3>
            </div>

        </div>
    </div>

    <script src="form_action.js"></script>
</body>

</html>
