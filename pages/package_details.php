<?php
include('../includes/header.php');
// require_once('../config/class.user.php'); // Uncomment if needed

$DB_con = new USER();

if (!isset($_GET['pid']) || empty($_GET['pid'])) {
    header('Location: ../index.php');
    exit();
}

$pid = intval($_GET['pid']);
$query = "SELECT p.*, l.name as location_name, l.description as location_description, l.image as location_image FROM packages p LEFT JOIN locations l ON p.location_id = l.id WHERE p.id = :pid";
$stmt = $DB_con->runQuery($query);
$stmt->bindParam(':pid', $pid, PDO::PARAM_INT);
$stmt->execute();
$package = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$package) {
    header('Location: ../index.php');
    exit();
}

$conversion_rate = 117; // 1 USD = 117 BDT
$price_bdt = (float)$package['price'] * $conversion_rate;
$duration = (int)$package['duration'];
$availability = (int)($package['package_amnt'] ?? 10);
$imagePath = "../admin/pages/uploads/" . $package['image'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($package['title']); ?> | Travel Explorer</title>
    <!-- Modern fonts and icons -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #34495e;
            --accent-color: #3498db;
            --tertiary-color: #27ae60;
            --dark-color: #1a252f;
            --light-color: #ecf0f1;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
            --text-color: #2c3e50;
            --bg-color: #f8f9fa;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            line-height: 1.7;
            margin: 0;
            padding: 0;
        }

        /* Hero Section */
        .package-hero {
            height: 70vh;
            background-size: cover;
            background-position: center;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            overflow: hidden;
        }

        .package-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(44, 62, 80, 0.7), rgba(26, 37, 47, 0.6));
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 900px;
            padding: 50px 30px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            animation: fadeInUp 0.8s ease-out;
        }

        .package-title {
            font-family: 'Montserrat', sans-serif;
            font-size: 3rem;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 1rem;
        }

        .package-meta-info {
            display: flex;
            justify-content: center;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }

        .meta-item {
            display: flex;
            align-items: center;
            color: #666;
            background: #fff;
            padding: 8px 16px;
            border-radius: 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .meta-item i {
            margin-right: 8px;
            color: var(--primary-color);
            font-size: 1.1rem;
        }

        .price-display {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 1.5rem;
        }

        .btn-book-large {
            background: var(--primary-color);
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            font-weight: 600;
            color: white;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-book-large:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(44, 62, 80, 0.3);
            color: white;
            text-decoration: none;
        }

        .availability-badge {
            font-size: 0.9rem;
            font-weight: 600;
            padding: 0.4em 0.8em;
            border-radius: 20px;
            margin-left: 0.5rem;
        }

        .badge-success { background-color: var(--success-color); color: white; }
        .badge-warning { background-color: var(--warning-color); color: #000; }
        .badge-danger { background-color: var(--danger-color); color: white; }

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

        /* Details Section */
        .package-details {
            padding: 80px 0;
            background: linear-gradient(135deg, var(--bg-color) 0%, #e8f4f8 100%);
        }

        .package-description {
            font-size: 1.1rem;
            color: var(--text-color);
            line-height: 1.8;
            margin-bottom: 2rem;
            background: var(--light-color);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            border-left: 4px solid var(--accent-color);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .package-description:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.12);
        }

        .location-details {
            margin-bottom: 2rem;
            background: var(--light-color);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            border-left: 4px solid var(--tertiary-color);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .location-details:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.12);
        }

        .location-details h4 {
            color: var(--dark-color);
            margin-bottom: 1rem;
            font-weight: 600;
        }

        .highlights-card {
            background: var(--light-color);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            height: 100%;
            border-top: 4px solid var(--primary-color);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .highlights-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.12);
        }

        .highlights-card h5 {
            font-weight: 600;
            margin-bottom: 20px;
            color: var(--dark-color);
            font-size: 1.2rem;
        }

        .highlights-list li {
            margin-bottom: 15px;
            font-size: 1rem;
            display: flex;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .highlights-list li:last-child {
            border-bottom: none;
        }

        .highlights-list li i {
            color: var(--success-color);
            margin-right: 15px;
            font-size: 1.2rem;
            background: rgba(39, 174, 96, 0.1);
            padding: 8px;
            border-radius: 50%;
        }

        @media (max-width: 768px) {
            .package-title { font-size: 2rem; }
            .price-display { font-size: 2rem; }
            .package-meta-info { gap: 1rem; }
            .hero-content { padding: 20px; }
        }
    </style>
</head>
<body>
    <!-- Package Hero Section -->
    <section class="package-hero" style="background-image: url('<?php echo htmlspecialchars($imagePath); ?>');">
        <div class="hero-content">
            <h1 class="package-title"><?php echo htmlspecialchars($package['title']); ?></h1>
            <div class="d-flex justify-content-center align-items-center mb-3">
                <?php if ($package['location_name']): ?>
                    <div class="meta-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span><?php echo htmlspecialchars($package['location_name']); ?></span>
                    </div>
                <?php endif; ?>
                <span class="availability-badge <?php echo $availability == 0 ? 'badge-danger' : ($availability < 5 ? 'badge-warning' : 'badge-success'); ?>">
                    <?php echo $availability == 0 ? 'Sold Out' : ($availability < 5 ? 'Limited Availability' : 'Available'); ?>
                </span>
            </div>
            <div class="package-meta-info">
                <div class="meta-item">
                    <i class="fas fa-clock"></i>
                    <span><?php echo $duration; ?> Days</span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-users"></i>
                    <span>Max: <?php echo ($package['max_people'] ?? 10); ?> People</span>
                </div>
            </div>
            <div class="price-display">
                ৳ <?php echo number_format($price_bdt); ?>
            </div>
            <?php if ($availability > 0): ?>
                <a href="package.php?pid=<?php echo $pid; ?>" class="btn-book-large">Book Now</a>
            <?php else: ?>
                <button class="btn-book-large disabled" disabled>Sold Out</button>
            <?php endif; ?>
        </div>
    </section>

    <!-- Package Details Section -->
    <section class="package-details">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="package-description">
                        <?php echo nl2br(htmlspecialchars($package['description'])); ?>
                    </div>
                    <?php if ($package['location_description']): ?>
                        <div class="location-details">
                            <h4>About <?php echo htmlspecialchars($package['location_name']); ?></h4>
                            <p><?php echo nl2br(htmlspecialchars($package['location_description'])); ?></p>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="col-lg-4">
                    <div class="highlights-card">
                        <h5>Package Highlights</h5>
                        <ul class="highlights-list list-unstyled">
                            <li><i class="fas fa-check"></i>Full Itinerary Included</li>
                            <li><i class="fas fa-check"></i>Professional Guide</li>
                            <li><i class="fas fa-check"></i>Accommodation</li>
                            <li><i class="fas fa-check"></i>Meals as Specified</li>
                            <li><i class="fas fa-check"></i>Transfers</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include('../includes/footer.php'); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
