<?php
session_start();
require_once 'config/class.user.php';

$user = new USER();

if (!$user->isLoggedIn()) {
    header("Location: sign_in.php");
    exit;
}

$currentUser = $user->getUser();
?>
<!DOCTYPE html>
<html>
<head>
  <title>User Dashboard</title>
</head>
<body>
  <h2>Welcome, <?php echo htmlspecialchars($currentUser['user_name']); ?>!</h2>

  <p><a href="logout.php">Logout</a></p>
</body>
</html>
