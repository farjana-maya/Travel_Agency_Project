<?php
// filepath: c:\xampp\htdocs\WEB-64\2-07-25\Travel_Agency_Project\admin\pages\view_package.php

// Remove session_start() as session is already started in index.php
if (!isset($_SESSION['user_session']) || !in_array($_SESSION['user_type'], ['admin', 'manager', 'moderator'])) {
    header("Location: ../login.php");
    exit();
}

// Database connection using PDO like the rest of the system
require_once '../class.user.php';
$USER = new USER();

// Get package ID from URL - handle base64 encoded ID from packages.php
$package_id = null;
if (isset($_GET['id'])) {
    $id_param = $_GET['id'];
    // Check if it's base64 encoded (from packages.php)
    if (preg_match('/^[A-Za-z0-9+\/=]+$/', $id_param)) {
        $package_id = intval(base64_decode(urldecode($id_param)));
    } else {
        $package_id = intval($id_param);
    }
}

if (!$package_id || !is_numeric($package_id)) {
    die("Invalid package ID.");
}

// Fetch package data
$stmt = $USER->runQuery("SELECT * FROM packages WHERE id = ?");
$stmt->execute([$package_id]);
$package = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$package) {
    die("Package not found.");
}

// Fetch location name
$location_name = 'N/A';
if (!empty($package['location_id'])) {
    $loc_stmt = $USER->runQuery("SELECT name FROM locations WHERE id = ?");
    $loc_stmt->execute([$package['location_id']]);
    $location_name = $loc_stmt->fetchColumn() ?: 'N/A';
}

// Fetch related bookings count
$booking_count = 0;
$booking_stmt = $USER->runQuery("SELECT COUNT(*) as count FROM bookings WHERE package_id = ?");
$booking_stmt->execute([$package_id]);
$booking_result = $booking_stmt->fetch(PDO::FETCH_ASSOC);
$booking_count = $booking_result['count'];

// Calculate total revenue from this package
$total_revenue = 0;
$revenue_stmt = $USER->runQuery("SELECT SUM(total_amount) as revenue FROM bookings WHERE package_id = ? AND status = 'confirmed'");
$revenue_stmt->execute([$package_id]);
$revenue_result = $revenue_stmt->fetch(PDO::FETCH_ASSOC);
$total_revenue = $revenue_result['revenue'] ?: 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Package - <?= htmlspecialchars($package['title']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2563eb;
            --secondary-color: #64748b;
            --success-color: #10b981;
            --danger-color: #ef4444;
            --warning-color: #f59e0b;
            --info-color: #06b6d4;
            --light-bg: #f8fafc;
            --border-color: #e2e8f0;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .view-container {
            max-width: 1000px;
            margin: 2rem auto;
            padding: 2rem;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: var(--shadow-lg);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .view-header {
            text-align: center;
            margin-bottom: 2rem;
            padding: 2rem;
            background: linear-gradient(135deg, var(--primary-color), #1d4ed8);
            border-radius: 15px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .view-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="50" cy="10" r="0.5" fill="rgba(255,255,255,0.05)"/><circle cx="10" cy="60" r="0.5" fill="rgba(255,255,255,0.05)"/><circle cx="90" cy="40" r="0.5" fill="rgba(255,255,255,0.05)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }

        .view-header h1 {
            margin: 0;
            font-size: 2.5rem;
            font-weight: 700;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 1;
        }

        .package-image-container {
            position: relative;
            overflow: hidden;
            border-radius: 15px;
            box-shadow: var(--shadow-lg);
            margin-bottom: 2rem;
        }

        .package-main-image {
            width: 100%;
            height: 400px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .package-main-image:hover {
            transform: scale(1.05);
        }

        .info-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow);
            border-left: 5px solid var(--primary-color);
            transition: transform 0.3s ease;
        }

        .info-card:hover {
            transform: translateY(-5px);
        }

        .info-section {
            background: var(--light-bg);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            border: 2px solid var(--border-color);
        }

        .info-section h4 {
            color: var(--primary-color);
            margin-bottom: 1rem;
            font-weight: 600;
            border-bottom: 2px solid var(--primary-color);
            padding-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .info-item {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
            padding: 0.75rem;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .info-label {
            font-weight: 600;
            color: var(--secondary-color);
            min-width: 150px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .info-value {
            color: #374151;
            font-weight: 500;
        }

        .stats-card {
            background: linear-gradient(135deg, var(--success-color), #059669);
            color: white;
            border-radius: 15px;
            padding: 1.5rem;
            text-align: center;
            box-shadow: var(--shadow);
        }

        .stats-number {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .stats-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .btn-custom {
            padding: 0.75rem 2rem;
            border-radius: 25px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            border: none;
            position: relative;
            overflow: hidden;
        }

        .btn-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-custom:hover::before {
            left: 100%;
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary-color), #1d4ed8);
            color: white;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(37, 99, 235, 0.4);
        }

        .btn-secondary-custom {
            background: linear-gradient(135deg, var(--secondary-color), #475569);
            color: white;
        }

        .btn-secondary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(100, 116, 139, 0.4);
        }

        .description-box {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            border-left: 4px solid var(--info-color);
            margin-top: 1rem;
        }

        .badge-custom {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.8rem;
        }

        .badge-success-custom {
            background: linear-gradient(135deg, var(--success-color), #059669);
            color: white;
        }

        .badge-info-custom {
            background: linear-gradient(135deg, var(--info-color), #0891b2);
            color: white;
        }

        .badge-warning-custom {
            background: linear-gradient(135deg, var(--warning-color), #d97706);
            color: white;
        }

        .price-display {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--success-color);
        }

        .duration-display {
            font-size: 1.2rem;
            color: var(--primary-color);
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .view-container {
                margin: 1rem;
                padding: 1rem;
            }

            .view-header h1 {
                font-size: 1.8rem;
            }

            .package-main-image {
                height: 250px;
            }

            .info-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }

            .info-label {
                min-width: auto;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="view-container">
            <div class="view-header">
                <h1><i class="fas fa-eye me-2"></i><?= htmlspecialchars($package['title']) ?></h1>
                <p class="mb-0 mt-2">Package Details & Information</p>
            </div>

            <!-- Package Image -->
            <div class="package-image-container">
                <?php if ($package['image']): ?>
                    <img src="uploads/<?= htmlspecialchars($package['image']) ?>"
                         alt="<?= htmlspecialchars($package['title']) ?>"
                         class="package-main-image">
                <?php else: ?>
                    <div class="package-main-image d-flex align-items-center justify-content-center bg-light">
                        <div class="text-center text-muted">
                            <i class="fas fa-image fa-4x mb-3"></i>
                            <h4>No Image Available</h4>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Quick Stats -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="stats-card">
                        <div class="stats-number">
                            <i class="fas fa-shopping-cart me-2"></i><?= $booking_count ?>
                        </div>
                        <div class="stats-label">Total Bookings</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stats-card">
                        <div class="stats-number">
                            <i class="fas fa-dollar-sign me-2"></i><?= number_format($total_revenue, 2) ?>
                        </div>
                        <div class="stats-label">Total Revenue</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stats-card">
                        <div class="stats-number">
                            <i class="fas fa-star me-2"></i><?= htmlspecialchars($package['package_type']) ?>
                        </div>
                        <div class="stats-label">Package Type</div>
                    </div>
                </div>
            </div>

            <!-- Package Information -->
            <div class="info-card">
                <h3><i class="fas fa-info-circle me-2"></i>Package Information</h3>

                <div class="info-section">
                    <h4><i class="fas fa-tag me-2"></i>Basic Details</h4>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">
                                    <i class="fas fa-hashtag me-1"></i>Package ID:
                                </span>
                                <span class="info-value">#<?= htmlspecialchars($package['id']) ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">
                                    <i class="fas fa-heading me-1"></i>Title:
                                </span>
                                <span class="info-value"><?= htmlspecialchars($package['title']) ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">
                                    <i class="fas fa-cube me-1"></i>Type:
                                </span>
                                <span class="info-value">
                                    <span class="badge badge-custom badge-info-custom">
                                        <?= htmlspecialchars($package['package_type']) ?>
                                    </span>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">
                                    <i class="fas fa-map-marker-alt me-1"></i>Location:
                                </span>
                                <span class="info-value">
                                    <span class="badge badge-custom badge-success-custom">
                                        <?= htmlspecialchars($location_name) ?>
                                    </span>
                                </span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">
                                    <i class="fas fa-clock me-1"></i>Duration:
                                </span>
                                <span class="info-value duration-display">
                                    <?= htmlspecialchars($package['duration']) ?> days
                                </span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">
                                    <i class="fas fa-dollar-sign me-1"></i>Price:
                                </span>
                                <span class="info-value price-display">
                                    $<?= number_format($package['price'], 2) ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="info-section">
                    <h4><i class="fas fa-align-left me-2"></i>Description</h4>
                    <div class="description-box">
                        <?= nl2br(htmlspecialchars($package['description'])) ?>
                    </div>
                </div>

                <div class="info-section">
                    <h4><i class="fas fa-chart-bar me-2"></i>Statistics</h4>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">
                                    <i class="fas fa-calendar-check me-1"></i>Created Date:
                                </span>
                                <span class="info-value">
                                    <?= date('M d, Y H:i', strtotime($package['created_at'])) ?>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">
                                    <i class="fas fa-calendar-alt me-1"></i>Last Updated:
                                </span>
                                <span class="info-value">
                                    <?= date('M d, Y H:i', strtotime($package['updated_at'] ?? $package['created_at'])) ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="text-center">
                <a href="index.php?page=edit_package&id=<?= urlencode(base64_encode($package['id'])) ?>"
                   class="btn btn-custom btn-primary-custom me-3">
                    <i class="fas fa-edit me-2"></i>Edit Package
                </a>
                <a href="index.php?page=packages" class="btn btn-custom btn-secondary-custom me-3">
                    <i class="fas fa-arrow-left me-2"></i>Back to Packages
                </a>
                <button onclick="window.print()" class="btn btn-custom" style="background: linear-gradient(135deg, var(--info-color), #0891b2); color: white;">
                    <i class="fas fa-print me-2"></i>Print Details
                </button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add some interactive features
        document.addEventListener('DOMContentLoaded', function() {
            // Add fade-in animation
            const container = document.querySelector('.view-container');
            container.style.opacity = '0';
            container.style.transform = 'translateY(20px)';

            setTimeout(() => {
                container.style.transition = 'all 0.5s ease';
                container.style.opacity = '1';
                container.style.transform = 'translateY(0)';
            }, 100);

            // Add hover effects to stats cards
            const statsCards = document.querySelectorAll('.stats-card');
            statsCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px) scale(1.05)';
                });

                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                });
            });
        });
    </script>
</body>
</html>
