<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cookies_Monster</title>
  <style>

  * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

  body {
      background: url('../images/bbgColor.png') no-repeat center center;
      background-size: cover;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      padding: 20px;
    }

  .main-container {
      display: flex;
      background: white;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
      max-width: 800px;
      width: 100%;
      height: 440px;
      overflow: hidden;
      border-radius: 0;
      flex-wrap: wrap;
      padding: 20px;
      margin: 20px auto;
    }

    .image-container {
      flex: 1 1 40%;
      display: flex;
      padding: 20px;
    }

    .image-container img {
      max-width: 100%;
      height: 350px;
    }

    .signup-container {
      flex: 1 1 60%;
      padding: 20px;
      display: flex;
      flex-direction: column;
      justify-content: center;    
    }

    .header-container {
      display: flex;
      align-items: center;
      margin-bottom: 10px;    
    }

    .logo-image {
      width: 50px;
      height: auto;
     
    }

    .signup-container h1 {
      font-size: 2rem;
      color: #333;
      margin: 0 auto; /* Centered horizontally */
    }

    .input-group {
      margin: 15px 0;
      text-align: left;
      position: relative;
      margin-bottom: 25px;
    }

    .input-group label {
      position: absolute;
      top: 50%;
      left: 10px;
      transform: translateY(-50%);
      font-size: 1rem;
      color: #666;
      pointer-events: none;
      transition: 0.5s;
    }

    .input-group input {
      width: 100%;
      height: 40px;
      font-size: 1rem;
      color: #333;
      padding: 10px;
      background: transparent;
      border: 1px solid rgba(0, 0, 0, 0.2);
      outline: none;
      border-radius: 0;
    }

    .input-group input:focus ~ label,
    .input-group input:not(:placeholder-shown) ~ label {
      top: -10px;
      font-size: 0.875rem;
      background-color: transparent;
      padding: 0 5px;
    }

    .register-btn {
      display: inline-block;
      padding: 15px 25px;
      font-size: 20px;
      cursor: pointer;
      text-align: center;
      text-decoration: none;
      outline: none;
      color: #fff;
      background-color: #FFA500;
      border: none;
      border-radius: 15px;
      box-shadow: 0 9px #CC7A00;
      margin: 0 auto; /* Centered horizontally */
      display: block; /* Ensures block-level to center */
    }

    .register-btn:hover {
      background-color: #FF8C00;
    }

    .register-btn:active {
      background-color: #FF8C00;
      box-shadow: 0 5px #B36700;
      transform: translateY(4px);
    }

  .login-link {
  margin-top: 20px;
  font-size: 0.875rem;
  color: #666;
  text-align: center; /* Center horizontally */
}

  .login-link a {
      color: #4a4a4a;
      text-decoration: none;
      font-weight: bold;
    }

  .login-link a:hover {
      text-decoration: underline;
    }

  @media (max-width: 768px) {
      .main-container {
        flex-direction: column;
        align-items: center;
      }

  .image-container {
        width: 100%;
        padding: 10px;
      }

  .signup-container {
        width: 100%;
        padding: 10px;
      }

  .register-btn {
        width: 100%;
      }
    }

  .error-message {
      color: red;
      font-size: 0.875rem;
      margin: 10px 0;
    }
  </style>
</head>
<body>
<div class="main-container">
    <div class="image-container">
      <img src="../images/Register.png" alt="Signup Image"> 
    </div> 
    <div class="signup-container">
      <div class="header-container">
        <h1>Sign Up</h1>
        <img src="../images/logo.png" alt="Logo" class="logo-image">
      </div>
      <?php
        session_start(); // Start the session
        if (isset($_SESSION['error'])) {
            echo '<div class="error-message">' . htmlspecialchars($_SESSION['error']) . '</div>';
            unset($_SESSION['error']); // Clear the error message after displaying
        }
      ?>
      <form method="post" action="signup_process.php">
        <div class="input-group">
          <input type="text" name="username" required placeholder=" " value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
          <label for="username">Username</label>
        </div>
        <div class="input-group">
          <input type="email" name="email" required placeholder=" " value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
          <label for="email">Email</label>
        </div>
        <div class="input-group">
          <input type="password" name="password" required placeholder=" ">
          <label for="password">Password</label>
        </div>
        <button type="submit" class="register-btn">Register</button>
        <div class="login-link">
          Already have an account? <a href="../index.php">Log in</a>
        </div>
      </form>
    </div>
  </div>
  <script src="validation.js"></script>
</body>
</html>