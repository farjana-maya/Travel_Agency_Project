<?php
session_start();
require_once 'class.user.php';

$user = new USER();

// Test the adminLogin method directly
$email = 'admin@gmail.com'; // or 'demo_admin'
$password = 'admin123';

echo "Testing login with:<br>";
echo "Email/Username: $email<br>";
echo "Password: $password<br><br>";

if ($user->adminLogin($email, $password)) {
    echo "✅ Login SUCCESS<br>";
    echo "Session user_session: " . $_SESSION['user_session'] . "<br>";
    echo "Session user_type: " . $_SESSION['user_type'] . "<br>";
} else {
    echo "❌ Login FAILED<br>";
}
?>