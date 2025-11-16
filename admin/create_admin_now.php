<?php
try {
    $conn = new PDO("mysql:host=localhost;dbname=travel_agency","root","");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $password = password_hash('admin123', PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (user_name, f_name, l_name, user_email, user_pass, status, user_type, is_active) VALUES (:uname, :fname, :lname, :email, :pass, 'active', 'admin', 1)");
    
    $stmt->execute([
        ':uname' => 'admin',
        ':fname' => 'Admin',
        ':lname' => 'User',
        ':email' => 'admin@gmail.com',
        ':pass' => $password
    ]);

    echo "✅ Admin user created successfully!<br>";
    echo "Login with:<br>";
    echo "Username: admin<br>";
    echo "Password: admin123<br>";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>