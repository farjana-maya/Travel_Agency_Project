<?php
require_once('../config/class.user.php');
$user = new USER();

include('../includes/header.php');

// ✅ Success message after booking
if (isset($_GET['booked']) && $_GET['booked'] == 1): ?>
    <div class="container mt-4">
        <div class="alert alert-success text-center">
            ✅ Thank you! Your booking was successful. We will contact you shortly.
        </div>
    </div>
<?php endif;

// Fetch package details if 'pid' is set...



// Fetch package details if 'pid' is set in the URL
$packageDetails = null;
if (isset($_GET['pid'])) {
    $pid = intval($_GET['pid']);
    $stmt = $user->runQuery("SELECT * FROM packages WHERE id = :pid");
    $stmt->execute([':pid' => $pid]);
    $packageDetails = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Function to display packages (unchanged)
function displayPackages($packages, $user) {
    if (count($packages) > 0) {
        $conversion_rate = 117; // 1 USD = 117 BDT

        foreach ($packages as $package) {
            // Get location details if location_id exists
            $location = [];
            if (!empty($package['location_id'])) {
                $stmt = $user->runQuery("SELECT * FROM locations WHERE id = :id");
                $stmt->bindParam(':id', $package['location_id'], PDO::PARAM_INT);
                $stmt->execute();
                $location = $stmt->fetch(PDO::FETCH_ASSOC);
            }

            $imagePath = "../admin/pages/uploads/" . (!empty($package['image']) ? $package['image'] : 'default.jpg');
            $price = (float)$package['price'];
            $price_bdt = $price * $conversion_rate;
            $duration = $package['duration'] ?? 'N/A';
            $availability = (int)($package['package_amnt'] ?? 10); // fallback

            $shortTitle = implode(' ', array_slice(explode(' ', $package['title']), 0, 10));
            if (count(explode(' ', $package['title'])) > 10) {
                $shortTitle .= '...';
            }

            $shortDesc = implode(' ', array_slice(explode(' ', $package['description']), 0, 10));
            if (count(explode(' ', $package['description'])) > 10) {
                $shortDesc .= '...';
            }

            // Availability badge
            if ($availability == 0) {
                $badge = '<span class="badge bg-danger">Unavailable</span>';
            } elseif ($availability < 5) {
                $badge = '<span class="badge bg-warning text-dark">Limited</span>';
            } else {
                $badge = '<span class="badge bg-success">Available</span>';
            }

            echo '
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="package-card h-100">
                    <img src="'.$imagePath.'" class="card-img-top" alt="'.htmlspecialchars($shortTitle).'">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="card-title mb-0">'.htmlspecialchars($package['title']).'</h5>
                            '.$badge.'
                        </div>
                        <p class="card-text">'.htmlspecialchars($shortDesc).'</p>
                        <div class="package-meta">
                            <div class="meta-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>'.(!empty($location) ? htmlspecialchars($location['name']) : 'Multiple Locations').'</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-clock"></i>
                                <span>'.$duration.'</span>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="price-tag">৳ '.number_format($price_bdt).'</span>
                            <a href="package.php?pid='.$package['id'].'" class="btn btn-primary btn-sm">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
            </div>';
        }
    } else {
        echo '<div class="col-12 text-center py-5">
                <div class="alert alert-info" role="alert">
                    <h4 class="alert-heading">No packages found</h4>
                    <p>We couldn\'t find any travel packages in this category. Please check back later.</p>
                </div>
              </div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel Packages | Travel Explorer</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #007bff;
            --secondary-color: #6c757d;
            --accent-color: #28a745;
            --success-color: #28a745;
            --dark-color: #343a40;
            --light-color: #f8f9fa;
            --bg-gradient-start: #ffffff;
            --bg-gradient-end: #f8f9fa;
            --text-color: #333;
            --border-color: rgba(0, 123, 255, 0.2);
            --text-muted: #6c757d;
            --card-bg: #ffffff;
            --shadow-sm: 0 2px 4px rgba(0,0,0,.075);
            --shadow-md: 0 4px 6px rgba(0,0,0,.1);
            --shadow-lg: 0 8px 15px rgba(0,0,0,.15);
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            color: var(--text-color);
            line-height: 1.7;
            background: linear-gradient(135deg, var(--bg-gradient-start) 0%, var(--bg-gradient-end) 100%);
            min-height: 100vh;
        }
        
        .section {
            padding: 80px 0;
        }
        
        .section-title {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 15px;
            position: relative;
            display: inline-block;
        }
        
        .section-title:after {
            content: '';
            position: absolute;
            width: 50%;
            height: 3px;
            background: var(--primary-color);
            bottom: -10px;
            left: 25%;
        }
        
        .section-subtitle {
            color: var(--text-muted);
            max-width: 700px;
            margin: 0 auto;
            font-size: 1.1rem;
        }
        
        .hero-section {
            position: relative;
            background: #f8f9fa;
        }
        
        .hero-section:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.4);
        }
        
        .hero-section .container {
            position: relative;
            z-index: 1;
        }
        
        .hero-section h1 {
            color: #fff;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }
        
        .hero-section .lead {
            color: #f8f9fa;
        }
        
        .hero-section .btn-primary {
            background: var(--primary-color);
            border-color: var(--primary-color);
            transition: all 0.3s ease;
        }
        
        .hero-section .btn-primary:hover {
            background: #0056b3;
            border-color: #0056b3;
            transform: translateY(-2px);
        }
        
        .hero-section .btn-outline-light {
            border-color: #fff;
            color: #fff;
            transition: all 0.3s ease;
        }
        
        .hero-section .btn-outline-light:hover {
            background: var(--primary-color);
            border-color: var(--primary-color);
            transform: translateY(-2px);
        }
        
        .package-card {
            border-radius: 20px;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
            height: 100%;
        }
        
        .package-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(0, 123, 255, 0.05), rgba(255, 255, 255, 0.1));
            opacity: 0;
            transition: opacity 0.4s ease;
            z-index: 0;
        }
        
        .package-card:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        
        .package-card:hover::before {
            opacity: 1;
        }
        
        .package-card .card-img-top {
            height: 220px;
            object-fit: cover;
            width: 100%;
            transition: all 0.4s ease;
            position: relative;
        }
        
        .package-card:hover .card-img-top {
            transform: scale(1.08);
            filter: brightness(1.1);
        }
        
        .package-card .card-img-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0,0,0,0.7));
            color: white;
            padding: 20px;
            transform: translateY(100%);
            transition: transform 0.4s ease;
        }
        
        .package-card:hover .card-img-overlay {
            transform: translateY(0);
        }
        
        .package-card .card-body {
            padding: 24px;
            position: relative;
            z-index: 1;
        }
        
        .package-card .card-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 12px;
            line-height: 1.2;
            letter-spacing: -0.025em;
        }
        
        .package-card .card-text {
            font-size: 0.95rem;
            color: var(--text-muted);
            margin-bottom: 18px;
            line-height: 1.6;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .package-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 18px;
        }
        
        .meta-item {
            display: flex;
            align-items: center;
            font-size: 0.9rem;
            color: #6b7280;
            font-style: italic;
        }
        
        .meta-item i {
            margin-right: 8px;
            color: var(--primary-color);
            font-size: 1rem;
            width: 16px;
        }
        
        .price-tag {
            font-weight: 800;
            color: var(--primary-color);
            font-size: 1.4rem;
            background: linear-gradient(135deg, var(--primary-color), #0056b3);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), #0056b3);
            border: none;
            border-radius: 12px;
            padding: 10px 20px;
            font-weight: 600;
            color: white;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 123, 255, 0.2);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 123, 255, 0.3);
            color: white;
            background: linear-gradient(135deg, #0056b3, var(--primary-color));
        }
        
        .badge {
            font-size: 0.75rem;
            font-weight: 700;
            padding: 6px 12px;
            border-radius: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            letter-spacing: 0.5px;
        }
        
        .badge.bg-success {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            border: none;
        }
        
        .badge.bg-warning {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
            border: none;
        }
        
        .badge.bg-danger {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            border: none;
        }
        
        .package-details-img {
            max-width: 100%;
            max-height: 300px;
            border-radius: 15px;
            margin-bottom: 20px;
            box-shadow: var(--shadow-md);
            transition: all 0.3s ease;
            border: 1px solid #dee2e6;
        }

        .package-details-img:hover {
            transform: scale(1.01);
            box-shadow: var(--shadow-lg);
        }

        .details-section h2 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 1.5rem;
            font-size: 2rem;
        }

        .details-section p {
            color: var(--text-color);
            line-height: 1.7;
            margin-bottom: 1rem;
            font-size: 1rem;
        }

        .details-section strong {
            color: var(--primary-color);
        }

        .details-section .btn-secondary {
            background: transparent;
            border: 2px solid var(--primary-color);
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 500;
            color: var(--primary-color);
            transition: all 0.3s ease;
        }

        .details-section .btn-secondary:hover {
            background: var(--primary-color);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,123,255,0.3);
            color: white;
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .details-section {
            background: #fff;
            border-radius: 15px;
            padding: 40px;
            margin-bottom: 40px;
            box-shadow: var(--shadow-md);
            animation: fadeInUp 0.8s ease-out;
            border: 1px solid #dee2e6;
        }

        /* Form Styles */
        .form-control::placeholder {
            color: #adb5bd;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
            color: var(--text-color);
            outline: none;
        }

        .input-group-text {
            color: var(--text-color) !important;
            background: #f8f9fa;
            border: 1px solid #ced4da;
            transition: all 0.3s ease;
        }

        .input-group:focus-within .input-group-text {
            border-color: var(--primary-color);
            background: #e9ecef;
            box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
        }

        .payment-option {
            background: #f8f9fa;
            border: 2px solid transparent;
            border-radius: 10px;
            padding: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            color: var(--text-muted);
        }

        .payment-option:hover {
            background: #e3f2fd;
            border-color: var(--primary-color);
            transform: translateX(5px);
            color: var(--text-color);
        }

        .payment-option input:checked + i + span {
            background: #e3f2fd;
            border-color: var(--primary-color);
            color: var(--text-color);
        }

        .payment-option i {
            color: var(--primary-color);
            font-size: 1.2rem;
            margin-right: 10px;
            transition: all 0.3s ease;
        }

        .payment-option:hover i {
            color: #0056b3;
            transform: scale(1.1);
        }

        .btn-book-now {
            background: var(--primary-color);
            border: none;
            border-radius: 30px;
            padding: 15px 30px;
            font-weight: 600;
            font-size: 1rem;
            color: white;
            width: 100%;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0,123,255,0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-book-now:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,123,255,0.4);
            color: white;
        }

        .btn-book-now i {
            transition: transform 0.3s ease;
        }

        .btn-book-now:hover i {
            transform: translateX(3px);
        }

        .text-danger {
            color: #dc3545 !important;
            font-size: 0.85rem;
        }

        /* Section Backgrounds */
        .section.bg-light {
            background: #f8f9fa;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .section {
                padding: 50px 0;
            }
            .details-section {
                padding: 25px;
                margin-bottom: 25px;
            }
            .booking-card {
                padding: 20px;
                margin: 0 5px;
            }
            .booking-card h4 {
                font-size: 1.5rem;
            }
            .form-control, .input-group-text {
                padding: 12px;
                font-size: 0.95rem;
            }
            .payment-methods {
                grid-template-columns: 1fr;
                gap: 10px;
            }
            .btn-book-now {
                padding: 14px 25px;
                font-size: 1rem;
            }
            .package-card .card-body {
                padding: 15px;
            }
            .package-meta {
                flex-direction: column;
                gap: 8px;
            }
        }

        /* Scroll Animations */
        .package-card {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.5s ease-out;
        }

        .package-card.animate {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body>

<?php if ($packageDetails): ?>
    <div class="container mt-5 mb-5">
        <div class="details-section">
            <div class="row">
                <div class="col-md-5">
                    <img src="../admin/pages/uploads/<?= htmlspecialchars($packageDetails['image']) ?>" class="package-details-img" alt="<?= htmlspecialchars($packageDetails['title']) ?>">
                </div>
                <div class="col-md-7">
                    <h2><?= htmlspecialchars($packageDetails['title']) ?></h2>
                    <p><?= nl2br(htmlspecialchars($packageDetails['description'])) ?></p>
                    <p><strong>Price:</strong> $<?= number_format($packageDetails['price'], 2) ?></p>
                    <p><strong>Duration:</strong> <?= htmlspecialchars($packageDetails['duration']) ?></p>
                    <?php
                    // Show location if available
                    if (!empty($packageDetails['location_id'])) {
                        $stmt = $user->runQuery("SELECT name FROM locations WHERE id = :id");
                        $stmt->execute([':id' => $packageDetails['location_id']]);
                        $loc = $stmt->fetch(PDO::FETCH_ASSOC);
                        if ($loc) {
                            echo "<p><strong>Location:</strong> ".htmlspecialchars($loc['name'])."</p>";
                        }
                    }
                    ?>
                    <a href="package.php" class="btn btn-secondary btn-sm mt-2 mb-3">← Back to Packages</a>
                </div>
            </div>
            <hr>
            <h4 class="mt-4 mb-4">Book This Package</h4>
            <div class="booking-card" style="background: linear-gradient(135deg, #001f3f, #003366); backdrop-filter: blur(25px); border: 1px solid var(--border-color); border-radius: 25px; padding: 40px; box-shadow: var(--shadow-lg);">
                <form method="post" action="../pages/book.php?pid=<?= $packageDetails['id'] ?>">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label" style="font-weight: 600; color: var(--light-color); margin-bottom: 8px; display: flex; align-items: center;">
                                <i class="fas fa-user" style="margin-right: 8px; color: var(--accent-color);"></i> Name:
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-user"></i>
                                </span>
                                <input type="text" name="name" class="form-control" required value="<?= isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : '' ?>" placeholder="Enter your full name">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" style="font-weight: 600; color: var(--light-color); margin-bottom: 8px; display: flex; align-items: center;">
                                <i class="fas fa-envelope" style="margin-right: 8px; color: var(--accent-color);"></i> Email:
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-envelope"></i>
                                </span>
                                <input type="email" id="email" name="email" class="form-control" required value="<?= isset($_SESSION['user_email']) ? htmlspecialchars($_SESSION['user_email']) : '' ?>" placeholder="Enter your email">
                            </div>
                            <div id="email-error" class="text-danger mt-1"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" style="font-weight: 600; color: var(--light-color); margin-bottom: 8px; display: flex; align-items: center;">
                                <i class="fas fa-phone" style="margin-right: 8px; color: var(--accent-color);"></i> Contact:
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-phone"></i>
                                </span>
                                <input type="tel" id="contact" name="contact" class="form-control" required placeholder="01xxxxxxxxx">
                            </div>
                            <div id="contact-error" class="text-danger mt-1"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" style="font-weight: 600; color: var(--light-color); margin-bottom: 8px; display: flex; align-items: center;">
                                <i class="fas fa-calendar-alt" style="margin-right: 8px; color: var(--accent-color);"></i> Travel Date:
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-calendar-alt"></i>
                                </span>
                                <input type="date" name="travel_date" class="form-control" required min="<?= date('Y-m-d') ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" style="font-weight: 600; color: var(--light-color); margin-bottom: 8px; display: flex; align-items: center;">
                                <i class="fas fa-users" style="margin-right: 8px; color: var(--accent-color);"></i> Number of Travelers:
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-users"></i>
                                </span>
                                <input type="number" id="travelers" name="travelers" class="form-control" min="1" max="10" value="1" required>
                            </div>
                            <div id="travelers-error" class="text-danger mt-1"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" style="font-weight: 600; color: var(--light-color); margin-bottom: 8px; display: flex; align-items: center;">
                                <i class="fas fa-credit-card" style="margin-right: 8px; color: var(--accent-color);"></i> Select Payment Method:
                            </label>
                            <div class="payment-methods">
                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="Cash in Hand" required>
                                    <i class="fas fa-money-bill-wave"></i>
                                    <span>Cash in Hand</span>
                                </label>
                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="Credit/Debit Card Payment" required>
                                    <i class="fas fa-credit-card"></i>
                                    <span>Credit/Debit Card Payment</span>
                                </label>
                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="Rocket Payment" required>
                                    <i class="fas fa-mobile-alt"></i>
                                    <span>Rocket Payment</span>
                                </label>
                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="Cheque Payment" required>
                                    <i class="fas fa-file-invoice-dollar"></i>
                                    <span>Cheque Payment</span>
                                </label>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label" style="font-weight: 600; color: var(--light-color); margin-bottom: 8px; display: flex; align-items: center;">
                                <i class="fas fa-comment-dots" style="margin-right: 8px; color: var(--accent-color);"></i> Special Requests (Optional):
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-comment-dots"></i>
                                </span>
                                <textarea name="special_requests" class="form-control" rows="4" placeholder="Any special requests or additional information..."></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" id="submit-btn" class="btn-book-now">
                            <i class="fas fa-paper-plane"></i> Confirm Booking & Proceed
                        </button>
                    </div>
                </form>

            <style>
                .booking-card .form-control:focus { background: rgba(255,255,255,0.15); border-color: #1e40af; box-shadow: 0 0 0 0.2rem rgba(30, 64, 175, 0.25); color: white; outline: none; }
                .booking-card .input-group .form-control:focus { border-left: 1px solid #1e40af; }
                .booking-card .btn-book-now:hover { transform: translateY(-1px); box-shadow: 0 8px 25px rgba(0, 52, 102, 0.4); color: white; }
                .booking-card .input-group-text { transition: all 0.3s ease; color: white !important; }
                .booking-card .input-group:focus-within .input-group-text { border-color: #1e40af; background: rgba(0, 52, 102, 0.1); }
                .booking-card .row.g-4 > div { transition: transform 0.3s ease; }
                .booking-card .row.g-4 > div:hover { transform: translateY(-1px); }
                @media (max-width: 768px) { .booking-card { padding: 20px; margin: 0 10px; } .booking-card h4 { font-size: 1.5rem; } .form-control, .input-group-text { padding: 12px; font-size: 0.95rem; } .btn-book-now { width: 100%; } }
            </style>
        </div>
    </div>
<?php endif; ?>

<!-- Existing package sections below -->
<section class="hero-section bg-dark text-white py-5" style="background: url('uploads/review.jpg') no-repeat center center; background-size: cover;">
    <div class="container py-5">
        <div class="row py-5">
            <div class="col-lg-8 mx-auto text-center">
                <h1 class="display-4 fw-bold mb-3">Discover Amazing Destinations</h1>
                <p class="lead mb-4">Explore the world with our handpicked travel packages</p>
                <a href="#featured-packages" class="btn btn-primary btn-lg px-4 me-2">View Packages</a>
                <a href="#special-offers" class="btn btn-outline-light btn-lg px-4">Special Offers</a>
            </div>
        </div>
    </div>
</section>

<!-- Popular Travel Packages Section -->
<section id="featured-packages" class="section">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Popular Travel Packages</h2>
            <p class="section-subtitle">Explore our most sought-after travel experiences around the world</p>
        </div>
        
        <div class="row">
            <?php
            try {
                $query = "SELECT * FROM packages WHERE package_type = 'Popular Travel Packages' ORDER BY id DESC LIMIT 7";
                $stmt = $user->runQuery($query);
                $stmt->execute();
                $packages = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                displayPackages($packages, $user);
            } catch(PDOException $e) {
                echo '<div class="col-12"><div class="alert alert-danger">Error loading packages: '.$e->getMessage().'</div></div>';
            }
            ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="all-packages.php?type=popular" class="btn btn-primary">View All Popular Packages</a>
        </div>
    </div>
</section>

<!-- Bangladesh Tour Packages Section -->
<section class="section bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Bangladesh Tour Packages</h2>
            <p class="section-subtitle">Discover the beauty and culture of Bangladesh with our curated experiences</p>
        </div>

        <div class="row">
            <?php
            try {
                $query = "SELECT * FROM packages WHERE package_type = 'Bangladesh' ORDER BY id DESC LIMIT 7";
                $stmt = $user->runQuery($query);
                $stmt->execute();
                $packages = $stmt->fetchAll(PDO::FETCH_ASSOC);

                displayPackages($packages, $user);

            } catch(PDOException $e) {
                echo '<div class="col-12"><div class="alert alert-danger">Error loading packages: '.$e->getMessage().'</div></div>';
            }
            ?>
        </div>

        <div class="text-center mt-4">
            <a href="all-packages.php?type=Bangladesh" class="btn btn-primary">View All Bangladesh Packages</a>
        </div>
    </div>
</section>

<!-- Special Tour Packages Section -->
<section id="special-offers" class="section">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Special Tour Packages</h2>
            <p class="section-subtitle">Unique experiences and exclusive deals for discerning travelers</p>
        </div>
        
        <div class="row">
            <?php
            try {
                $query = "SELECT * FROM packages WHERE package_type = 'Special' ORDER BY id DESC LIMIT 7";
                $stmt = $user->runQuery($query);
                $stmt->execute();
                $packages = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                displayPackages($packages, $user);
            } catch(PDOException $e) {
                echo '<div class="col-12"><div class="alert alert-danger">Error loading packages: '.$e->getMessage().'</div></div>';
            }
            ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="all-packages.php?type=seasonal" class="btn btn-primary">View All Seasonal Offers</a>
        </div>
    </div>
</section>

<!-- Our Seasonal Section -->
<section id="special-offers" class="section bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Our Seasonal Offers</h2>
            <p class="section-subtitle">Book & Get Upto 40% off</p>
        </div>
        
        <div class="row">
            <?php
            try {
                $query = "SELECT * FROM packages WHERE package_type = 'Seasonal' ORDER BY id DESC LIMIT 7";
                $stmt = $user->runQuery($query);
                $stmt->execute();
                $packages = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                displayPackages($packages, $user);
            } catch(PDOException $e) {
                echo '<div class="col-12"><div class="alert alert-danger">Error loading packages: '.$e->getMessage().'</div></div>';
            }
            ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="all-packages.php?type=special" class="btn btn-primary">View All Special Packages</a>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Form validation (only if on details page with form)
        const form = document.querySelector('form');
        if (form) {
            const emailInput = document.getElementById('email');
            const contactInput = document.getElementById('contact');
            const travelersInput = document.getElementById('travelers');
            const emailError = document.getElementById('email-error');
            const contactError = document.getElementById('contact-error');
            const travelersError = document.getElementById('travelers-error');
            const submitBtn = document.getElementById('submit-btn');

            // Email validation regex
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            // Contact validation regex (Bangladesh mobile: 01 followed by 9 digits)
            const contactRegex = /^01[3-9]\d{8}$/;

            function validateEmail() {
                const email = emailInput.value.trim();
                if (!emailRegex.test(email)) {
                    emailError.textContent = 'Please enter a valid email address.';
                    emailInput.style.borderColor = '#ff6b6b';
                    return false;
                } else {
                    emailError.textContent = '';
                    emailInput.style.borderColor = 'rgba(255,255,255,0.2)';
                    return true;
                }
            }

            function validateContact() {
                const contact = contactInput.value.trim();
                if (!contactRegex.test(contact)) {
                    contactError.textContent = 'Please enter a valid Bangladesh phone number (e.g., 01xxxxxxxxx).';
                    contactInput.style.borderColor = '#ff6b6b';
                    return false;
                } else {
                    contactError.textContent = '';
                    contactInput.style.borderColor = 'rgba(255,255,255,0.2)';
                    return true;
                }
            }

            function validateTravelers() {
                const travelers = parseInt(travelersInput.value);
                if (isNaN(travelers) || travelers < 1 || travelers > 10) {
                    travelersError.textContent = 'Please enter a number between 1 and 10.';
                    travelersInput.style.borderColor = '#ff6b6b';
                    return false;
                } else {
                    travelersError.textContent = '';
                    travelersInput.style.borderColor = 'rgba(255,255,255,0.2)';
                    return true;
                }
            }

            // Real-time validation
            if (emailInput) emailInput.addEventListener('blur', validateEmail);
            if (contactInput) contactInput.addEventListener('blur', validateContact);
            if (travelersInput) travelersInput.addEventListener('blur', validateTravelers);
            if (travelersInput) travelersInput.addEventListener('input', validateTravelers);

            // Form submission validation
            form.addEventListener('submit', function(e) {
                const isEmailValid = validateEmail();
                const isContactValid = validateContact();
                const isTravelersValid = validateTravelers();

                if (!isEmailValid || !isContactValid || !isTravelersValid) {
                    e.preventDefault();
                    alert('Please fix the errors in the form before submitting.');
                    return false;
                }
            });
        }

        // Animation (always run)
        const animateOnScroll = function() {
            const elements = document.querySelectorAll('.package-card');
            
            elements.forEach((element, index) => {
                const elementPosition = element.getBoundingClientRect().top;
                const windowHeight = window.innerHeight;
                
                if (elementPosition < windowHeight - 100) {
                    element.classList.add('animate');
                    // Stagger animation
                    setTimeout(() => {
                        element.classList.add('animate');
                    }, index * 100);
                }
            });
        };
        
        window.addEventListener('load', animateOnScroll);
        window.addEventListener('scroll', animateOnScroll);
    });
</script>

<?php include('../includes/footer.php'); ?>
</body>
</html>
