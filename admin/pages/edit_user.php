<?php
//require_once '../class.user.php';
$user = new USER();

if (!isset($_SESSION['user_session'])) {
    header('location: login.php');
    exit;
}

// Enable full error reporting (remove in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Get user ID from URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid user ID.");
}
$user_id = intval($_GET['id']);

// Fetch user data
$stmt = $user->runQuery("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user_data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user_data) {
    die("User not found.");
}

// Prevent editing the current admin user
if ($user_id == $_SESSION['user_session']) {
    die("You cannot edit your own account from here.");
}

// Handle form submission
if (isset($_POST['update_user'])) {
    $user_name  = trim($_POST['user_name']);
    $f_name     = trim($_POST['f_name']);
    $l_name     = trim($_POST['l_name']);
    $contact    = trim($_POST['contact']);
    $gender     = $_POST['gender'];
    $user_email = trim($_POST['user_email']);
    $user_type  = $_POST['user_type'];
    $status     = $_POST['status'];

    try {
        // Check if email already exists for another user
        $check = $user->runQuery("SELECT id FROM users WHERE user_email = ? AND id != ?");
        $check->execute([$user_email, $user_id]);

        if ($check->rowCount() > 0) {
            $error = "User email already exists.";
        } else {
            // Update user data
            $stmt = $user->runQuery("UPDATE users SET user_name=?, f_name=?, l_name=?, contact=?, user_email=?, gender=?, user_type=?, status=? WHERE id=?");
            $stmt->execute([$user_name, $f_name, $l_name, $contact, $user_email, $gender, $user_type, $status, $user_id]);

            $success = "User updated successfully.";

            // Refresh user data
            $stmt = $user->runQuery("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $user_data = $stmt->fetch(PDO::FETCH_ASSOC);
        }
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .form-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        .form-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .btn-custom {
            margin: 5px;
        }
    </style>
</head>
<body>

<div class="container form-container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Edit User</h2>
        <a href="index.php?page=users" class="btn btn-secondary">← Back to Users</a>
    </div>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger">
            <strong>Error:</strong> <?= htmlspecialchars($error); ?>
        </div>
    <?php elseif (isset($success)): ?>
        <div class="alert alert-success">
            <strong>Success:</strong> <?= htmlspecialchars($success); ?>
        </div>
    <?php endif; ?>

    <form method="post">
        <div class="form-section">
            <h4>Basic Information</h4>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="user_name" class="form-label">Username *</label>
                    <input type="text" name="user_name" id="user_name" class="form-control"
                           value="<?= htmlspecialchars($user_data['user_name']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="user_email" class="form-label">Email Address *</label>
                    <input type="email" name="user_email" id="user_email" class="form-control"
                           value="<?= htmlspecialchars($user_data['user_email']); ?>" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="f_name" class="form-label">First Name *</label>
                    <input type="text" name="f_name" id="f_name" class="form-control"
                           value="<?= htmlspecialchars($user_data['f_name']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="l_name" class="form-label">Last Name *</label>
                    <input type="text" name="l_name" id="l_name" class="form-control"
                           value="<?= htmlspecialchars($user_data['l_name']); ?>" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="contact" class="form-label">Contact Number *</label>
                    <input type="text" name="contact" id="contact" class="form-control"
                           value="<?= htmlspecialchars($user_data['contact']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="gender" class="form-label">Gender *</label>
                    <select name="gender" id="gender" class="form-control" required>
                        <option value="">Select Gender</option>
                        <option value="male" <?= $user_data['gender'] === 'male' ? 'selected' : ''; ?>>Male</option>
                        <option value="female" <?= $user_data['gender'] === 'female' ? 'selected' : ''; ?>>Female</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="form-section">
            <h4>Account Settings</h4>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="user_type" class="form-label">User Role *</label>
                    <select name="user_type" id="user_type" class="form-control" required>
                        <option value="">Select Role</option>
                        <option value="admin" <?= $user_data['user_type'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                        <option value="manager" <?= $user_data['user_type'] === 'manager' ? 'selected' : ''; ?>>Manager</option>
                        <option value="moderator" <?= $user_data['user_type'] === 'moderator' ? 'selected' : ''; ?>>Moderator</option>
                        <option value="user" <?= $user_data['user_type'] === 'user' ? 'selected' : ''; ?>>User</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="status" class="form-label">Account Status *</label>
                    <select name="status" id="status" class="form-control" required>
                        <option value="active" <?= $user_data['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?= $user_data['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="form-section">
            <h4>Account Information</h4>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Account Created</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($user_data['created_at']); ?>" readonly>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Last Updated</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($user_data['updated_at'] ?? 'Never'); ?>" readonly>
                </div>
            </div>
        </div>

        <div class="text-center">
            <button type="submit" name="update_user" class="btn btn-primary btn-lg">
                <i class="fas fa-save"></i> Update User
            </button>
            <a href="index.php?page=users" class="btn btn-secondary btn-lg">
                <i class="fas fa-times"></i> Cancel
            </a>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
