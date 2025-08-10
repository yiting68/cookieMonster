<?php

// start session
session_start();

// Database configuration
$servername = "localhost";  
$username = "root";         
$password = "";             
$dbname = "cookiemonster";  

// Create a connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Define variables and set them to empty values
$nameErr = $emailErr = $messageErr = $formMessage = "";
$name = $email = $message = "";


function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Validate name
    if (empty($_POST["name"])) {
        $nameErr = "Name is required";
    } else {
        $name = test_input($_POST["name"]);
        // Check if name contains only letters and whitespace
        if (!preg_match("/^[a-zA-Z ]*$/", $name)) {
            $nameErr = "Only letters and white space allowed";
        }
    }

    // Validate email
    if (empty($_POST["email"])) {
        $emailErr = "Email is required";
    } else {
        $email = test_input($_POST["email"]);
        // Check if email is well-formed
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email format";
        }
    }

    // Validate message
    if (empty($_POST["message"])) {
        $messageErr = "Message is required";
    } else {
        $message = test_input($_POST["message"]);
    }

    // If no errors, insert the data into the database
    if (empty($nameErr) && empty($emailErr) && empty($messageErr)) {
        $sql = "INSERT INTO contact_form (name, email, message) VALUES ('$name', '$email', '$message')";
        
        if ($conn->query($sql) === TRUE) {
            $formMessage = "Your message has been sent successfully!";
            // Clear the form inputs after successful submission
            $name = $email = $message = "";
        } else {
            $formMessage = "Error: " . $sql . "<br>" . $conn->error;
        }
    } else {
        $formMessage = "Please correct the errors in the form!";
    }
}

// Close the database connection
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles\style2.css">
    <link rel="stylesheet" href="styles\contactus_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="//fonts.googleapis.com/css?family=Lobster" >
    <style>
    
    
    </style> 
</head>
<body>
<?php include("./includes/checkoutPageHeader.php")?>
<section class="contact-us">
    <div class="contactus-box">
        <h2>Contact Us</h2>
        <p>We’d Love to Hear From You!</p><br>
        <p>In Cookie Monster, every batch of cookies is mixed with love and baked with care by our family. Got a question, a special request, or just want to share how much you loved your cookies? We’re here for it all.
            Fill out the form below like you’re chatting with an old friend.
            We respond to every message within 1-3 business days, during our operating hours.</p><br>
        <p>Operating hours:</p>
        <p>Mon-Fri: 9:00AM-5:00PM </p>    
        <div class="contact-wrapper">
            <div class="contact-form">
                <h3>Send us a message</h3>
                <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">

                    <div class="form-group">
                        <label for="name">Your Name</label>
                        <input type="text" name="name" id="name" value="<?php echo $name; ?>">
                        <span style="color:red;"><?php echo $nameErr; ?></span>
                    </div>

                    <div class="form-group">
                        <label for="email">Your Email</label>
                        <input type="email" name="email" id="email" value="<?php echo $email; ?>">
                        <span style="color:red;"><?php echo $emailErr; ?></span>
                    </div>

                    <div class="form-group">
                        <label for="message">Your Message</label>
                        <textarea name="message" id="message"><?php echo $message; ?></textarea>
                        <span style="color:red;"><?php echo $messageErr; ?></span>
                    </div>

                    <button type="submit">Send Message</button>
                </form>
                <p><?php echo $formMessage; ?></p>
            </div>
            <div class="contact-info">
                <h3>Contact Information</h3>
                <p><i class="fas fa-phone"></i>+60105267686</p>
                <p><i class="fas fa-envelope"></i>cookiemonster@gmail.com</p>
                <p><i class="fas fa-map-marker-alt"></i> 123, UTAR City, Jalan SL, 42000 Selangor </p>
            </div>
        </div>
    </div>
</section>

<?php include("./includes/footer.php"); ?>
</body>
<script src="homeScript.js"></script>
</html>