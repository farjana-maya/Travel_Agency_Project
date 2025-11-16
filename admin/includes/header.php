<?php
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

date_default_timezone_set('Asia/Dhaka');
require_once dirname(__DIR__) . '/class.user.php';

$user = new USER();

$userName = 'Admin';
$userType = 'admin';

if (isset($_SESSION['user_session'])) {
    $stmt = $user->runQuery("SELECT user_name, user_type FROM users WHERE id = :uid");
    $stmt->execute([':uid' => $_SESSION['user_session']]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        $userName = htmlspecialchars($row['user_name']);
        $userType = htmlspecialchars($row['user_type']);
    }
}

// Notification logic for admin
$notifCount = 0;
$notifList = [];
try {
    $stmtNotif = $user->runQuery("SELECT * FROM notifications WHERE is_read = 0 ORDER BY created_at DESC LIMIT 5");
    $stmtNotif->execute();
    $notifList = $stmtNotif->fetchAll(PDO::FETCH_ASSOC);
    $notifCount = count($notifList);
} catch (Exception $e) {
    // handle error if needed
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="google" content="notranslate">
    <title>Admin Panel - Travel Agency</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
            margin: 0;
        }

        .navbar {
            background: linear-gradient(135deg, var(--primary-color), #1e40af);
            box-shadow: var(--shadow-lg);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 2.5rem;
            color: white !important;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand:hover {
            color: #e5e7eb !important;
        }

        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #f8fafc 0%, #e5e7eb 100%);
            border-right: 1px solid var(--border-color);
            box-shadow: 2px 0 4px rgba(0, 0, 0, 0.05);
            position: relative;
            display: block;
            visibility: visible;
            opacity: 1;
        }

        .sidebar .nav-link {
            color: var(--secondary-color);
            padding: 12px 20px;
            margin: 4px 12px;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: linear-gradient(135deg, var(--primary-color), #1e40af);
            color: white !important;
            transform: translateX(4px);
            box-shadow: 0 4px 8px rgba(30, 58, 138, 0.3);
        }

        .sidebar .nav-link i {
            width: 20px;
            margin-right: 8px;
        }

        .content-area {
            padding: 30px;
            background: var(--light-bg);
        }

        .dropdown-menu-notif {
            min-width: 350px;
            max-width: 400px;
            border: none;
            box-shadow: var(--shadow-lg);
            border-radius: 12px;
            max-height: 400px;
            overflow-y: auto;
        }

        .notif-message {
            font-size: 13px;
            padding: 6px 0;
            line-height: 1.3;
            max-height: 50px;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            word-break: break-word;
        }

        .badge {
            font-size: 0.75rem;
            padding: 4px 8px;
            border-radius: 12px;
        }

        .form-control {
            border-radius: 8px;
            border: 2px solid var(--border-color);
            transition: border-color 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(30, 58, 138, 0.25);
        }

        .btn-outline-light {
            border-color: rgba(255, 255, 255, 0.5);
            color: white;
        }

        .btn-outline-light:hover {
            background-color: rgba(255, 255, 255, 0.1);
            border-color: white;
        }

        .dropdown-item {
            padding: 10px 20px;
            transition: background-color 0.3s ease;
        }

        .dropdown-item:hover {
            background-color: var(--light-bg);
        }

        .rounded-circle {
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        @media (max-width: 991.98px) {
            .sidebar {
                display: none !important;
            }

            .content-area {
                padding: 20px 15px;
                width: 100% !important;
            }

            .navbar-toggler {
                border: none;
            }
        }

        @media (min-width: 992px) {
            .row {
                display: flex !important;
                flex-wrap: nowrap !important;
            }

            .sidebar {
                flex: 0 0 16.6667% !important;
                max-width: 16.6667% !important;
                display: block !important;
                visibility: visible !important;
                opacity: 1 !important;
                position: relative !important;
            }

            .content-area {
                flex: 0 0 83.3333% !important;
                max-width: 83.3333% !important;
                margin-left: 0 !important;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation" onclick="toggleSidebar()">
                <span class="navbar-toggler-icon"></span>
            </button>
            <a class="navbar-brand d-lg-none" href="index.php">
                <i class="fas fa-cogs me-2"></i><h1 class="d-inline mb-0">Admin Panel</h1>
            </a>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link navbar-brand d-none d-lg-block" href="index.php">
                            <i class="fas fa-cogs me-2"></i><h1 class="d-inline mb-0">Admin Panel</h1>
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown me-3">
                        <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" id="notifDropdown">
                            <i class="fas fa-bell fa-lg"></i>
                            <?php if ($notifCount > 0): ?>
                                <span class="badge bg-danger position-absolute top-0 start-100 translate-middle"><?= $notifCount ?></span>
                            <?php endif; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-notif" aria-labelledby="notifDropdown">
                            <li><h6 class="dropdown-header">
                                <i class="fas fa-bell me-2"></i>Notifications
                            </h6></li>
                            <?php if ($notifCount == 0): ?>
                                <li><span class="dropdown-item text-muted">No new notifications</span></li>
                            <?php else: ?>
                                <?php foreach ($notifList as $notif): ?>
                                    <li>
                                        <div class="dropdown-item notif-message">
                                            <div class="d-flex justify-content-between">
                                                <span><?= $notif['message'] ?></span>
                                                <small class="text-muted ms-2"><?= date('M d', strtotime($notif['created_at'])) ?></small>
                                            </div>
                                        </div>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            <li><a class="dropdown-item text-center btn btn-primary w-100 py-2" href="index.php?page=message">
                                <i class="fas fa-eye me-1"></i>View All Notifications
                            </a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="assets/images/admin.jpg" alt="admin" width="35" height="35" class="rounded-circle me-2">
                            <span class="d-none d-md-inline"><?= $userType == 'admin' ? $userName : $userType ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="index.php?page=profile">
                                <i class="fas fa-user me-2"></i>Profile
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="logout.php">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
