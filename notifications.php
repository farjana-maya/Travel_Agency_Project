<?php
session_start();
require_once 'config/class.user.php';

$auth_user = new USER();

if (!isset($_SESSION['user_session'])) {
    echo json_encode(["success" => false, "message" => "Not logged in"]);
    exit;
}

$user_id = $_SESSION['user_session'];

// Get user email
$userStmt = $auth_user->runQuery("SELECT user_email FROM users WHERE id = :uid");
$userStmt->execute([':uid' => $user_id]);
$userEmail = $userStmt->fetch(PDO::FETCH_ASSOC)['user_email'];

// Fetch notifications only for this specific user
$stmt = $auth_user->runQuery("SELECT n.id, n.message, n.is_read, n.created_at, p.title as package_title 
    FROM notifications n 
    LEFT JOIN packages p ON n.package_id = p.id 
    WHERE n.user_id = :uid 
    ORDER BY n.created_at DESC 
    LIMIT 10");
$stmt->execute([':uid' => $user_id]);
$notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode([
    "success" => true,
    "notifications" => $notifications
]);
?>