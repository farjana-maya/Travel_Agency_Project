<?php
require_once 'admin/class.user.php';
$USER = new USER();
$conn = $USER->getConnection();

try {
    $query = "SELECT * FROM bookings ORDER BY created_at DESC";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "Number of bookings: " . count($bookings) . "\n";
    if (empty($bookings)) {
        echo "No bookings in database.\n";
    } else {
        echo "Bookings data:\n";
        foreach ($bookings as $booking) {
            echo "ID: " . $booking['id'] . ", Status: " . $booking['status'] . ", Amount: " . ($booking['total_amount'] ?? 'N/A') . ", Created: " . $booking['created_at'] . ", User ID: " . $booking['user_id'] . ", Package ID: " . ($booking['package_id'] ?? 'N/A') . "\n";
        }
    }

    // Stats for bookings
    $stats_query = "SELECT COUNT(*) as total, SUM(total_amount) as revenue FROM bookings";
    $stats_stmt = $conn->prepare($stats_query);
    $stats_stmt->execute();
    $stats = $stats_stmt->fetch(PDO::FETCH_ASSOC);
    echo "\nTotal bookings: " . ($stats['total'] ?? 0) . ", Total revenue: " . ($stats['revenue'] ?? 0) . "\n";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
