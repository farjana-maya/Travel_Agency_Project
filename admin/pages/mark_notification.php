<?php
require_once '../class.user.php';
$user = new USER();

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $stmt = $user->runQuery("UPDATE notifications SET is_read = 1 WHERE id = :id");
    $stmt->execute([':id' => $_GET['id']]);

    // Check if it's an AJAX request
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        // Return JSON response for AJAX
        header('Content-Type: application/json');
        echo json_encode(['success' => true]);
        exit;
    }
}

header("Location: notifications.php");
exit;
