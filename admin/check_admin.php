<?php
try {
    $conn = new PDO("mysql:host=localhost;dbname=travel_agency","root","");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $conn->prepare("SELECT * FROM users WHERE user_type = 'admin'");
    $stmt->execute();
    $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($admins) {
        echo "Admin users found:<br><br>";
        foreach ($admins as $admin) {
            echo "ID: " . $admin['id'] . "<br>";
            echo "Username: " . $admin['user_name'] . "<br>";
            echo "Email: " . $admin['user_email'] . "<br>";
            echo "Status: " . $admin['status'] . "<br>";
            echo "User Type: " . $admin['user_type'] . "<br>";
            echo "Is Active: " . $admin['is_active'] . "<br><br>";
        }
    } else {
        echo "No admin users found<br>";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>