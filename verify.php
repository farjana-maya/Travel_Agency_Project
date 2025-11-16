<?php
session_start();
require_once 'config/class.user.php';

$auth_user = new USER();

if (isset($_GET['id']) && isset($_GET['code'])) {
    $id = base64_decode($_GET['id']);
    $code = $_GET['code'];

    $stmt = $auth_user->runQuery("SELECT id, tokenCode, user_email, status FROM users WHERE id = :id AND tokenCode = :code");
    $stmt->execute([':id' => $id, ':code' => $code]);

    if ($stmt->rowCount() > 0) {
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row['status'] == 0) {
            $update = $auth_user->runQuery("UPDATE users SET status = 1 WHERE id = :id");
            $update->execute([':id' => $row['id']]);

            $msg = "✅ Your account is now activated. You can <a href='sign_in.php'>Sign in here</a>.";
        } else {
            $msg = "⚠️ Your account is already active. <a href='sign_in.php'>Sign in here</a>.";
        }
    } else {
        $msg = "❌ Invalid verification link!";
    }
} else {
    $msg = "❌ Invalid parameters!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Email Verification</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="d-flex justify-content-center align-items-center" style="height:100vh;background:#f4f6f7;">
    <div class="alert alert-info text-center" style="width: 500px;">
        <?= $msg ?>
    </div>
</body>
</html>
