<?php
header('Content-Type: application/json');
require_once 'config/class.user.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'])) {
    $username = trim($_POST['username']);

    if (empty($username)) {
        echo json_encode(['available' => false, 'message' => 'Username is required']);
        exit;
    }

    $auth_user = new USER();
    $result = $auth_user->checkUsernameAvailability($username);

    echo json_encode($result);
} else {
    echo json_encode(['available' => false, 'message' => 'Invalid request']);
}
?>
