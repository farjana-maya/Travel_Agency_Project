<?php
require_once 'config/dbconfig.php';
$database = new Database();
$db = $database->dbConnection();

$stmt = $db->prepare("SELECT id, title, image, package_type FROM packages ORDER BY id DESC");
$stmt->execute();
$packages = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "Packages in DB:\n";
foreach ($packages as $pkg) {
    echo "ID: " . $pkg['id'] . ", Title: " . $pkg['title'] . ", Image: " . $pkg['image'] . ", Package Type: " . $pkg['package_type'] . "\n";
    if ($pkg['image']) {
        $full_path = __DIR__ . '/uploads/' . $pkg['image'];
        echo "Full path: " . $full_path . ", Exists: " . (file_exists($full_path) ? 'Yes' : 'No') . "\n";
    }
}
?>
