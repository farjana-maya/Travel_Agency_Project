<?php
header('Content-Type: application/json');
require_once 'config/class.user.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'])) {
    $email = trim($_POST['email']);

    if (empty($email)) {
        echo json_encode(['available' => false, 'message' => 'Email is required']);
        exit;
    }

    $auth_user = new USER();

    try {
        $stmt = $auth_user->runQuery("SELECT id FROM users WHERE user_email = :email");
        $stmt->execute([':email' => $email]);

        if ($stmt->rowCount() > 0) {
            echo json_encode(['available' => false, 'message' => 'Email already registered']);
        } else {
            echo json_encode(['available' => true, 'message' => 'Email is available']);
        }
    } catch (PDOException $e) {
        echo json_encode(['available' => false, 'message' => 'Error checking email']);
    }
} else {
    echo json_encode(['available' => false, 'message' => 'Invalid request']);
}
?>
