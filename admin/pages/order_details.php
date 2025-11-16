<?php
// filepath: c:\xampp\htdocs\WEB-64\2-07-25\Travel_Agency_Project\admin\pages\order_details.php

// Remove session_start() as session is already started in index.php
if (!isset($_SESSION['user_session']) || !in_array($_SESSION['user_type'], ['admin', 'manager', 'moderator'])) {
    header("Location: ../login.php");
    exit();
}

require_once __DIR__ . '/../class.user.php';
$USER = new USER();

// Get order ID from URL
$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$order_id) {
    die("Invalid order ID.");
}

// Handle booking status update
if (isset($_POST['update_status']) && isset($_POST['status'])) {
    $status = $_POST['status'];

    $update_stmt = $USER->runQuery("UPDATE bookings SET status = ? WHERE id = ?");
    $update_stmt->execute([$status, $order_id]);

    header("Location: index.php?page=order_details&id=$order_id&updated=1");
    exit();
}

// Fetch booking details with user and package information
$query = "
    SELECT
        b.*,
        u.user_name,
        u.user_email,
        u.contact,
        p.title as package_title,
        p.description as package_description,
        p.price as package_price,
        p.duration as package_duration,
        p.image as package_image,
        l.name as location_name
    FROM bookings b
    LEFT JOIN users u ON b.user_id = u.id
    LEFT JOIN packages p ON b.package_id = p.id
    LEFT JOIN locations l ON p.location_id = l.id
    WHERE b.id = ?
";

$stmt = $USER->runQuery($query);
$stmt->execute([$order_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    die("Booking not found.");
}

// No logs table assumed; skip for now
$logs = [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Details - #<?= $order_id ?> - Admin Panel</title>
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

        .order-details-container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 2rem;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: var(--shadow-lg);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .page-header {
            text-align: center;
            margin-bottom: 2rem;
            padding: 2rem;
            background: linear-gradient(135deg, var(--primary-color), #1d4ed8);
            border-radius: 15px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .page-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="50" cy="10" r="0.5" fill="rgba(255,255,255,0.05)"/><circle cx="10" cy="60" r="0.5" fill="rgba(255,255,255,0.05)"/><circle cx="90" cy="40" r="0.5" fill="rgba(255,255,255,0.05)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }

        .page-header h1 {
            margin: 0;
            font-size: 2.5rem;
            font-weight: 700;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 1;
        }

        .status-badge {
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            display: inline-block;
            margin-top: 1rem;
        }

        .status-pending {
            background: linear-gradient(135deg, var(--warning-color), #d97706);
            color: white;
        }

        .status-confirmed {
            background: linear-gradient(135deg, var(--success-color), #059669);
            color: white;
        }

        .status-cancelled {
            background: linear-gradient(135deg, var(--danger-color), #dc2626);
            color: white;
        }

        .status-processing {
            background: linear-gradient(135deg, var(--info-color), #0891b2);
            color: white;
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

        .package-image-container {
            position: relative;
            overflow: hidden;
            border-radius: 15px;
            box-shadow: var(--shadow-lg);
            margin-bottom: 2rem;
        }

        .package-image {
            width: 100%;
            height: 300px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .package-image:hover {
            transform: scale(1.05);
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

        .btn-success-custom {
            background: linear-gradient(135deg, var(--success-color), #059669);
            color: white;
        }

        .btn-success-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(16, 185, 129, 0.4);
        }

        .logs-section {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow);
        }

        .log-item {
            padding: 1rem;
            border-left: 4px solid var(--info-color);
            background: var(--light-bg);
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .log-item:last-child {
            margin-bottom: 0;
        }

        .log-time {
            color: var(--secondary-color);
            font-size: 0.8rem;
        }

        .price-display {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--success-color);
        }

        .total-amount {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-color);
        }

        @media (max-width: 768px) {
            .order-details-container {
                margin: 1rem;
                padding: 1rem;
            }

            .page-header h1 {
                font-size: 1.8rem;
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
        <div class="order-details-container">
            <div class="page-header">
                <h1><i class="fas fa-receipt me-2"></i>Booking Details</h1>
                <p class="mb-0 mt-2">Booking #<?= htmlspecialchars($order['id']) ?></p>
                <span class="status-badge status-<?= strtolower($order['status']) ?>">
                    <?= htmlspecialchars(ucfirst($order['status'])) ?>
                </span>
            </div>

            <?php if (isset($_GET['updated'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>Booking status updated successfully!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Booking Summary -->
            <div class="info-card">
                <h3><i class="fas fa-info-circle me-2"></i>Booking Summary</h3>

                <div class="info-section">
                    <h4><i class="fas fa-hashtag me-2"></i>Booking Information</h4>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">
                                    <i class="fas fa-hashtag me-1"></i>Booking ID:
                                </span>
                                <span class="info-value">#<?= htmlspecialchars($order['id']) ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">
                                    <i class="fas fa-calendar me-1"></i>Booking Date:
                                </span>
                                <span class="info-value">
                                    <?= date('M d, Y H:i', strtotime($order['booking_date'])) ?>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">
                                    <i class="fas fa-dollar-sign me-1"></i>Total Amount:
                                </span>
                                <span class="info-value total-amount">
                                    $<?= number_format($order['price'], 2) ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Customer Information -->
            <div class="info-card">
                <h3><i class="fas fa-user me-2"></i>Customer Information</h3>

                <div class="info-section">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">
                                    <i class="fas fa-user me-1"></i>Name:
                                </span>
                                <span class="info-value"><?= htmlspecialchars($order['user_name']) ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">
                                    <i class="fas fa-envelope me-1"></i>Email:
                                </span>
                                <span class="info-value">
                                    <a href="mailto:<?= htmlspecialchars($order['user_email']) ?>">
                                        <?= htmlspecialchars($order['user_email']) ?>
                                    </a>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">
                                    <i class="fas fa-phone me-1"></i>Phone:
                                </span>
                                <span class="info-value">
                                    <a href="tel:<?= htmlspecialchars($order['contact']) ?>">
                                        <?= htmlspecialchars($order['contact']) ?>
                                    </a>
                                </span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">
                                    <i class="fas fa-map-marker-alt me-1"></i>Address:
                                </span>
                                <span class="info-value">
                                    <?= nl2br(htmlspecialchars($order['user_address'] ?? 'N/A')) ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Package Information -->
            <div class="info-card">
                <h3><i class="fas fa-box me-2"></i>Package Information</h3>

                <!-- Package Image -->
                <?php if ($order['package_image']): ?>
                    <div class="package-image-container">
                        <img src="../uploads/<?= htmlspecialchars($order['package_image']) ?>"
                             alt="<?= htmlspecialchars($order['package_title']) ?>"
                             class="package-image">
                    </div>
                <?php endif; ?>

                <div class="info-section">
                    <h4><i class="fas fa-tag me-2"></i>Package Details</h4>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">
                                    <i class="fas fa-heading me-1"></i>Title:
                                </span>
                                <span class="info-value"><?= htmlspecialchars($order['package_title']) ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">
                                    <i class="fas fa-map-marker-alt me-1"></i>Location:
                                </span>
                                <span class="info-value">
                                    <span class="badge bg-info">
                                        <?= htmlspecialchars($order['location_name'] ?? 'N/A') ?>
                                    </span>
                                </span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">
                                    <i class="fas fa-clock me-1"></i>Duration:
                                </span>
                                <span class="info-value">
                                    <?= htmlspecialchars($order['package_duration'] ?? 'N/A') ?> days
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">
                                    <i class="fas fa-dollar-sign me-1"></i>Package Price:
                                </span>
                                <span class="info-value price-display">
                                    $<?= number_format($order['package_price'] ?? $order['price'], 2) ?>
                                </span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">
                                    <i class="fas fa-users me-1"></i>Travelers:
                                </span>
                                <span class="info-value">
                                    <?= htmlspecialchars($order['travelers'] ?? 1) ?> person(s)
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="info-section">
                    <h4><i class="fas fa-align-left me-2"></i>Description</h4>
                    <div class="description-box">
                        <?= nl2br(htmlspecialchars($order['package_description'] ?? '')) ?>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="text-center">
                <button class="btn btn-custom btn-success-custom me-3" onclick="updateStatus()">
                    <i class="fas fa-edit me-2"></i>Update Status
                </button>
                <a href="index.php?page=orders" class="btn btn-custom btn-secondary-custom me-3">
                    <i class="fas fa-arrow-left me-2"></i>Back to Bookings
                </a>
                <button onclick="window.print()" class="btn btn-custom" style="background: linear-gradient(135deg, var(--info-color), #0891b2); color: white;">
                    <i class="fas fa-print me-2"></i>Print Details
                </button>
            </div>
        </div>
    </div>

    <!-- Status Update Modal -->
    <div class="modal fade" id="statusModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Update Booking Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="statusSelect" class="form-label">Select New Status</label>
                            <select class="form-select" name="status" id="statusSelect" required>
                                <option value="pending" <?= $order['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="processing" <?= $order['status'] == 'processing' ? 'selected' : '' ?>>Processing</option>
                                <option value="confirmed" <?= $order['status'] == 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
                                <option value="cancelled" <?= $order['status'] == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="update_status" class="btn btn-primary">Update Status</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function updateStatus() {
            new bootstrap.Modal(document.getElementById('statusModal')).show();
        }

        // Add fade-in animation
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.querySelector('.order-details-container');
            container.style.opacity = '0';
            container.style.transform = 'translateY(20px)';

            setTimeout(() => {
                container.style.transition = 'all 0.5s ease';
                container.style.opacity = '1';
                container.style.transform = 'translateY(0)';
            }, 100);
        });
    </script>
</body>
</html>
