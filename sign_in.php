<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once 'config/class.user.php';

$auth_user = new USER();

if ($_SERVER['REQUEST_METHOD'] === 'POST') 
{
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $result = $auth_user->login($username, $password);

    if ($result === true) {
        echo "success";
    } elseif ($result === "inactive") {
        echo "Account is not verified. Please check your email.";
    } elseif ($result === "wrong_password") {
        echo "Incorrect password.";
    } elseif ($result === "not_found") {
        echo "User not found.";
    } elseif ($result === "error") {
        echo "An error occurred. Please try again later.";
    } else {
        echo "Unknown error.";
    }
    exit; // important to stop further output
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Login</title>
  <!-- Include jQuery only once -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
  <style>
    /* Your CSS styles (unchanged) */
    body {
      margin: 20px;
      padding: 0;
      font-family: 'Poppins', sans-serif;
      background: url('uploads/bg.jpg') no-repeat center center/cover;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .login-container {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 4px 30px rgba(0,0,0,0.1);
      width: 500px;
      text-align: center;
      color: black;
    }
    .login-container input, button {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: none;
      border-radius: 25px;
      outline: none;
      background-color: rgba(255,255,255,0.2);
      color: black;
    }
    .login-container button {
      background: peachpuff;
      font-weight: bold;
      cursor: pointer;
    }
    .login-container input::placeholder {
      color: black;
    }
    .options, .social {
      display: flex;
      justify-content: space-between;
      font-size: 0.9rem;
      margin-top: 10px;
    }
    .social a {
      width: 48%;
      background: white;
      color: #000;
      padding: 10px 0;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 500;
    }
    .login-container a {
      text-decoration: none;
      color: black;
      transition: color 0.3s ease;
    }
    .login-container a:hover {
      color: black;
      background-color: #a2d9ce;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <h3 class="text-center mb-4">Sign In Here!</h3>
    
    <!-- Login Form -->
    <form id="loginForm">
      <input type="text" id="username" name="username" placeholder="Username or Email" required />
      <input type="password" id="password" name="password" placeholder="Password" required />
      <button type="submit">Submit</button>
      <div class="options">
        <label><input type="checkbox" checked> Remember Me</label>
        <a href="#">Forgot Password</a>
      </div>
      <p>— Or Sign In With —</p>
      <div class="social">
        <a href="https://www.facebook.com/"><i class="fa-brands fa-facebook"></i> Facebook</a>
        <a href="https://twitter.com/i/flow/signup"><i class="fa-brands fa-twitter"></i> Twitter</a>
      </div>
      <div style="margin-top: 20px;">
        <p>Don't have an account? <a href="sign_up.php">Create New Account</a></p>
        <p><a href="index.php">← Back to Home</a></p>
      </div>
    </form>

    <!-- Response Message -->
    <p id="response" style="margin-top: 15px; color: yellow;"></p>
  </div>

  <script>
    $(document).ready(function(){
      $('#loginForm').submit(function(e){
        e.preventDefault();
        $("#response").html("Loading...");
        $.ajax({
          url: "sign_in.php",
          method: "POST",
          data: $("#loginForm").serialize(),
          success: function(response){
            console.log("Success response: ", response);
            if(response.trim() === "success"){
              window.location.href = "index.php";
            } else {
              $("#response").html("<span style='color:red'>" + response + "</span>");
            }
          },
          error: function(xhr, status, error){
            console.log("AJAX Error:", xhr.responseText);
            $("#response").html("<span style='color:yellow'>AJAX Error: " + error + "</span>");
          }
        });
      });
    });
  </script>
</body>
</html>
