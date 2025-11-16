<?php
session_start();
require_once 'class.user.php';

echo "<h3>Login Debug</h3>";

// Test credentials
$email = 'admin@gmail.com';
$password = 'admin123';

echo "Testing with:<br>";
echo "Email: $email<br>";
echo "Password: $password<br><br>";

try {
    $conn = new PDO("mysql:host=localhost;dbname=travel_agency","root","");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check user exists
    $stmt = $conn->prepare("SELECT * FROM users WHERE user_email = :email OR user_name = :email LIMIT 1");
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        echo "✅ User found:<br>";
        echo "Username: " . $user['user_name'] . "<br>";
        echo "Email: " . $user['user_email'] . "<br>";
        echo "Status: " . $user['status'] . "<br>";
        echo "User Type: " . $user['user_type'] . "<br>";
        echo "Is Active: " . $user['is_active'] . "<br><br>";

        // Test password
        if (password_verify($password, $user['user_pass'])) {
            echo "✅ Password correct<br>";
            
            if ($user['status'] === 'active') {
                echo "✅ Status is active<br>";
                
                if ($user['user_type'] === 'admin') {
                    echo "✅ User type is admin<br>";
                    echo "<strong>Login should work!</strong><br>";
                } else {
                    echo "❌ User type is: " . $user['user_type'] . " (not admin)<br>";
                }
            } else {
                echo "❌ Status is: " . $user['status'] . " (not active)<br>";
            }
        } else {
            echo "❌ Password incorrect<br>";
        }
    } else {
        echo "❌ User not found<br>";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>