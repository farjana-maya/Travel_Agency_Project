<?php
require_once 'admin/class.user.php';
$USER = new USER();
$conn = $USER->getConnection();

try {
    $query = "SELECT * FROM orders ORDER BY created_at DESC";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "Number of orders: " . count($orders) . "\n";
    if (empty($orders)) {
        echo "No orders in database.\n";
    } else {
        echo "Orders data:\n";
        foreach ($orders as $order) {
            echo "ID: " . $order['id'] . ", Status: " . $order['status'] . ", Amount: " . $order['total_amount'] . ", Created: " . $order['created_at'] . "\n";
        }
    }

    // Also check stats
    $stats_query = "SELECT COUNT(*) as total, SUM(total_amount) as revenue FROM orders";
    $stats_stmt = $conn->prepare($stats_query);
    $stats_stmt->execute();
    $stats = $stats_stmt->fetch(PDO::FETCH_ASSOC);
    echo "\nTotal orders: " . ($stats['total'] ?? 0) . ", Total revenue: " . ($stats['revenue'] ?? 0) . "\n";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
