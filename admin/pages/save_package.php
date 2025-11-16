<?php
require_once '../../class.user.php'; // adjust path as needed

header('Content-Type: application/json');

$response = ['status' => 'error', 'message' => 'Something went wrong'];

try {
    $user = new USER();

    // Validate form fields
    if (
        empty($_POST['title']) || 
        empty($_POST['description']) || 
        empty($_POST['price']) || 
        empty($_POST['location']) || 
        empty($_POST['duration']) || 
        !isset($_FILES['image'])
    ) {
        throw new Exception("All fields are required.");
    }

    $title = htmlspecialchars(trim($_POST['title']));
    $description = htmlspecialchars(trim($_POST['description']));
    $price = floatval($_POST['price']);
    $location = htmlspecialchars(trim($_POST['location']));
    $duration = intval($_POST['duration']);

    // Upload image
    $imageName = $_FILES['image']['name'];
    $imageTmp = $_FILES['image']['tmp_name'];
    $imageExt = pathinfo($imageName, PATHINFO_EXTENSION);
    $newImageName = uniqid("pkg_", true) . "." . $imageExt;

    $uploadDir = '../pages/uploads/';
    $uploadPath = $uploadDir . $newImageName;

    if (!move_uploaded_file($imageTmp, $uploadPath)) {
        throw new Exception("Image upload failed.");
    }

    // Insert into database
    $stmt = $user->runQuery("INSERT INTO packages (title, description, price, location, duration, image) VALUES (:title, :description, :price, :location, :duration, :image)");
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':price', $price);
    $stmt->bindParam(':location', $location);
    $stmt->bindParam(':duration', $duration);
    $stmt->bindParam(':image', $newImageName);

    if ($stmt->execute()) {
        $response = ['status' => 'success', 'message' => 'Package saved successfully'];
    } else {
        throw new Exception("Database error occurred.");
    }

} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
exit;
