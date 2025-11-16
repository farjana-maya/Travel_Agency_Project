<?php
session_start();
require_once 'config/class.user.php';

$auth_user = new USER();
$register_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['signup'])) {
    $username = htmlspecialchars($_POST['user-name']);
    $f_name = htmlspecialchars($_POST['first-name']);
    $l_name = htmlspecialchars($_POST['last-name']);
    $countryCode = $_POST['country-code'];
    $phone = htmlspecialchars($_POST['phone-number']);
    $email = htmlspecialchars($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm-password'];
    $gender = $_POST['gender'];
    $contact = $countryCode . $phone;

    // Check if email already exists
    $stmt = $auth_user->runQuery("SELECT * FROM users WHERE user_email= :email_id");
    $stmt->execute([':email_id' => $email]);

    if ($stmt->rowCount() > 0) {
        $register_msg = "<div class='alert alert-danger'>This email is already registered.</div>";
    } elseif ($password !== $confirm_password) {
        $register_msg = "<div class='alert alert-danger'>Passwords do not match.</div>";
    } else {
        $result = $auth_user->register($username, $f_name, $l_name, $contact, $email, $password, $gender);
        if ($result === "Account created successfully!") {
            // Auto login after successful registration
            $login_result = $auth_user->login($email, $password);
            if ($login_result === true) {
                header("Location: index.php");
                exit;
            } else {
                $register_msg = "<div class='alert alert-success'>Registration successful! You can now <a href='sign_in.php'>sign in</a>.</div>";
            }
        } elseif ($result === "Email already exists!") {
            $register_msg = "<div class='alert alert-danger'>This email is already registered.</div>";
        } elseif ($result === "Username already exists!") {
            $register_msg = "<div class='alert alert-danger'>This username is already taken.</div>";
        } elseif ($result === "Username 'admin' is reserved!") {
            $register_msg = "<div class='alert alert-danger'>Username 'admin' is reserved and cannot be used.</div>";
        } else {
            $register_msg = "<div class='alert alert-danger'>Registration failed: " . htmlspecialchars($result) . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up - TravelGo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary-color: #055570;
      --secondary-color: #066a85;
      --accent-color: #fbbf24;
      --white: #ffffff;
      --sky-light: #87CEEB;
      --sky-medium: #5F9FD3;
      --sky-dark: #4A90B8;
      --mountain-dark: #2C5F7C;
      --mountain-medium: #4A7F9F;
      --mountain-light: #6B9FBF;
      --success-color: #10b981;
      --error-color: #ef4444;
      --shadow-soft: 0 10px 30px rgba(0, 0, 0, 0.1);
      --shadow-medium: 0 15px 35px rgba(0, 0, 0, 0.15);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(180deg, #87CEEB 0%, #5F9FD3 50%, #4A90B8 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
      position: relative;
      overflow-x: hidden;
    }

    /* Mountain Silhouettes Background */
    body::before {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      height: 300px;
      background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 300"><path d="M0,300 L0,200 L100,150 L200,180 L300,120 L400,160 L500,100 L600,140 L700,90 L800,130 L900,70 L1000,110 L1100,60 L1200,100 L1200,300 Z" fill="%232C5F7C" opacity="0.8"/><path d="M0,300 L0,220 L150,170 L250,200 L350,140 L450,180 L550,120 L650,160 L750,110 L850,150 L950,90 L1050,130 L1200,80 L1200,300 Z" fill="%234A7F9F" opacity="0.6"/><path d="M0,300 L0,240 L120,190 L220,220 L320,160 L420,200 L520,140 L620,180 L720,130 L820,170 L920,110 L1020,150 L1200,120 L1200,300 Z" fill="%236B9FBF" opacity="0.4"/></svg>') center bottom/cover no-repeat;
      z-index: 1;
      pointer-events: none;
    }

    /* Enhanced Floating Clouds Animation */
    .cloud {
      position: absolute;
      background: white;
      border-radius: 50px;
      opacity: 0.6;
      z-index: 2;
      pointer-events: none;
    }

    .cloud::before,
    .cloud::after {
      content: '';
      position: absolute;
      background: white;
      border-radius: 50px;
    }

    .cloud1 {
      width: 80px;
      height: 30px;
      top: 15%;
      left: 10%;
      animation: float1 25s ease-in-out infinite;
    }

    .cloud1::before {
      width: 50px;
      height: 50px;
      top: -25px;
      left: 10px;
    }

    .cloud1::after {
      width: 60px;
      height: 40px;
      top: -15px;
      left: 40px;
    }

    .cloud2 {
      width: 60px;
      height: 25px;
      top: 25%;
      right: 15%;
      animation: float2 30s ease-in-out infinite;
      opacity: 0.5;
    }

    .cloud2::before {
      width: 40px;
      height: 40px;
      top: -20px;
      left: 15px;
    }

    .cloud2::after {
      width: 50px;
      height: 30px;
      top: -10px;
      left: 30px;
    }

    .cloud3 {
      width: 100px;
      height: 35px;
      top: 10%;
      left: 60%;
      animation: float3 35s ease-in-out infinite;
      opacity: 0.4;
    }

    .cloud3::before {
      width: 60px;
      height: 60px;
      top: -30px;
      left: 20px;
    }

    .cloud3::after {
      width: 70px;
      height: 45px;
      top: -20px;
      left: 50px;
    }

    .cloud4 {
      width: 70px;
      height: 25px;
      top: 35%;
      left: 5%;
      animation: float4 28s ease-in-out infinite;
      opacity: 0.3;
    }

    .cloud4::before {
      width: 45px;
      height: 45px;
      top: -22px;
      left: 12px;
    }

    .cloud4::after {
      width: 55px;
      height: 35px;
      top: -12px;
      left: 35px;
    }

    .cloud5 {
      width: 90px;
      height: 32px;
      top: 20%;
      right: 5%;
      animation: float5 40s ease-in-out infinite;
      opacity: 0.45;
    }

    .cloud5::before {
      width: 55px;
      height: 55px;
      top: -28px;
      left: 18px;
    }

    .cloud5::after {
      width: 65px;
      height: 42px;
      top: -18px;
      left: 45px;
    }

    .cloud6 {
      width: 110px;
      height: 40px;
      top: 8%;
      left: 35%;
      animation: float6 32s ease-in-out infinite;
      opacity: 0.35;
    }

    .cloud6::before {
      width: 70px;
      height: 70px;
      top: -35px;
      left: 25px;
    }

    .cloud6::after {
      width: 80px;
      height: 50px;
      top: -25px;
      left: 55px;
    }

    /* Enhanced Floating Animations */
    @keyframes float1 {
      0%, 100% { 
        transform: translateX(0px) translateY(0px); 
      }
      25% { 
        transform: translateX(30px) translateY(-10px); 
      }
      50% { 
        transform: translateX(-20px) translateY(15px); 
      }
      75% { 
        transform: translateX(40px) translateY(-5px); 
      }
    }

    @keyframes float2 {
      0%, 100% { 
        transform: translateX(0px) translateY(0px) scale(1); 
      }
      33% { 
        transform: translateX(-40px) translateY(20px) scale(1.1); 
      }
      66% { 
        transform: translateX(25px) translateY(-15px) scale(0.9); 
      }
    }

    @keyframes float3 {
      0%, 100% { 
        transform: translateX(0px) translateY(0px) rotate(0deg); 
      }
      20% { 
        transform: translateX(50px) translateY(10px) rotate(1deg); 
      }
      40% { 
        transform: translateX(-30px) translateY(-20px) rotate(-1deg); 
      }
      60% { 
        transform: translateX(35px) translateY(25px) rotate(0.5deg); 
      }
      80% { 
        transform: translateX(-15px) translateY(-10px) rotate(-0.5deg); 
      }
    }

    @keyframes float4 {
      0%, 100% { 
        transform: translateX(0px) translateY(0px); 
        opacity: 0.3;
      }
      25% { 
        transform: translateX(60px) translateY(-25px); 
        opacity: 0.5;
      }
      50% { 
        transform: translateX(-25px) translateY(30px); 
        opacity: 0.2;
      }
      75% { 
        transform: translateX(45px) translateY(-15px); 
        opacity: 0.4;
      }
    }

    @keyframes float5 {
      0%, 100% { 
        transform: translateX(0px) translateY(0px) scale(1); 
      }
      16% { 
        transform: translateX(-35px) translateY(18px) scale(1.05); 
      }
      32% { 
        transform: translateX(20px) translateY(-12px) scale(0.95); 
      }
      48% { 
        transform: translateX(-50px) translateY(25px) scale(1.1); 
      }
      64% { 
        transform: translateX(40px) translateY(-20px) scale(0.9); 
      }
      80% { 
        transform: translateX(-15px) translateY(8px) scale(1.02); 
      }
    }

    @keyframes float6 {
      0%, 100% { 
        transform: translateX(0px) translateY(0px); 
        opacity: 0.35;
      }
      30% { 
        transform: translateX(-45px) translateY(22px); 
        opacity: 0.6;
      }
      60% { 
        transform: translateX(55px) translateY(-18px); 
        opacity: 0.2;
      }
    }

    /* Additional small clouds for atmosphere */
    .small-cloud {
      position: absolute;
      width: 40px;
      height: 15px;
      background: white;
      border-radius: 25px;
      opacity: 0.25;
      z-index: 2;
      pointer-events: none;
    }

    .small-cloud::before {
      content: '';
      position: absolute;
      width: 25px;
      height: 25px;
      background: white;
      border-radius: 50%;
      top: -12px;
      left: 8px;
    }

    .small-cloud::after {
      content: '';
      position: absolute;
      width: 30px;
      height: 20px;
      background: white;
      border-radius: 50%;
      top: -8px;
      left: 20px;
    }

    .small-cloud1 {
      top: 12%;
      left: 25%;
      animation: drift1 22s ease-in-out infinite;
    }

    .small-cloud2 {
      top: 30%;
      right: 30%;
      animation: drift2 26s ease-in-out infinite;
    }

    .small-cloud3 {
      top: 18%;
      left: 80%;
      animation: drift3 24s ease-in-out infinite;
    }

    @keyframes drift1 {
      0%, 100% { transform: translateX(0px) translateY(0px); }
      50% { transform: translateX(25px) translateY(-12px); }
    }

    @keyframes drift2 {
      0%, 100% { transform: translateX(0px) translateY(0px); }
      50% { transform: translateX(-30px) translateY(15px); }
    }

    @keyframes drift3 {
      0%, 100% { transform: translateX(0px) translateY(0px); }
      50% { transform: translateX(-20px) translateY(-8px); }
    }

    .signup-container {
      background: linear-gradient(135deg, rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.85));
      backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 255, 255, 0.5);
      border-radius: 25px;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15), 0 0 0 1px rgba(255, 255, 255, 0.3) inset;
      width: 100%;
      max-width: 480px;
      position: relative;
      z-index: 10;
      overflow: hidden;
    }

    .signup-header {
      background: transparent;
      color: var(--white);
      padding: 3rem 3rem 2rem;
      text-align: center;
      position: relative;
    }

    .signup-title {
      font-family: 'Inter', sans-serif;
      font-size: 3rem;
      font-weight: 800;
      margin-bottom: 1rem;
      color: #1a1a1a;
      text-shadow: none;
      letter-spacing: 0.1em;
    }

    .signup-subtitle {
      font-size: 1rem;
      opacity: 1;
      color: #333;
      font-weight: 500;
      margin-bottom: 1rem;
    }

    .signup-form {
      padding: 0 3rem 3rem;
    }

    .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1rem;
      margin-bottom: 1.5rem;
    }

    .form-group {
      margin-bottom: 1.5rem;
    }

    .form-label {
      font-weight: 600;
      color: #1a1a1a;
      margin-bottom: 0.5rem;
      display: block;
      font-size: 0.95rem;
    }

    .input-group {
      position: relative;
    }

    .input-icon {
      position: absolute;
      left: 1.2rem;
      top: 50%;
      transform: translateY(-50%);
      color: #555;
      z-index: 3;
      font-size: 1rem;
    }

    .password-toggle {
      position: absolute;
      right: 1.2rem;
      top: 50%;
      transform: translateY(-50%);
      color: #555;
      cursor: pointer;
      z-index: 3;
      font-size: 1rem;
      transition: color 0.3s ease;
    }

    .password-toggle:hover {
      color: #333;
    }

    .form-control {
      width: 100%;
      padding: 1rem 1rem 1rem 3rem;
      border: 2px solid rgba(0, 0, 0, 0.15);
      border-radius: 12px;
      font-size: 1rem;
      transition: all 0.3s ease;
      background: rgba(255, 255, 255, 0.8);
      color: #1a1a1a;
      font-weight: 500;
      height: 50px;
    }

    .form-control:focus {
      outline: none;
      border-color: #4A90B8;
      box-shadow: 0 0 0 3px rgba(74, 144, 184, 0.2);
      background: rgba(255, 255, 255, 0.95);
    }

    .form-control::placeholder {
      color: #666;
      font-weight: 400;
    }

    .form-control.has-toggle {
      padding-right: 3rem;
    }

    .phone-group {
      display: flex;
      gap: 0.75rem;
    }

    .phone-group select {
      flex: 0 0 35%;
      padding: 0.875rem 1rem;
    }

    .phone-group input {
      flex: 1;
      padding: 0.875rem 1rem;
    }

    .gender-group {
      display: flex;
      gap: 2rem;
      margin-top: 0.5rem;
    }

    .gender-option {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      cursor: pointer;
    }

    .gender-option input[type="radio"] {
      width: 18px;
      height: 18px;
      accent-color: var(--mountain-medium);
    }

    .gender-option label {
      margin: 0;
      cursor: pointer;
      color: var(--mountain-dark);
    }

    .btn-primary {
      width: 100%;
      padding: 1rem;
      background: linear-gradient(135deg, #4A90B8, #2C5F7C);
      border: none;
      border-radius: 12px;
      color: var(--white);
      font-weight: 700;
      font-size: 1.1rem;
      transition: all 0.3s ease;
      margin-bottom: 1.5rem;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      height: 50px;
    }

    .btn-primary:hover {
      background: linear-gradient(135deg, #2C5F7C, #4A90B8);
      transform: translateY(-2px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    }

    .divider {
      text-align: center;
      margin: 1.5rem 0;
      position: relative;
      color: #555;
      font-size: 0.9rem;
      font-weight: 500;
    }

    .divider::before {
      content: '';
      position: absolute;
      top: 50%;
      left: 0;
      right: 0;
      height: 1px;
      background: linear-gradient(90deg, transparent, rgba(0, 0, 0, 0.2), transparent);
      z-index: 1;
    }

    .divider span {
      background: rgba(255, 255, 255, 0.9);
      padding: 0 1rem;
      position: relative;
      z-index: 2;
    }

    .social-buttons {
      display: flex;
      gap: 1rem;
      margin-bottom: 2rem;
    }

    .social-btn {
      flex: 1;
      padding: 0.875rem;
      border: 2px solid rgba(0, 0, 0, 0.15);
      border-radius: 12px;
      background: rgba(255, 255, 255, 0.8);
      color: #1a1a1a;
      text-decoration: none;
      font-weight: 600;
      text-align: center;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      font-size: 0.9rem;
      height: 45px;
    }

    .social-btn:hover {
      border-color: #4A90B8;
      color: #1a1a1a;
      transform: translateY(-2px);
      background: rgba(255, 255, 255, 0.95);
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .social-btn.google:hover {
      border-color: #ea4335;
      color: #ea4335;
    }

    .social-btn.facebook:hover {
      border-color: #1877f2;
      color: #1877f2;
    }

    .auth-links {
      text-align: center;
      color: #555;
      font-size: 0.9rem;
      font-weight: 500;
    }

    .auth-links a {
      color: #1a1a1a;
      text-decoration: none;
      font-weight: 700;
      transition: all 0.3s ease;
    }

    .auth-links a:hover {
      color: #4A90B8;
    }

    .back-home {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      margin-top: 1rem;
      color: #555;
      text-decoration: none;
      font-size: 0.85rem;
      transition: all 0.3s ease;
      font-weight: 500;
    }

    .back-home:hover {
      color: #1a1a1a;
    }

    .alert {
      padding: 1rem;
      border-radius: 12px;
      margin-bottom: 1.5rem;
      font-size: 0.9rem;
      border: none;
      font-weight: 600;
    }

    .alert-danger {
      background: rgba(239, 68, 68, 0.1);
      color: #d32f2f;
      border: 1px solid rgba(239, 68, 68, 0.3);
    }

    .alert-success {
      background: rgba(16, 185, 129, 0.1);
      color: #2e7d32;
      border: 1px solid rgba(16, 185, 129, 0.3);
    }

    .alert a {
      color: inherit;
      font-weight: 600;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
      .signup-container {
        margin: 1rem;
        max-width: none;
        border-radius: 15px;
      }
      
      .signup-header {
        padding: 1.5rem 2rem 1rem;
      }
      
      .signup-title {
        font-size: 2.2rem;
      }
      
      .signup-form {
        padding: 1rem 2rem 2rem;
      }
      
      .form-row {
        grid-template-columns: 1fr;
        gap: 0;
      }
      
      .social-buttons {
        flex-direction: column;
      }
      
      .gender-group {
        gap: 1rem;
      }

      body::before {
        height: 200px;
      }

      /* Hide some clouds on mobile for performance */
      .cloud4, .cloud5, .cloud6, .small-cloud2, .small-cloud3 {
        display: none;
      }
    }

    @media (max-width: 480px) {
      .phone-group {
        flex-direction: column;
      }
      
      .phone-group select {
        flex: none;
      }

      .signup-title {
        font-size: 1.8rem;
      }

      body::before {
        height: 150px;
      }
    }

    /* Subtle animations */
    .signup-container {
      animation: slideUp 0.8s ease-out;
    }

    @keyframes slideUp {
      from {
        transform: translateY(50px);
        opacity: 0;
      }
      to {
        transform: translateY(0);
        opacity: 1;
      }
    }

    .form-control:focus {
      animation: inputGlow 0.3s ease-out;
    }

    @keyframes inputGlow {
      from {
        box-shadow: 0 0 0 0 rgba(75, 159, 191, 0.4);
      }
      to {
        box-shadow: 0 0 0 3px rgba(75, 159, 191, 0.2);
      }
    }
  </style>
</head>
<body>
  <!-- Animated Clouds -->
  <div class="cloud cloud1"></div>
  <div class="cloud cloud2"></div>
  <div class="cloud cloud3"></div>
  <div class="cloud cloud4"></div>
  <div class="cloud cloud5"></div>
  <div class="cloud cloud6"></div>
  
  <!-- Small atmospheric clouds -->
  <div class="small-cloud small-cloud1"></div>
  <div class="small-cloud small-cloud2"></div>
  <div class="small-cloud small-cloud3"></div>

  <div class="signup-container">
    <div class="signup-header">
      <h1 class="signup-title">WELCOME</h1>
      <p class="signup-subtitle">Create your account and start exploring the world</p>
    </div>
    
    <div class="signup-form">
      <div id="alert-placeholder">
        <?= $register_msg ?>
      </div>
      
      <form method="POST" action="">
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Username</label>
            <div class="input-group">
              <i class="fas fa-user input-icon"></i>
              <input type="text" name="user-name" class="form-control" placeholder="Choose username" required>
            </div>
          </div>
          
          <div class="form-group">
            <label class="form-label">Email Address</label>
            <div class="input-group">
              <i class="fas fa-envelope input-icon"></i>
              <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
            </div>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">First Name</label>
            <div class="input-group">
              <i class="fas fa-user input-icon"></i>
              <input type="text" name="first-name" class="form-control" placeholder="First name" required>
            </div>
          </div>
          
          <div class="form-group">
            <label class="form-label">Last Name</label>
            <div class="input-group">
              <i class="fas fa-user input-icon"></i>
              <input type="text" name="last-name" class="form-control" placeholder="Last name" required>
            </div>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Phone Number</label>
          <div class="phone-group">
            <select name="country-code" class="form-control" required>
              <option value="+1">+1 (USA)</option>
              <option value="+44">+44 (UK)</option>
              <option value="+91">+91 (India)</option>
              <option value="+61">+61 (Australia)</option>
              <option value="+880" selected>+880 (Bangladesh)</option>
            </select>
            <input type="tel" name="phone-number" class="form-control" placeholder="Enter phone number" value="" required>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Password</label>
            <div class="input-group">
              <i class="fas fa-lock input-icon"></i>
              <input type="password" id="password" name="password" class="form-control has-toggle" placeholder="Min 8 characters" minlength="8" required>
              <i class="fas fa-eye password-toggle" onclick="togglePassword('password', this)"></i>
            </div>
          </div>
          
          <div class="form-group">
            <label class="form-label">Confirm Password</label>
            <div class="input-group">
              <i class="fas fa-lock input-icon"></i>
              <input type="password" id="confirm-password" name="confirm-password" class="form-control has-toggle" placeholder="Confirm password" minlength="8" required>
              <i class="fas fa-eye password-toggle" onclick="togglePassword('confirm-password', this)"></i>
            </div>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Gender</label>
          <div class="gender-group">
            <div class="gender-option">
              <input type="radio" id="male" name="gender" value="male" required>
              <label for="male">Male</label>
            </div>
            <div class="gender-option">
              <input type="radio" id="female" name="gender" value="female" required>
              <label for="female">Female</label>
            </div>
          </div>
        </div>

        <p>Don't you have account?</p>
        <button type="submit" name="signup" class="btn btn-primary">
          Sign up
        </button>
      </form>

      <div class="divider">
        <span>Or sign up with</span>
      </div>
      
      <div class="social-buttons">
        <a href="https://accounts.google.com" class="social-btn google">
          <i class="fab fa-google"></i>
          Google
        </a>
        <a href="https://www.facebook.com" class="social-btn facebook">
          <i class="fab fa-facebook-f"></i>
          Facebook
        </a>
      </div>
      
      <div class="auth-links">
        <p>Already have an account? <a href="sign_in.php">Sign In</a></p>
        <a href="index.php" class="back-home">
          <i class="fas fa-arrow-left"></i>
          Back to Home
        </a>
      </div>
    </div>
  </div>

  <script>
    function togglePassword(fieldId, toggleIcon) {
      const passwordField = document.getElementById(fieldId);
      const isPassword = passwordField.type === 'password';
      
      passwordField.type = isPassword ? 'text' : 'password';
      toggleIcon.className = isPassword ? 'fas fa-eye-slash password-toggle' : 'fas fa-eye password-toggle';
    }

    // Add some interactive cloud effects on mouse movement
    document.addEventListener('mousemove', function(e) {
      const clouds = document.querySelectorAll('.cloud');
      const mouseX = e.clientX / window.innerWidth;
      const mouseY = e.clientY / window.innerHeight;
      
      clouds.forEach((cloud, index) => {
        const speed = (index + 1) * 0.5;
        const xOffset = (mouseX - 0.5) * speed;
        const yOffset = (mouseY - 0.5) * speed;
        
        cloud.style.transform = `translate(${xOffset}px, ${yOffset}px)`;
      });
    });

    // Reset cloud positions when mouse leaves the window
    document.addEventListener('mouseleave', function() {
      const clouds = document.querySelectorAll('.cloud');
      clouds.forEach(cloud => {
        cloud.style.transform = '';
      });
    });

    // Add form validation with visual feedback
    const form = document.querySelector('form');
    const inputs = document.querySelectorAll('.form-control');
    
    inputs.forEach(input => {
      input.addEventListener('focus', function() {
        this.parentElement.style.transform = 'scale(1.02)';
        this.parentElement.style.transition = 'transform 0.2s ease';
      });
      
      input.addEventListener('blur', function() {
        this.parentElement.style.transform = '';
      });
    });

    // Password strength indicator
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('confirm-password');
    
    function checkPasswordStrength(password) {
      let strength = 0;
      if (password.length >= 8) strength++;
      if (/[A-Z]/.test(password)) strength++;
      if (/[a-z]/.test(password)) strength++;
      if (/[0-9]/.test(password)) strength++;
      if (/[^A-Za-z0-9]/.test(password)) strength++;
      return strength;
    }
    
    passwordInput.addEventListener('input', function() {
      const strength = checkPasswordStrength(this.value);
      const colors = ['#ef4444', '#f97316', '#eab308', '#22c55e', '#10b981'];
      this.style.borderLeftColor = colors[strength - 1] || '#ef4444';
      this.style.borderLeftWidth = '4px';
    });
    
    // Real-time password confirmation check
    confirmPasswordInput.addEventListener('input', function() {
      if (this.value === passwordInput.value && this.value !== '') {
        this.style.borderLeftColor = '#10b981';
        this.style.borderLeftWidth = '4px';
      } else if (this.value !== '') {
        this.style.borderLeftColor = '#ef4444';
        this.style.borderLeftWidth = '4px';
      }
    });

    // Email validation
    const emailInput = document.querySelector('input[name="email"]');
    const emailRegex = /^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}~-]+@[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?(?:\.[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?)*$/;
    
    function validateEmail(email) {
      return emailRegex.test(email);
    }
    
    function addValidationIcon(inputElement, isValid) {
      // Remove existing icons
      const existingIcon = inputElement.parentElement.querySelector('.validation-icon');
      if (existingIcon) {
        existingIcon.remove();
      }
      
      // Add new validation icon
      const icon = document.createElement('i');
      icon.className = isValid ? 'fas fa-check-circle validation-icon valid' : 'fas fa-exclamation-circle validation-icon invalid';
      icon.style.cssText = `
        position: absolute;
        right: ${inputElement.classList.contains('has-toggle') ? '3.5rem' : '1.2rem'};
        top: 50%;
        transform: translateY(-50%);
        color: ${isValid ? '#10b981' : '#ef4444'};
        z-index: 3;
        font-size: 1rem;
        transition: all 0.3s ease;
      `;
      inputElement.parentElement.appendChild(icon);
    }
    
    emailInput.addEventListener('input', function() {
      const isValid = validateEmail(this.value);

      // Remove previous email message
      const existingEmailMessage = document.querySelector('.email-message');
      if (existingEmailMessage) {
        existingEmailMessage.remove();
      }
      
      if (this.value.length > 0) {
        if (isValid) {
          this.style.borderColor = '#10b981';
          this.style.borderLeftColor = '#10b981';
          this.style.borderLeftWidth = '4px';
          addValidationIcon(this, true);
          showEmailMessage('Email looks good!', false);
        } else {
          this.style.borderColor = '#ef4444';
          this.style.borderLeftColor = '#ef4444';
          this.style.borderLeftWidth = '4px';
          addValidationIcon(this, false);
          showEmailMessage('Please enter a valid email address.', true);
        }
      } else {
        this.style.borderColor = 'rgba(0, 0, 0, 0.15)';
        this.style.borderLeftWidth = '2px';
        addValidationIcon(this, false);
      }
    });
    
    // Phone number validation
    const phoneInput = document.querySelector('input[name="phone-number"]');
    const countryCodeSelect = document.querySelector('select[name="country-code"]');
    
    const phonePatterns = {
      '+1': /^\d{10}$/, // US/Canada: 10 digits
      '+44': /^\d{9,10}$/, // UK: 9-10 digits
      '+91': /^\d{10}$/, // India: 10 digits
      '+61': /^\d{9}$/, // Australia: 9 digits
      '+880': /^\d{10}$/ // Bangladesh: 10 digits
    };
    
    function validatePhone(countryCode, phoneNumber) {
      const pattern = phonePatterns[countryCode];
      if (!pattern) return false;
      
      // Remove any non-digit characters
      const cleanPhone = phoneNumber.replace(/\D/g, '');
      return pattern.test(cleanPhone);
    }
    
    function formatPhoneNumber(countryCode, phoneNumber) {
      const cleanPhone = phoneNumber.replace(/\D/g, '');
      
      switch(countryCode) {
        case '+1':
          if (cleanPhone.length >= 6) {
            return cleanPhone.replace(/(\d{3})(\d{3})(\d{4})/, '$1-$2-$3');
          } else if (cleanPhone.length >= 3) {
            return cleanPhone.replace(/(\d{3})(\d{1,3})/, '$1-$2');
          }
          return cleanPhone;
        case '+44':
          if (cleanPhone.length >= 7) {
            return cleanPhone.replace(/(\d{4})(\d{3})(\d{3})/, '$1 $2 $3');
          } else if (cleanPhone.length >= 4) {
            return cleanPhone.replace(/(\d{4})(\d{1,3})/, '$1 $2');
          }
          return cleanPhone;
        case '+91':
          if (cleanPhone.length >= 5) {
            return cleanPhone.replace(/(\d{5})(\d{5})/, '$1 $2');
          }
          return cleanPhone;
        case '+61':
          if (cleanPhone.length >= 5) {
            return cleanPhone.replace(/(\d{4})(\d{3})(\d{3})/, '$1 $2 $3');
          } else if (cleanPhone.length >= 4) {
            return cleanPhone.replace(/(\d{4})(\d{1,3})/, '$1 $2');
          }
          return cleanPhone;
        case '+880':
          if (cleanPhone.length >= 6) {
            return cleanPhone.replace(/(\d{4})(\d{6})/, '$1 $2');
          } else if (cleanPhone.length >= 4) {
            return cleanPhone.replace(/(\d{4})(\d{1,2})/, '$1 $2');
          }
          return cleanPhone;
        default:
          return cleanPhone;
      }
    }
    
    function validatePhoneInput() {
      const countryCode = countryCodeSelect.value;
      const phoneNumber = phoneInput.value;
      const isValid = validatePhone(countryCode, phoneNumber);
      
      if (phoneNumber.length > 0) {
        if (isValid) {
          phoneInput.style.borderColor = '#10b981';
          phoneInput.style.borderLeftColor = '#10b981';
          phoneInput.style.borderLeftWidth = '4px';
          addValidationIcon(phoneInput, true);
        } else {
          phoneInput.style.borderColor = '#ef4444';
          phoneInput.style.borderLeftColor = '#ef4444';
          phoneInput.style.borderLeftWidth = '4px';
          addValidationIcon(phoneInput, false);
        }
      } else {
        phoneInput.style.borderColor = 'rgba(0, 0, 0, 0.15)';
        phoneInput.style.borderLeftWidth = '2px';
        const existingIcon = phoneInput.parentElement.querySelector('.validation-icon');
        if (existingIcon) existingIcon.remove();
      }
    }
    
    phoneInput.addEventListener('input', function(e) {
      const countryCode = countryCodeSelect.value;
      
      // Only allow digits, spaces, and hyphens
      let cleanValue = this.value.replace(/[^\d\s-]/g, '');
      
      // Format the phone number only if there's actual input
      if (cleanValue.length > 0) {
        const formatted = formatPhoneNumber(countryCode, cleanValue);
        this.value = formatted;
      }
      
      validatePhoneInput();
    });
    
    countryCodeSelect.addEventListener('change', function() {
      phoneInput.value = ''; // Clear phone number when country changes
      phoneInput.style.borderColor = 'rgba(0, 0, 0, 0.15)';
      phoneInput.style.borderLeftWidth = '2px';
      const existingIcon = phoneInput.parentElement.querySelector('.validation-icon');
      if (existingIcon) existingIcon.remove();
      phoneInput.placeholder = getPhonePlaceholder(this.value);
    });
    
    function getPhonePlaceholder(countryCode) {
      const placeholders = {
        '+1': 'Enter phone number',
        '+44': 'Enter phone number',
        '+91': 'Enter phone number',
        '+61': 'Enter phone number',
        '+880': 'Enter phone number'
      };
      return placeholders[countryCode] || 'Enter phone number';
    }
    
    // Set initial placeholder and clear any default values
    phoneInput.placeholder = getPhonePlaceholder(countryCodeSelect.value);
    phoneInput.value = ''; // Ensure phone input starts empty
    
    // Username validation (no spaces, special characters except underscore and hyphen)
    const usernameInput = document.querySelector('input[name="user-name"]');
    const usernameRegex = /^[a-zA-Z0-9_-]+$/;
    let usernameCheckTimeout;

    // Function to check username availability
    function checkUsernameAvailability(username) {
      return fetch('check_username.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'username=' + encodeURIComponent(username)
      })
      .then(response => response.json())
      .catch(error => {
        console.error('Error checking username:', error);
        return { available: false, message: 'Error checking username' };
      });
    }

    // Function to show username validation message
    function showUsernameMessage(message, isError = true) {
      // Remove existing message
      const existingMessage = document.querySelector('.username-message');
      if (existingMessage) {
        existingMessage.remove();
      }

      // Create new message element
      const messageDiv = document.createElement('span');
      messageDiv.className = 'username-message';
      messageDiv.style.cssText = `
        color: ${isError ? '#ef4444' : '#10b981'};
        font-size: 0.85rem;
        font-weight: 500;
        margin-bottom: 0.5rem;
        margin-top: -0.5rem;
        display: block;
        padding-left: 0.25rem;
      `;
      messageDiv.textContent = message;

      // Insert message inside the username form-group, before the label element
      const usernameGroup = usernameInput.closest('.form-group');
      const label = usernameGroup.querySelector('label.form-label');
      usernameGroup.insertBefore(messageDiv, label);
    }

    // Function to show email validation message
    function showEmailMessage(message, isError = true) {
      // Remove existing message
      const existingMessage = document.querySelector('.email-message');
      if (existingMessage) {
        existingMessage.remove();
      }

      // Create new message element
      const messageDiv = document.createElement('span');
      messageDiv.className = 'email-message';
      messageDiv.style.cssText = `
        color: ${isError ? '#ef4444' : '#10b981'};
        font-size: 0.85rem;
        font-weight: 500;
        margin-bottom: 0.5rem;
        margin-top: -0.5rem;
        display: block;
        padding-left: 0.25rem;
      `;
      messageDiv.textContent = message;

      // Insert message inside the email form-group, before the label element
      const emailGroup = emailInput.closest('.form-group');
      const label = emailGroup.querySelector('label.form-label');
      emailGroup.insertBefore(messageDiv, label);
    }

    // Remove username message
    function removeUsernameMessage() {
      const existingMessage = document.querySelector('.username-message');
      if (existingMessage) {
        existingMessage.remove();
      }
    }

    usernameInput.addEventListener('input', function() {
      const isValid = usernameRegex.test(this.value) && this.value.length >= 3;

      if (this.value.length > 0) {
        if (isValid) {
          this.style.borderColor = '#10b981';
          this.style.borderLeftColor = '#10b981';
          this.style.borderLeftWidth = '4px';
          addValidationIcon(this, true);
        } else {
          this.style.borderColor = '#ef4444';
          this.style.borderLeftColor = '#ef4444';
          this.style.borderLeftWidth = '4px';
          addValidationIcon(this, false);
        }
      } else {
        this.style.borderColor = 'rgba(0, 0, 0, 0.15)';
        this.style.borderLeftWidth = '2px';
        const existingIcon = this.parentElement.querySelector('.validation-icon');
        if (existingIcon) existingIcon.remove();
      }

      // Clear previous timeout
      clearTimeout(usernameCheckTimeout);

      // Remove previous message
      removeUsernameMessage();
    });

    usernameInput.addEventListener('blur', function() {
      const username = this.value.trim();

      if (username.length >= 3 && usernameRegex.test(username)) {
        // Debounce the check
        usernameCheckTimeout = setTimeout(async () => {
          const result = await checkUsernameAvailability(username);
          if (result.available) {
            showUsernameMessage(result.message, false);
            usernameInput.style.borderColor = '#10b981';
            usernameInput.style.borderLeftColor = '#10b981';
            usernameInput.style.borderLeftWidth = '4px';
            addValidationIcon(usernameInput, true);
          } else {
            showUsernameMessage(result.message, true);
            usernameInput.style.borderColor = '#ef4444';
            usernameInput.style.borderLeftColor = '#ef4444';
            usernameInput.style.borderLeftWidth = '4px';
            addValidationIcon(usernameInput, false);
          }
        }, 300);
      }
    });
    
    let isEmailAvailable = false; // Track email availability

    // Update isEmailAvailable flag in email input event
    let emailCheckTimeout;

    emailInput.addEventListener('input', function() {
      const isValid = validateEmail(this.value);

      // Clear alert placeholder on input
      const alertPlaceholder = document.getElementById('alert-placeholder');
      if (alertPlaceholder) {
        alertPlaceholder.innerHTML = '';
      }

      // Remove previous email message
      const existingEmailMessage = document.querySelector('.email-message');
      if (existingEmailMessage) {
        existingEmailMessage.remove();
      }

      if (this.value.length > 0) {
        if (isValid) {
          // Debounce the check
          clearTimeout(emailCheckTimeout);
          emailCheckTimeout = setTimeout(async () => {
            const result = await checkEmailAvailability(this.value);
            if (result.available) {
              isEmailAvailable = true;
              showEmailMessage(result.message, false);
              emailInput.style.borderColor = '#10b981';
              emailInput.style.borderLeftColor = '#10b981';
              emailInput.style.borderLeftWidth = '4px';
              addValidationIcon(emailInput, true);
            } else {
              isEmailAvailable = false;
              showEmailMessage(result.message, true);
              emailInput.style.borderColor = '#ef4444';
              emailInput.style.borderLeftColor = '#ef4444';
              emailInput.style.borderLeftWidth = '4px';
              addValidationIcon(emailInput, false);
            }
          }, 300);
          // Set neutral border and icon while waiting for availability check
          emailInput.style.borderColor = 'rgba(0, 0, 0, 0.15)';
          emailInput.style.borderLeftWidth = '2px';
          const existingIcon = emailInput.parentElement.querySelector('.validation-icon');
          if (existingIcon) existingIcon.remove();
        } else {
          this.style.borderColor = '#ef4444';
          this.style.borderLeftColor = '#ef4444';
          this.style.borderLeftWidth = '4px';
          addValidationIcon(this, false);
          showEmailMessage('Please enter a valid email address.', true);
          isEmailAvailable = false;
        }
      } else {
        this.style.borderColor = 'rgba(0, 0, 0, 0.15)';
        this.style.borderLeftWidth = '2px';
        addValidationIcon(this, false);
        isEmailAvailable = false;
        // Remove any email message when input is empty
        removeEmailMessage();
      }
    });

    function removeEmailMessage() {
      const existingMessage = document.querySelector('.email-message');
      if (existingMessage) {
        existingMessage.remove();
      }
    }

    // Form submission validation
    form.addEventListener('submit', async function(e) {
      let isFormValid = true;
      const alertPlaceholder = document.getElementById('alert-placeholder');

      // Clear previous alerts
      alertPlaceholder.innerHTML = '';

      // Validate email format
      if (!validateEmail(emailInput.value)) {
        isFormValid = false;
        showAlert('Please enter a valid email address.', 'danger');
      }

      // Validate email availability by awaiting backend check
      const emailCheckResult = await checkEmailAvailability(emailInput.value);
      if (!emailCheckResult.available) {
        isFormValid = false;
        showAlert('This email is already registered. Please use a different email.', 'danger');
      }

      // Validate phone
      if (!validatePhone(countryCodeSelect.value, phoneInput.value)) {
        isFormValid = false;
        showAlert('Please enter a valid phone number for the selected country.', 'danger');
      }

      // Validate username
      if (!usernameRegex.test(usernameInput.value) || usernameInput.value.length < 3) {
        isFormValid = false;
        showAlert('Username must be at least 3 characters and contain only letters, numbers, underscores, or hyphens.', 'danger');
      }

      // Validate password match
      if (passwordInput.value !== confirmPasswordInput.value) {
        isFormValid = false;
        showAlert('Passwords do not match.', 'danger');
      }

      // Validate password strength
      if (checkPasswordStrength(passwordInput.value) < 3) {
        isFormValid = false;
        showAlert('Password should be stronger. Include uppercase, lowercase, numbers, and special characters.', 'danger');
      }

      if (!isFormValid) {
        e.preventDefault();
      }
    });
    
    function showAlert(message, type) {
      const alertPlaceholder = document.getElementById('alert-placeholder');
      const alertClass = type === 'danger' ? 'alert-danger' : 'alert-success';
      
      const alertHTML = `
        <div class="alert ${alertClass}">
          ${message}
        </div>
      `;
      
      alertPlaceholder.innerHTML = alertHTML;
      
      // Scroll to alert
      alertPlaceholder.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
  </script>
</body>
</html>