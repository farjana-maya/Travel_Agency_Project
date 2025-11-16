<?php
try {
    $conn = new PDO("mysql:host=localhost;dbname=travel_agency","root","");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Delete existing admin user
    $stmt = $conn->prepare("DELETE FROM users WHERE user_email = 'admin@gmail.com' OR user_name = 'demo_admin'");
    $stmt->execute();
    echo "Deleted existing admin user<br>";

    // Create new admin user
    $password = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (user_name, user_email, user_pass, status, tokenCode, user_type, is_active) VALUES (:uname, :email, :pass, 'active','','admin',1)");
    $stmt->execute([
        ':uname' => 'demo_admin',
        ':email' => 'admin@gmail.com',
        ':pass' => $password
    ]);

    echo "✅ Admin user created successfully<br>";
    echo "Username: demo_admin<br>";
    echo "Email: admin@gmail.com<br>";
    echo "Password: admin123<br>";

} catch (PDOException $e) {
    echo "DB Error: " . $e->getMessage();
}
?>