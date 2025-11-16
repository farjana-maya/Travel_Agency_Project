<?php
require_once __DIR__ . '/../class.user.php';
$user = new USER();

if (!isset($_SESSION['user_session'])) {
    header('location: login.php');
    exit;
}

// Enable full error reporting (remove in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Handle Add User Form Submission
if (isset($_POST['add_user'])) {
    $user_name  = trim($_POST['user_name']);
    $f_name     = trim($_POST['f_name']);
    $l_name     = trim($_POST['l_name']);
    $contact    = trim($_POST['contact']);
    $gender     = $_POST['gender'];
    $user_email = trim($_POST['user_email']);
    $user_pass  = trim($_POST['user_pass']);
    $user_type  = $_POST['user_type'];
    $created_at = date('Y-m-d H:i:s');
    $hashed_password = password_hash($user_pass, PASSWORD_DEFAULT);

    try {
        $check = $user->runQuery("SELECT id FROM users WHERE user_email = ?");
        $check->execute([$user_email]);

        if ($check->rowCount() > 0) {
            $error = "User email already exists.";
        } else {
            $stmt = $user->runQuery("INSERT INTO users (user_name, f_name, l_name, contact, created_at, user_email, user_pass, gender, user_type, status, is_active, is_online) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'active', 1, 0)");
            $stmt->execute([$user_name, $f_name, $l_name, $contact, $created_at, $user_email, $hashed_password, $gender, $user_type]);

            // Send email with credentials (optional)
            $subject = "Your login credentials";
            $message = "Hello {$user_name},<br><br>Your account has been created.<br>Email: {$user_email}<br>Password: {$user_pass}<br><br>You can now log in.";
            $user->sendMail($user_email, $message, $subject);

            $success = "New user added and email sent.";
        }
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Delete user
$currentAdminId = $_SESSION['user_session'];
if (isset($_GET['delete_user'])) {
    $userId = intval($_GET['delete_user']);
    if ($userId !== $currentAdminId) {
        if ($user->deleteUser($userId)) {
            $success = "User deleted successfully.";
        } else {
            $error = "Failed to delete user.";
        }
        echo "<script>window.location.href='index.php?page=users';</script>";
        exit;
    } else {
        $error = "You cannot delete your own account.";
        echo "<script>window.location.href='index.php?page=users';</script>";
        exit;
    }
}

// Fetch all users except current admin
$stmt = $user->runQuery("SELECT * FROM users WHERE id != :id ORDER BY id DESC");
$stmt->execute([':id' => $currentAdminId]);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #1e3a8a;
            --secondary-color: #374151;
            --success-color: #065f46;
            --danger-color: #991b1b;
            --warning-color: #92400e;
            --info-color: #0f766e;
            --light-bg: #f9fafb;
            --border-color: #d1d5db;
            --shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        .users-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .page-header {
            background: linear-gradient(135deg, var(--primary-color), #1e40af);
            color: white;
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
            box-shadow: var(--shadow-lg);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .page-header h1 {
            margin: 0;
            font-size: 2rem;
            font-weight: 700;
        }

        .add-user-btn {
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .add-user-btn:hover {
            background: white;
            color: var(--primary-color);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .add-user-section {
            background: white;
            border-radius: 15px;
            padding: 1rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow);
            transform: scaleY(0);
            transform-origin: top;
            opacity: 0;
            transition: all 0.5s ease-out;
            max-height: 0;
            overflow: hidden;
            width: 100%;
            box-sizing: border-box;
        }

        .add-user-section.show {
            transform: scaleY(1);
            opacity: 1;
            max-height: 1200px;
            overflow-y: auto;
        }

        .add-user-form {
            background: var(--light-bg);
            border-radius: 12px;
            padding: 1rem;
            border: 1px solid var(--border-color);
            max-width: 100%;
            overflow-x: auto;
            box-sizing: border-box;
        }

        .form-title {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 1rem;
            font-size: 1.25rem;
            text-align: center;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--border-color);
        }

        .form-group {
            margin-bottom: 1rem;
            position: relative;
        }

        .form-label {
            display: block;
            color: var(--secondary-color);
            font-size: 0.875rem;
            font-weight: 500;
            margin-bottom: 0.25rem;
        }

        .form-input-group {
            position: relative;
        }

        .form-input-group i {
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--secondary-color);
            z-index: 1;
            font-size: 1rem;
        }

        .form-input {
            border-radius: 12px;
            border: 2px solid var(--border-color);
            padding: 0.75rem 4.5rem 0.75rem 2.5rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
            min-height: 48px;
            width: 100%;
            box-sizing: border-box;
        }

        .form-input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(30, 58, 138, 0.15);
            transform: translateY(-1px);
            outline: none;
        }

        .password-toggle {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: var(--secondary-color);
            z-index: 1;
            transition: color 0.3s ease;
            background: none;
            border: none;
            font-size: 1rem;
            padding: 0;
            width: 1.5rem;
            height: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .password-toggle:hover {
            color: var(--primary-color);
        }

        .form-select {
            border-radius: 12px;
            border: 2px solid var(--border-color);
            padding: 0.75rem 1rem 0.75rem 2.5rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
            min-height: 48px;
            width: 100%;
            box-sizing: border-box;
            appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 0.75rem center;
            background-repeat: no-repeat;
            background-size: 1.5em 1.5em;
        }

        .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(30, 58, 138, 0.15);
            transform: translateY(-1px);
            outline: none;
        }

        .btn-submit {
            background: linear-gradient(135deg, var(--success-color), #059669);
            color: white;
            border: none;
            padding: 0.875rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            width: 100%;
            min-height: 48px;
            font-size: 1rem;
            cursor: pointer;
            box-shadow: var(--shadow);
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(6, 95, 70, 0.3);
            background: linear-gradient(135deg, #059669, #047857);
        }

        .users-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .user-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
            border: 1px solid var(--border-color);
        }

        .user-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .user-header {
            background: linear-gradient(135deg, var(--primary-color), #1e40af);
            color: white;
            padding: 1.5rem;
            text-align: center;
        }

        .user-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin: 0 auto 1rem;
            font-weight: 700;
        }

        .user-name {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .user-role {
            font-size: 0.85rem;
            opacity: 0.9;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .user-content {
            padding: 1.5rem;
        }

        .user-info {
            margin-bottom: 1rem;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid var(--border-color);
        }

        .info-label {
            font-weight: 600;
            color: var(--secondary-color);
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-value {
            color: var(--primary-color);
            font-weight: 500;
        }

        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-active {
            background: linear-gradient(135deg, var(--success-color), #059669);
            color: white;
        }

        .status-inactive {
            background: linear-gradient(135deg, var(--danger-color), #dc2626);
            color: white;
        }

        .user-actions {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .btn-action {
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            border: none;
            flex: 1;
            min-width: 80px;
        }

        .btn-edit {
            background: linear-gradient(135deg, var(--warning-color), #d97706);
            color: white;
        }

        .btn-block {
            background: linear-gradient(135deg, var(--danger-color), #dc2626);
            color: white;
        }

        .btn-unblock {
            background: linear-gradient(135deg, var(--success-color), #059669);
            color: white;
        }

        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .search-filters {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow);
        }

        .search-input {
            border-radius: 25px;
            padding: 0.75rem 1.5rem;
            border: 2px solid var(--border-color);
            font-size: 0.9rem;
        }

        .search-input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(30, 58, 138, 0.25);
        }

        .filter-select {
            border-radius: 10px;
            border: 2px solid var(--border-color);
            padding: 0.5rem 1rem;
        }

        .filter-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(30, 58, 138, 0.25);
        }

        .alert-custom {
            border-radius: 12px;
            border: none;
            padding: 1rem 1.5rem;
            box-shadow: var(--shadow);
        }

        .stats-bar {
            background: linear-gradient(135deg, var(--info-color), #0891b2);
            color: white;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            text-align: center;
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--secondary-color);
            background: white;
            border-radius: 15px;
            box-shadow: var(--shadow);
        }

        .empty-state i {
            font-size: 4rem;
            color: var(--border-color);
            margin-bottom: 1rem;
        }

        @media (max-width: 768px) {
            .page-header {
                flex-direction: column;
                text-align: center;
            }

            .users-grid {
                grid-template-columns: 1fr;
            }

            .user-actions {
                justify-content: center;
            }

            .add-user-form .text-end {
                text-align: center !important;
            }

            .form-input, .form-select, .btn-submit {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>

<div class="users-container">
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1>
                <i class="fas fa-users me-3"></i>Manage Users
            </h1>
            <p class="mb-0 opacity-75">Add, edit, and manage user accounts</p>
        </div>
        <button class="add-user-btn" onclick="toggleAddUserForm()">
            <i class="fas fa-plus me-2"></i>Add New User
        </button>
    </div>

    <!-- Stats Bar -->
    <div class="stats-bar">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h5 class="mb-0">
                    <i class="fas fa-chart-line me-2"></i>Total Users: <?php echo count($users); ?>
                </h5>
            </div>
            <div class="col-md-6 text-md-end">
                <small>Last updated: <?php echo date('M d, Y H:i'); ?></small>
            </div>
        </div>
    </div>

    <!-- Alerts -->
    <?php if (isset($error)): ?>
        <div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i><?php echo $error; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif (isset($success)): ?>
        <div class="alert alert-success alert-custom alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Add User Section -->
    <div class="add-user-section" id="addUserSection">
        <div class="add-user-form">
            <h5 class="form-title">
                <i class="fas fa-user-plus me-2"></i>Add New User
            </h5>
            <form method="post">
                <div class="form-group">
                    <label for="user_name" class="form-label">Username</label>
                    <div class="form-input-group">
                        <i class="fas fa-user"></i>
                        <input type="text" id="user_name" name="user_name" class="form-input" placeholder="Enter username" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="f_name" class="form-label">First Name</label>
                    <div class="form-input-group">
                        <i class="fas fa-user-circle"></i>
                        <input type="text" id="f_name" name="f_name" class="form-input" placeholder="Enter first name" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="l_name" class="form-label">Last Name</label>
                    <div class="form-input-group">
                        <i class="fas fa-user-circle"></i>
                        <input type="text" id="l_name" name="l_name" class="form-input" placeholder="Enter last name" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="user_email" class="form-label">Email Address</label>
                    <div class="form-input-group">
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="user_email" name="user_email" class="form-input" placeholder="Enter email address" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="contact" class="form-label">Contact Number</label>
                    <div class="form-input-group">
                        <i class="fas fa-phone"></i>
                        <input type="text" id="contact" name="contact" class="form-input" placeholder="Enter contact number" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="user_pass" class="form-label">Password</label>
                    <div class="form-input-group">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="user_pass" name="user_pass" class="form-input" placeholder="Enter password" required>
                        <button type="button" class="password-toggle" onclick="togglePassword()">
                            <i class="fas fa-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>
                <div class="form-group">
                    <label for="gender" class="form-label">Gender</label>
                    <div class="form-input-group">
                        <i class="fas fa-venus-mars"></i>
                        <select id="gender" name="gender" class="form-select" required>
                            <option value="">Select Gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label for="user_type" class="form-label">Role</label>
                    <div class="form-input-group">
                        <i class="fas fa-user-tag"></i>
                        <select id="user_type" name="user_type" class="form-select" required>
                            <option value="">Select Role</option>
                            <option value="admin">Admin</option>
                            <option value="manager">Manager</option>
                            <option value="moderator">Moderator</option>
                            <option value="user">User</option>
                        </select>
                    </div>
                </div>
                <div class="text-end">
                    <button type="submit" name="add_user" class="btn-submit">
                        <i class="fas fa-save me-2"></i>Add User
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="search-filters">
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-bold">
                    <i class="fas fa-search me-1"></i>Search Users
                </label>
                <input type="text" class="form-control search-input" id="searchInput" placeholder="Search by name, email, or username...">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold">
                    <i class="fas fa-filter me-1"></i>Filter by Role
                </label>
                <select class="form-select filter-select" id="roleFilter">
                    <option value="">All Roles</option>
                    <option value="admin">Admin</option>
                    <option value="manager">Manager</option>
                    <option value="moderator">Moderator</option>
                    <option value="user">User</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold">
                    <i class="fas fa-info-circle me-1"></i>Filter by Status
                </label>
                <select class="form-select filter-select" id="statusFilter">
                    <option value="">All Statuses</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-outline-secondary w-100" onclick="resetFilters()">
                    <i class="fas fa-undo me-1"></i>Reset
                </button>
            </div>
        </div>
    </div>

    <!-- Users Grid -->
    <div class="users-grid" id="usersContainer">
        <?php if (!empty($users)): ?>
            <?php foreach ($users as $u): ?>
                <div class="user-card" data-name="<?php echo htmlspecialchars(strtolower($u['user_name'] . ' ' . $u['f_name'] . ' ' . $u['l_name'])); ?>" data-email="<?php echo htmlspecialchars(strtolower($u['user_email'])); ?>" data-role="<?php echo $u['user_type']; ?>" data-status="<?php echo $u['status']; ?>">
                    <div class="user-header">
                        <div class="user-avatar">
                            <?php echo strtoupper(substr($u['f_name'], 0, 1) . substr($u['l_name'], 0, 1)); ?>
                        </div>
                        <div class="user-name"><?php echo htmlspecialchars($u['user_name']); ?></div>
                        <div class="user-role"><?php echo ucfirst($u['user_type']); ?></div>
                    </div>
                    <div class="user-content">
                        <div class="user-info">
                            <div class="info-item">
                                <span class="info-label">Full Name</span>
                                <span class="info-value"><?php echo htmlspecialchars($u['f_name'] . ' ' . $u['l_name']); ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Email</span>
                                <span class="info-value"><?php echo htmlspecialchars($u['user_email']); ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Contact</span>
                                <span class="info-value"><?php echo htmlspecialchars($u['contact']); ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Gender</span>
                                <span class="info-value"><?php echo ucfirst($u['gender']); ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Status</span>
                                <span class="status-badge status-<?php echo $u['status']; ?>">
                                    <?php echo ucfirst($u['status']); ?>
                                </span>
                            </div>
                        </div>
                        <div class="user-actions">
                            <a href="index.php?page=edit_user&id=<?php echo $u['id']; ?>" class="btn-action btn-edit" title="Edit User">
                                <i class="fas fa-edit me-1"></i>Edit
                            </a>
                            <a href="index.php?page=users&delete_user=<?php echo $u['id']; ?>"
                               class="btn-action btn-block"
                               title="Delete User"
                               onclick="return confirm('Are you sure to delete this user? This action cannot be undone.');">
                                <i class="fas fa-trash me-1"></i>Delete
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-users"></i>
                <h4>No Users Found</h4>
                <p class="mb-3">No users have been added yet.</p>
                <button class="btn btn-primary" onclick="toggleAddUserForm()">
                    <i class="fas fa-plus me-2"></i>Add Your First User
                </button>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Toggle Add User Form
    function toggleAddUserForm() {
        const section = document.getElementById('addUserSection');
        section.classList.toggle('show');
        if (section.classList.contains('show')) {
            section.scrollIntoView({ behavior: 'smooth' });
        }
    }

    // Password toggle functionality
    function togglePassword() {
        const passwordInput = document.getElementById('user_pass');
        const toggleIcon = document.getElementById('toggleIcon');
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye');
        }
    }

    // Search and Filter Functionality
    document.getElementById('searchInput').addEventListener('input', filterUsers);
    document.getElementById('roleFilter').addEventListener('change', filterUsers);
    document.getElementById('statusFilter').addEventListener('change', filterUsers);

    function filterUsers() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        const roleFilter = document.getElementById('roleFilter').value;
        const statusFilter = document.getElementById('statusFilter').value;
        const users = document.querySelectorAll('.user-card');

        users.forEach(user => {
            const name = user.dataset.name;
            const email = user.dataset.email;
            const role = user.dataset.role;
            const status = user.dataset.status;

            let show = true;

            // Search filter
            if (searchTerm && !name.includes(searchTerm) && !email.includes(searchTerm)) {
                show = false;
            }

            // Role filter
            if (roleFilter && role !== roleFilter) {
                show = false;
            }

            // Status filter
            if (statusFilter && status !== statusFilter) {
                show = false;
            }

            user.style.display = show ? 'block' : 'none';
        });
    }

    function resetFilters() {
        document.getElementById('searchInput').value = '';
        document.getElementById('roleFilter').value = '';
        document.getElementById('statusFilter').value = '';
        filterUsers();
    }

    // Add animation on page load
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.user-card');
        cards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            setTimeout(() => {
                card.style.transition = 'all 0.5s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 100);
        });
    });
</script>
</body>
</html>
