<?php
require_once("class.user.php");
$user = new USER();

$stmt = $user->runQuery("SELECT user_name, user_type FROM users WHERE is_online = 1");
$stmt->execute();

$onlineUsers = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($onlineUsers);
?>
