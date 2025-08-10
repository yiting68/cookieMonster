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
      background: url('./images/bbgColor.png') no-repeat center center;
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
  max-width: 800px; /* Reduced max-width to make the container smaller */
  width: 100%;
  height: 400px;
  overflow: hidden;
  border-radius: 0;
  flex-wrap: wrap;
  padding: 20px; /* Added padding to give some space inside the container */
  margin: 20px auto; /* Center the container with margin on top and bottom */
}


.image-container {
      flex: 1 1 40%;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }

.image-container img {
      max-width: 100%;
      height: 320px;
    }

.login-container {
      flex: 1 1 60%;
      padding: 20px;
      display: flex;
      flex-direction: column;
      justify-content: center;

      
    }

.header-container {
  display: flex;
  align-items: center;
  margin-bottom: 20px;    
}

.logo-image {
      width: 50px;
      height: auto;
      margin-right: 20px;
      margin-left: 15px;
    }

.login-container h1 {
      font-size: 2rem;
      color: #333;
      margin: 0;
      margin-left: 140px;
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
      height: 50px;
      font-size: 1rem;
      color: #333;
      padding: 10px;
      background: transparent;
      border: 1px solid rgba(0, 0, 0, 0.2);
      outline: none;
      border-radius: 0;
    }

    .input-group input:focus ~ label,
    .input-group input:valid ~ label {
      top: -10px;
      font-size: 0.875rem;
      background-color: transparent;
      padding: 0 5px;
    }

    .submit-btn {
  display: inline-block;
  padding: 15px 25px;
  font-size: 20px;
  cursor: pointer;
  text-align: center;
  text-decoration: none;
  outline: none;
  color: #fff;
  background-color: #FFA500; /* Warm Orange */
  border: none;
  border-radius: 15px;
  box-shadow: 0 9px #CC7A00; 
  margin-left: 140px;
}

.submit-btn:hover {
  background-color: #FF8C00; 
}

.submit-btn:active {
  background-color: #FF8C00; 
  box-shadow: 0 5px #B36700;
  transform: translateY(4px);
}

 
.sign-up {
  margin-top: 20px; /* Add margin to position below the button */
  font-size: 0.875rem;
  color: #666;
  margin-left:100px;
}

.sign-up a {
      color: #4a4a4a;
      text-decoration: none;
      font-weight: bold;
}

.sign-up a:hover {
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

      .login-container {
        width: 100%;
        padding: 10px;
      }

      .submit-btn {
        width: 100%;
      }
    }
  </style>
</head>
<body>
  <div class="main-container">
    <div class="image-container">
      <img src="./images/Box.png" alt="Signup Image"> 
    </div> 
    <div class="login-container">
      <div class="header-container">
        <h1>Login</h1>
        <img src="./images/logo.png" alt="Logo" class="logo-image">
      </div>
      <form method="post" action="login_process.php">
        <div class="input-group">
          <input type="text" name="username" required>
          <label for="username">Username</label>
        </div>
        <div class="input-group">
          <input type="password" name="password" required>
          <label for="password">Password</label>
        </div>
        <button type="submit" class="submit-btn">Login</button>
        <div class="sign-up">
          <p>Don't have an account? <a href="./signup/signup.php">Sign Up</a></p>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
