<?php
require_once 'admin/class.user.php';
$USER = new USER();
$conn = $USER->getConnection();

try {
    // Create reviews table if not exists
    $reviews_sql = "
    CREATE TABLE IF NOT EXISTS `reviews` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `user_id` int(11) NOT NULL,
        `package_id` int(11) NULL,
        `rating` int(11) NOT NULL CHECK (rating >= 1 AND rating <= 5),
        `title` varchar(255) NOT NULL,
        `review_text` text NOT NULL,
        `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
        `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        KEY `user_id` (`user_id`),
        KEY `package_id` (`package_id`),
        CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
        CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ";

    $conn->exec($reviews_sql);
    echo "Reviews table created successfully or already exists.\n";

    // Insert sample data if no reviews exist
    $check_reviews = $conn->query("SELECT COUNT(*) FROM reviews")->fetchColumn();
    if ($check_reviews == 0) {
        $sample_reviews = [
            [1, 1, 5, 'Perfect Greek Islands Hopping', 'Santorini sunsets and Mykonos beaches were breathtaking. The ferry schedule was seamless, and all hotels were beautifully located. Best vacation of my life!', '2022-07-05 00:00:00'],
            [2, 2, 5, 'Incredible Iceland Adventure', 'Northern lights, geysers, and waterfalls - Iceland exceeded all expectations. The Ring Road tour was perfectly paced, and our guide was passionate about Icelandic culture and history.', '2022-06-15 00:00:00'],
            [3, 1, 4, 'Magical Morocco Experience', 'From the bustling souks of Marrakech to the serene Sahara dunes, Morocco was a sensory feast. The riad stays were luxurious, and the cooking class was a highlight.', '2022-05-22 00:00:00'],
            [4, 3, 5, 'Australia Down Under Dream', 'Sydney Opera House, Great Barrier Reef, and Uluru - Australia delivered on all fronts. The wildlife encounters were unforgettable, especially swimming with reef sharks.', '2022-04-08 00:00:00'],
            [5, 2, 5, 'Vietnam Journey of Discovery', 'Halong Bay cruise, Hanoi streets, and Hoi An tailoring - Vietnam was a perfect blend of natural beauty and cultural immersion. The food was exceptional throughout.', '2022-03-18 00:00:00'],
            [1, 3, 5, 'Canadian Rockies Paradise', 'Banff and Jasper were stunning. The lake Louise visit, wildlife sightings, and hiking trails made this one of our best trips. The lodge accommodations were top-notch.', '2022-02-14 00:00:00']
        ];

        $insert_sql = "INSERT INTO reviews (user_id, package_id, rating, title, review_text, created_at) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($insert_sql);

        foreach ($sample_reviews as $review) {
            $stmt->execute($review);
        }

        echo "Sample reviews data inserted.\n";
    } else {
        echo "Reviews table already has data.\n";
    }

} catch (PDOException $e) {
    echo "Error creating table: " . $e->getMessage() . "\n";
}
?>
