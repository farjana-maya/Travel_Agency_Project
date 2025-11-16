<?php
try {
    $conn = new PDO("mysql:host=localhost;dbname=travel_agency","root","");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check if admin user exists
    $stmt = $conn->prepare("SELECT * FROM users WHERE user_email = 'admin@gmail.com' OR user_name = 'demo_admin'");
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        echo "Admin user found:<br>";
        echo "ID: " . $user['id'] . "<br>";
        echo "Username: " . $user['user_name'] . "<br>";
        echo "Email: " . $user['user_email'] . "<br>";
        echo "User Type: " . $user['user_type'] . "<br>";
        echo "Status: " . $user['status'] . "<br>";
        echo "Password Hash: " . $user['user_pass'] . "<br><br>";

        // Test password verification
        $test_password = 'admin123';
        if (password_verify($test_password, $user['user_pass'])) {
            echo "✅ Password verification SUCCESS for 'admin123'<br>";
        } else {
            echo "❌ Password verification FAILED for 'admin123'<br>";
        }
    } else {
        echo "❌ No admin user found in database<br>";
    }

} catch (PDOException $e) {
    echo "DB Error: " . $e->getMessage();
}
?>