<?php
require_once('../config/class.user.php');
$user = new USER();

include('../includes/header.php');

// Check if user is logged in
if (!isset($_SESSION['user_session'])) {
    echo "<div class='container mt-5'><div class='alert alert-warning'>You must <a href='../sign_in.php'>sign in</a> to view your profile.</div></div>";
    include('../includes/footer.php');
    exit;
}

// Fetch user details using the existing getUser method
$userDetails = $user->getUser();

// Fetch user's bookings
$stmt = $user->runQuery("SELECT b.*, p.title AS package_title, p.image AS package_image 
    FROM bookings b 
    JOIN packages p ON b.package_id = p.id 
    WHERE b.user_id = :uid 
    ORDER BY b.booking_date DESC");
$stmt->execute([':uid' => $_SESSION['user_session']]);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile | TravelGo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #055570;
            --secondary-color: #066a85;
            --accent-color: #fbbf24;
            --white: #ffffff;
            --gray-50: #f8fafc;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-500: #64748b;
            --gray-700: #334155;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --shadow-lg: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--gray-50);
            color: var(--gray-700);
        }

        .hero-section {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: var(--white);
            padding: 4rem 0 2rem;
            margin-bottom: 3rem;
        }

        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .profile-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        .profile-card {
            background: var(--white);
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--gray-200);
        }

        .profile-header {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid var(--gray-200);
        }

        .profile-avatar {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 2rem;
            font-weight: 700;
        }

        .profile-info h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 0.25rem;
        }

        .profile-info p {
            color: var(--gray-500);
            margin: 0;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .info-icon {
            width: 40px;
            height: 40px;
            background: var(--gray-100);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-color);
        }

        .info-content h6 {
            font-weight: 600;
            color: var(--gray-700);
            margin-bottom: 0.25rem;
            font-size: 0.875rem;
        }

        .info-content p {
            margin: 0;
            color: var(--gray-500);
            font-size: 0.875rem;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.75rem;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .booking-card {
            background: var(--white);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);
            border: 1px solid var(--gray-200);
            transition: all 0.3s ease;
        }

        .booking-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .booking-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .booking-image {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            object-fit: cover;
        }

        .booking-title {
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 0.25rem;
        }

        .booking-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }

        .detail-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
        }

        .detail-item i {
            color: var(--primary-color);
            width: 16px;
        }

        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-pending {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning-color);
        }

        .status-confirmed {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success-color);
        }

        .status-cancelled {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger-color);
        }

        .status-active {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success-color);
        }

        .btn-signout {
            background: linear-gradient(135deg, var(--danger-color), #dc2626);
            border: none;
            color: var(--white);
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-signout:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
            color: var(--white);
        }

        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: var(--gray-500);
        }

        .empty-state i {
            font-size: 3rem;
            color: var(--gray-300);
            margin-bottom: 1rem;
        }

        @media (max-width: 768px) {
            .hero-section {
                padding: 2rem 0 1rem;
            }
            
            .hero-title {
                font-size: 2rem;
            }
            
            .profile-header {
                flex-direction: column;
                text-align: center;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .booking-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <div class="hero-section">
        <div class="container text-center">
            <h1 class="hero-title">My Profile</h1>
            <p>Manage your account and view your travel history</p>
        </div>
    </div>

    <div class="profile-container">
        <?php if ($userDetails): ?>
            <div class="profile-card">
                <div class="profile-header">
                    <div class="profile-avatar">
                        <?= strtoupper(substr($userDetails['f_name'], 0, 1) . substr($userDetails['l_name'], 0, 1)) ?>
                    </div>
                    <div class="profile-info">
                        <h3><?= htmlspecialchars($userDetails['f_name'] . ' ' . $userDetails['l_name']) ?></h3>
                        <p>@<?= htmlspecialchars($userDetails['user_name']) ?></p>
                    </div>
                    <div class="ms-auto">
                        <a href="../sign_out.php" class="btn-signout">
                            <i class="fas fa-sign-out-alt"></i>
                            Sign Out
                        </a>
                    </div>
                </div>

                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="info-content">
                            <h6>Email Address</h6>
                            <p><?= htmlspecialchars($userDetails['user_email']) ?></p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="info-content">
                            <h6>Contact Number</h6>
                            <p><?= htmlspecialchars($userDetails['contact']) ?></p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-venus-mars"></i>
                        </div>
                        <div class="info-content">
                            <h6>Gender</h6>
                            <p><?= htmlspecialchars(ucfirst($userDetails['gender'])) ?></p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="info-content">
                            <h6>Account Status</h6>
                            <p>
                                <?php 
                                $status = $userDetails['status'] ?? 0;
                                if ($status == 1 || $status == 'active'): 
                                ?>
                                    <span class="status-badge status-active">Active</span>
                                <?php else: ?>
                                    <span class="status-badge status-pending">Inactive</span>
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="profile-card">
                <h2 class="section-title">
                    <i class="fas fa-suitcase-rolling"></i>
                    My Bookings
                </h2>

                <?php if ($bookings && count($bookings) > 0): ?>
                    <?php foreach ($bookings as $booking): ?>
                        <div class="booking-card">
                            <div class="booking-header">
                                <img src="../admin/pages/uploads/<?= htmlspecialchars($booking['package_image']) ?>" 
                                     alt="<?= htmlspecialchars($booking['package_title']) ?>" 
                                     class="booking-image">
                                <div class="flex-grow-1">
                                    <h5 class="booking-title"><?= htmlspecialchars($booking['package_title']) ?></h5>
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="status-badge status-<?= $booking['status'] ?>">
                                            <?= htmlspecialchars(ucfirst($booking['status'])) ?>
                                        </span>
                                        <span class="text-primary fw-bold">$<?= number_format($booking['price'], 2) ?></span>
                                    </div>
                                </div>
                            </div>

                            <div class="booking-details">
                                <div class="detail-item">
                                    <i class="fas fa-calendar"></i>
                                    <span><strong>Travel Date:</strong> <?= htmlspecialchars($booking['travel_date']) ?></span>
                                </div>
                                <div class="detail-item">
                                    <i class="fas fa-users"></i>
                                    <span><strong>Travelers:</strong> <?= htmlspecialchars($booking['travelers']) ?></span>
                                </div>
                                <div class="detail-item">
                                    <i class="fas fa-clock"></i>
                                    <span><strong>Booked On:</strong> <?= htmlspecialchars(date('M j, Y', strtotime($booking['booking_date']))) ?></span>
                                </div>
                                <?php if (!empty($booking['special_requests'])): ?>
                                <div class="detail-item">
                                    <i class="fas fa-comment"></i>
                                    <span><strong>Special Requests:</strong> <?= htmlspecialchars($booking['special_requests']) ?></span>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-suitcase"></i>
                        <h4>No Bookings Yet</h4>
                        <p>You haven't booked any packages yet. Start exploring our amazing travel packages!</p>
                        <a href="package.php" class="btn btn-primary mt-3">
                            <i class="fas fa-search me-2"></i>
                            Browse Packages
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="profile-card">
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    User details not found.
                </div>
            </div>
        <?php endif; ?>
    </div>

    <?php include('../includes/footer.php'); ?>
</body>
</html>