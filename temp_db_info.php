<?php
require_once 'admin/class.user.php';
$USER = new USER();
$conn = $USER->getConnection();

try {
    // Dump users
    $users_query = "SELECT id, user_name, user_email FROM users LIMIT 5";
    $users_stmt = $conn->prepare($users_query);
    $users_stmt->execute();
    $users = $users_stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "Users:\n";
    foreach ($users as $user) {
        echo "ID: " . $user['id'] . ", Name: " . $user['user_name'] . ", Email: " . $user['user_email'] . "\n";
    }

    // Dump packages
    $packages_query = "SELECT id, title, price FROM packages LIMIT 5";
    $packages_stmt = $conn->prepare($packages_query);
    $packages_stmt->execute();
    $packages = $packages_stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "\nPackages:\n";
    foreach ($packages as $package) {
        echo "ID: " . $package['id'] . ", Title: " . $package['title'] . ", Price: " . $package['price'] . "\n";
    }

    // Check orders again
    $orders_query = "SELECT * FROM orders LIMIT 5";
    $orders_stmt = $conn->prepare($orders_query);
    $orders_stmt->execute();
    $orders = $orders_stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "\nOrders:\n";
    foreach ($orders as $order) {
        echo "ID: " . $order['id'] . ", User ID: " . $order['user_id'] . ", Package ID: " . $order['package_id'] . ", Status: " . $order['status'] . ", Amount: " . $order['total_amount'] . ", Created: " . $order['created_at'] . "\n";
    }

    // Check bookings
    $bookings_query = "DESCRIBE bookings";
    $bookings_desc = $conn->prepare($bookings_query);
    $bookings_desc->execute();
    $columns = $bookings_desc->fetchAll(PDO::FETCH_ASSOC);
    echo "\nBookings table columns:\n";
    foreach ($columns as $col) {
        echo $col['Field'] . " (" . $col['Type'] . ")\n";
    }

    $bookings_count = $conn->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
    echo "\nNumber of bookings: " . $bookings_count . "\n";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
