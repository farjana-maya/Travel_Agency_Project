<?php
require_once 'admin/dbConfig.php'; // Assuming dbConfig.php is in admin/

$database = new Database();
$conn = $database->dbConnection();

try {
    // Create orders table if not exists
    $orders_sql = "
    CREATE TABLE IF NOT EXISTS `orders` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `user_id` int(11) NOT NULL,
        `package_id` int(11) NOT NULL,
        `total_amount` decimal(10,2) NOT NULL,
        `status` enum('pending','confirmed','cancelled','processing') DEFAULT 'pending',
        `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
        `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        KEY `user_id` (`user_id`),
        KEY `package_id` (`package_id`),
        CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
        CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ";

    $conn->exec($orders_sql);

    // Create order_logs table if not exists
    $order_logs_sql = "
    CREATE TABLE IF NOT EXISTS `order_logs` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `order_id` int(11) NOT NULL,
        `action` varchar(50) NOT NULL,
        `details` text,
        `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        KEY `order_id` (`order_id`),
        CONSTRAINT `order_logs_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ";

    $conn->exec($order_logs_sql);

    echo "Orders and order_logs tables created successfully or already exist.\n";

    // Insert sample data if no orders exist
    $check_orders = $conn->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    if ($check_orders == 0) {
        $sample_data = [
            [1, 1, 100.00, 'pending', '2024-01-15 10:00:00'],
            [1, 2, 250.00, 'confirmed', '2024-01-16 14:30:00'],
            [2, 1, 150.00, 'cancelled', '2024-01-17 09:15:00'],
            [3, 3, 300.00, 'processing', '2024-01-18 16:45:00']
        ];

        $insert_sql = "INSERT INTO orders (user_id, package_id, total_amount, status, created_at) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($insert_sql);

        foreach ($sample_data as $data) {
            $stmt->execute($data);
        }

        echo "Sample orders data inserted.\n";
    } else {
        echo "Orders table already has data.\n";
    }

} catch (PDOException $e) {
    echo "Error creating tables: " . $e->getMessage() . "\n";
}
?>
