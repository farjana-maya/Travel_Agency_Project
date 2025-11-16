<?php
session_start();
require_once 'config/class.user.php';

$auth_user = new USER();
header('Content-Type: application/json');

// Handle AJAX count request
if (isset($_GET['ajax']) && $_GET['ajax'] === 'count') {
    $user_id = $_SESSION['user_session'] ?? null;
    
    if (!$user_id) {
        echo json_encode(["success" => false, "count" => 0]);
        exit;
    }
    
    $stmt = $auth_user->runQuery("SELECT COUNT(*) as count FROM notifications WHERE user_id = :uid AND is_read = 0");
    $stmt->execute([':uid' => $user_id]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo json_encode(["success" => true, "count" => (int)$result['count']]);
    exit;
}

// Handle notification view request
if(!isset($_GET['id']) || !is_numeric($_GET['id']))
{
    echo json_encode(["success"=>false, "message"=>"Invalid notification id."]);
    exit;
}

$notif_id = (int)$_GET['id'];
$user_id = $_SESSION['user_session'] ?? null;

if(!$user_id)
{
    echo json_encode(["success"=>false, "message"=>"Unauthorized access."]);
    exit;
} 

$stmt = $auth_user->runQuery("SELECT n.message, n.is_read, p.image as package_image FROM notifications n LEFT JOIN packages p ON n.package_id = p.id WHERE n.id = :nid AND n.user_id = :uid");
$stmt->execute([
    ":nid" => $notif_id,
    ":uid" => $user_id
]);

if($stmt->rowCount() == 0)
{
    echo json_encode(["success"=>false, "message"=>"Notification not found."]);
    exit;
}

$row = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$row['is_read'])
{
    $update = $auth_user->runQuery("UPDATE notifications SET is_read = 1 WHERE id = :nid");
    $update->execute([':nid' => $notif_id]);
}

echo json_encode([
    "success" => true,
    "message" => $row['message'],
    "image" => $row['package_image'] ? "admin/pages/uploads/".$row['package_image'] : null
]);
?>