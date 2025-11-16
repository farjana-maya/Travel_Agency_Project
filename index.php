<?php
include('includes/header.php');
// require_once('config/class.user.php'); // Uncomment if needed

$DB_con = new USER();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel Explorer | Discover Your Next Adventure</title>
    <!-- Modern fonts and icons -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #e74c3c;
            --secondary-color: #c0392b;
            --accent-color: #e67e22;
            --tertiary-color: #f39c12;
            --dark-color: #2d3436;
            --light-color: #f8f9fa;
            --success-color: #00b894;
            --warning-color: #fdcb6e;
            --danger-color: #e17055;
            --gradient: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            --neumorphism-shadow: 8px 8px 16px #d1d9e6, -8px -8px 16px #ffffff;
            --neumorphism-inset: inset 4px 4px 8px #d1d9e6, inset -4px -4px 8px #ffffff;
            --glass-bg: rgba(255, 255, 255, 0.25);
            --glass-border: rgba(255, 255, 255, 0.18);
            --text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }

        /* Dark Mode Variables */
        [data-theme="dark"] {
            --primary-color: #8c7ae6;
            --secondary-color: #b8a8ff;
            --accent-color: #9bbcff;
            --tertiary-color: #ff9ff3;
            --dark-color: #f8f9fa;
            --light-color: #2d3436;
            --success-color: #00d4aa;
            --warning-color: #ffe066;
            --danger-color: #ff7675;
            --neumorphism-shadow: 8px 8px 16px #1a1a1a, -8px -8px 16px #3a3a3a;
            --neumorphism-inset: inset 4px 4px 8px #1a1a1a, inset -4px -4px 8px #3a3a3a;
            --glass-bg: rgba(0, 0, 0, 0.25);
            --glass-border: rgba(0, 0, 0, 0.18);
            --text-shadow: 1px 1px 2px rgba(255,255,255,0.1);
        }

        [data-theme="dark"] body {
            background-color: #1a1a1a;
            color: #f8f9fa;
        }

        [data-theme="dark"] .package-card,
        [data-theme="dark"] .feature-card,
        [data-theme="dark"] .testimonial-card {
            background: var(--light-color);
            color: var(--dark-color);
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }
        
        /* Hero Section */
        .hero-section {
            height: 90vh;
            position: relative;
            border-radius: 0 0 20px 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
        }


        
        .hero-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            color: #000080;
            width: 90%;
            max-width: 600px;
            padding: 40px;
            z-index: 3;
            backdrop-filter: blur(20px);
            background: rgba(0, 0, 139, 0.15);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }
        
        .hero-title {
            font-family: 'Montserrat', sans-serif;
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, #000080, #001f3f, #000000);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);
            animation: fadeInUp 0.8s ease;
        }
        
        .hero-subtitle {
            font-size: 1.8rem;
            font-weight: 300;
            margin-bottom: 2.5rem;
            background: linear-gradient(135deg, #001f3f, #000080);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
            animation: fadeInUp 1s ease;
        }
        
        .btn-explore {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            border-radius: 50px;
            padding: 12px 30px;
            font-weight: 500;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            color: white;
            font-size: 1.1rem;
            box-shadow: 0 4px 15px rgba(231, 76, 60, 0.3), 0 0 0 0 rgba(231, 76, 60, 0.7);
            animation: fadeInUp 1.2s ease;
            position: relative;
            overflow: hidden;
        }
        
        .btn-explore:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 8px 25px rgba(231, 76, 60, 0.4), 0 0 20px rgba(231, 76, 60, 0.7);
            color: white;
            animation: glow 2s ease-in-out infinite alternate;
        }

        @keyframes glow {
            from { box-shadow: 0 8px 25px rgba(231, 76, 60, 0.4), 0 0 20px rgba(231, 76, 60, 0.7); }
            to { box-shadow: 0 8px 25px rgba(231, 76, 60, 0.6), 0 0 30px rgba(231, 76, 60, 1); }
        }
        
        /* Section Styling */
        .section {
            padding: 80px 0;
        }
        
        .section-title {
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 2rem;
            position: relative;
            display: inline-block;
            font-size: 2.5rem;
            text-shadow: var(--text-shadow);
        }
        
        .section-title:after {
            content: '';
            position: absolute;
            width: 50%;
            height: 5px;
            background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
            bottom: -12px;
            left: 0;
            border-radius: 3px;
        }
        
        .section-subtitle {
            color: #666;
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto 3rem;
        }
        
        /* Package Cards */
        .package-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: var(--neumorphism-shadow);
            margin-bottom: 2rem;
            background: var(--light-color);
            height: 100%;
            position: relative;
            perspective: 1000px;
        }
        
        .package-card:hover,
        .package-card:active {
            box-shadow: var(--neumorphism-inset), 0 0 20px rgba(231, 76, 60, 0.3);
            transform: translateY(-10px) rotateY(5deg) rotateX(5deg);
        }

        .package-card img {
            transition: transform 0.5s ease;
        }

        .package-card:hover img {
            transform: scale(1.1);
        }
        
        .card-img-top {
            height: 240px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .package-card:hover .card-img-top {
            transform: scale(1.08);
        }
        
        .card-title {
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 0.75rem;
            font-size: 1.3rem;
        }
        
        .card-text {
            color: #666;
            font-size: 0.95rem;
            margin-bottom: 1.5rem;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .price-tag {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--primary-color);
        }
        
        .badge {
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.4em 0.8em;
            border-radius: 50px;
        }
        
        .badge-success {
            background-color: var(--success-color);
        }
        
        .badge-warning {
            background-color: var(--warning-color);
            color: #000;
        }
        
        .badge-danger {
            background-color: var(--danger-color);
        }
        
        .btn-book {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            border-radius: 50px;
            padding: 0.6rem 1.8rem;
            font-weight: 500;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            color: white;
            box-shadow: 0 4px 15px rgba(231, 76, 60, 0.3);
        }
        
        .btn-book:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 8px 20px rgba(231, 76, 60, 0.4), 0 0 15px rgba(231, 76, 60, 0.5);
            color: white;
        }
        
        .package-meta {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1.2rem;
            font-size: 0.95rem;
        }
        
        .meta-item {
            display: flex;
            align-items: center;
            color: #666;
        }
        
        .meta-item i {
            margin-right: 8px;
            color: var(--primary-color);
            font-size: 1rem;
        }
        
        /* Testimonials Section */
        .testimonials {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8eb 100%);
            position: relative;
            overflow: hidden;
        }

        .testimonials:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0,0 L100,0 L100,100 L0,100 Z" fill="none" stroke="%236c5ce7" stroke-width="0.5" stroke-dasharray="5,5" /></svg>');
            opacity: 0.05;
        }

        /* Section Backgrounds */
        .features {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            position: relative;
        }

        .features:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 20% 80%, rgba(108, 92, 231, 0.1) 0%, transparent 50%),
                        radial-gradient(circle at 80% 20%, rgba(116, 185, 255, 0.1) 0%, transparent 50%);
            pointer-events: none;
        }
        
        .testimonial-card {
            background: var(--light-color);
            border-radius: 20px;
            padding: 30px;
            box-shadow: var(--neumorphism-shadow);
            transition: all 0.3s ease;
            height: 100%;
            position: relative;
            overflow: hidden;
        }
        
        .testimonial-card:hover,
        .testimonial-card:active {
            box-shadow: var(--neumorphism-inset);
            transform: translateY(-5px);
        }
        
        .testimonial-card:before {
            content: '"';
            position: absolute;
            top: 20px;
            left: 20px;
            font-size: 80px;
            font-family: Georgia, serif;
            color: var(--primary-color);
            opacity: 0.1;
            line-height: 1;
        }
        
        .testimonial-text {
            font-style: italic;
            color: #555;
            margin-bottom: 25px;
            position: relative;
            z-index: 1;
        }
        
        .testimonial-author {
            display: flex;
            align-items: center;
        }
        
        .author-img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 15px;
            border: 3px solid var(--primary-color);
        }
        
        .author-info h5 {
            margin-bottom: 0;
            font-weight: 600;
            color: var(--dark-color);
        }
        
        .author-info p {
            margin-bottom: 0;
            color: #777;
            font-size: 0.9rem;
        }
        
        .rating {
            color: #FFD700;
            margin: 10px 0;
        }
        
        .feature-card {
            background: var(--light-color);
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            transition: all 0.4s ease;
            box-shadow: var(--neumorphism-shadow);
            height: 100%;
            position: relative;
            z-index: 1;
            clip-path: polygon(0 0, 100% 0, 100% 85%, 0 100%);
        }
        
        .feature-card:hover,
        .feature-card:active {
            box-shadow: var(--neumorphism-inset), 0 0 15px rgba(231, 76, 60, 0.2);
            transform: translateY(-10px) scale(1.02);
            clip-path: polygon(0 0, 100% 0, 100% 100%, 0 100%);
        }
        
        .feature-icon {
            font-size: 3rem;
            color: var(--primary-color);
            margin-bottom: 20px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .feature-title {
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--dark-color);
        }
        
        .feature-text {
            color: #666;
            font-size: 0.95rem;
        }
        
        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes modernHero {
            0% { transform: scale(1) translateY(0) rotate(0deg); opacity: 0.9; filter: brightness(0.7) blur(0px); }
            25% { transform: scale(1.02) translateY(-5px) rotate(0.5deg); opacity: 0.95; filter: brightness(0.8) blur(0.5px); }
            50% { transform: scale(1.05) translateY(-10px) rotate(0deg); opacity: 1; filter: brightness(0.9) blur(0px); }
            75% { transform: scale(1.02) translateY(-5px) rotate(-0.5deg); opacity: 0.95; filter: brightness(0.8) blur(0.5px); }
            100% { transform: scale(1) translateY(0) rotate(0deg); opacity: 0.9; filter: brightness(0.7) blur(0px); }
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-10px); }
            60% { transform: translateY(-5px); }
        }

        @keyframes slideIn {
            from { transform: translateX(-100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }


        /* Floating Elements */
        .floating-nav {
            position: fixed;
            top: 20px;
            right: 20px;
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border: 1px solid var(--glass-border);
            border-radius: 50px;
            padding: 10px;
            z-index: 1000;
            opacity: 0;
            transform: translateY(-100%);
            transition: all 0.3s ease;
            box-shadow: var(--neumorphism-shadow);
        }

        .floating-nav.show {
            opacity: 1;
            transform: translateY(0);
        }

        .floating-nav a {
            color: var(--dark-color);
            margin: 0 10px;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .floating-nav a:hover {
            color: var(--primary-color);
        }

        .scroll-to-top {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            font-size: 20px;
            cursor: pointer;
            opacity: 0;
            transform: translateY(100%);
            transition: all 0.3s ease;
            z-index: 1000;
            box-shadow: var(--neumorphism-shadow);
        }

        .scroll-to-top.show {
            opacity: 1;
            transform: translateY(0);
        }

        .scroll-to-top:hover {
            background: var(--secondary-color);
            animation: bounce 1s infinite;
        }

        .dark-mode-toggle {
            position: fixed;
            top: 20px;
            left: 20px;
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border: 1px solid var(--glass-border);
            border-radius: 50%;
            width: 50px;
            height: 50px;
            cursor: pointer;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--neumorphism-shadow);
            transition: all 0.3s ease;
        }

        .dark-mode-toggle:hover {
            box-shadow: var(--neumorphism-inset);
        }

        .dark-mode-toggle i {
            font-size: 20px;
            color: var(--dark-color);
        }

        /* Micro-animations */
        .feature-icon:hover {
            animation: pulse 2s infinite;
        }

        .btn-explore:hover {
            animation: bounce 1s infinite;
        }

        .package-card:nth-child(odd) {
            animation: slideIn 0.8s ease-out;
        }

        .package-card:nth-child(even) {
            animation: slideIn 1s ease-out;
        }

        /* Particle background for eye-catching effect */
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
            opacity: 0.1;
        }

        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: var(--primary-color);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); opacity: 0; }
            50% { transform: translateY(-20px) rotate(180deg); opacity: 1; }
        }
        
        /* Responsive Adjustments */
        @media (max-width: 992px) {
            .hero-title {
                font-size: 3rem;
            }
            
            .hero-subtitle {
                font-size: 1.4rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
        }
        
        @media (max-width: 768px) {
            .hero-section {
                height: 70vh;
            }

            .hero-title {
                font-size: 2.2rem;
            }

            .hero-subtitle {
                font-size: 1.2rem;
            }

            .section {
                padding: 60px 0;
            }
        }

        @media (max-width: 576px) {
            .hero-section {
                height: 60vh;
            }

            .hero-title {
                font-size: 1.8rem;
            }

            .btn-explore {
                padding: 10px 20px;
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <div class="hero-section">
        <video autoplay loop muted playsinline style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: -1;">
            <source src="uploads/web vid.mp4" type="video/mp4">
            Your browser does not support the video tag.
        </video>
        <div class="hero-content">
            <h1 class="hero-title">Discover Your Next Adventure</h1>
            <p class="hero-subtitle">Explore the world with confidence and luxury</p>
            <a href="#packages" class="btn btn-explore">View Packages</a>
        </div>
    </div>

    <!-- Travel Packages Section -->
    <section class="section" id="packages">
        <div class="container-fluid py-5">
            <div class="text-center mb-5">
                <h2 class="section-title">Popular Travel Packages</h2>
                <p class="section-subtitle">Find your perfect getaway from our curated collection of handpicked destinations</p>
            </div>
            
            <div class="row">
                <?php
                $query = "SELECT * FROM packages";
                if (isset($_GET['loc_id'])) {
                    $loc_id = intval($_GET['loc_id']);
                    $query .= " WHERE location_id = :loc_id";
                }
                $query .= " ORDER BY id DESC LIMIT 12";

                $stmt = $DB_con->runQuery($query);
                if (isset($loc_id)) {
                    $stmt->bindParam(':loc_id', $loc_id, PDO::PARAM_INT);
                }
                $stmt->execute();
                $packages = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if (count($packages) > 0) {
                    $conversion_rate = 117; // 1 USD = 117 BDT

                    foreach ($packages as $package) {
                        $imagePath = "admin/pages/uploads/" . $package['image'];
                        $price = (float)$package['price'];
                        $price_bdt = $price * $conversion_rate;
                        $duration = (int)$package['duration'];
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
                            $badge = '<span class="badge badge-danger">Sold Out</span>';
                        } elseif ($availability < 5) {
                            $badge = '<span class="badge badge-warning">Limited</span>';
                        } else {
                            $badge = '<span class="badge badge-success">Available</span>';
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
                                            <i class="fas fa-clock"></i>
                                            <span>'.$duration.' days</span>
                                        </div>
                                        <div class="meta-item">
                                            <i class="fas fa-users"></i>
                                            <span>Max: '.($package['max_people'] ?? 10).'</span>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="price-tag">৳ '.number_format($price_bdt).'</span>
                                        <a href="pages/package_details.php?pid='.$package['id'].'" class="btn btn-book btn-sm '.($availability == 0 ? 'disabled' : '').'">
                                            '.($availability == 0 ? 'Sold Out' : 'View Details').'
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
                                <p>We couldn\'t find any travel packages matching your criteria. Please check back later.</p>
                            </div>
                          </div>';
                }
                ?>
            </div>
        </div>
    </section>
    <!-- ================= OUR TOP DESTINATION SECTION ================= -->
<section class="section bg-white py-3" id="top-destinations">
    <div class="container text-center position-relative">
        <h2 class="section-title">✨ Our Top Destination</h2>
        <p class="section-subtitle mb-4">Explore the Most Loved Places Around the World</p>

        <div class="position-relative mt-3">
            <!-- Scroll Left -->
            <button class="btn btn-light shadow rounded-circle position-absolute top-50 start-0 translate-middle-y" id="scrollLeftBtn" style="z-index: 10;">
                <i class="fas fa-chevron-left"></i>
            </button>

            <!-- Scrollable destination list -->
            <div class="overflow-auto px-5" id="destinationCarousel" style="scroll-behavior: smooth;">
                <div class="d-flex flex-nowrap gap-4 py-3">
                    <?php
                    $stmt = $DB_con->runQuery("SELECT * FROM locations ORDER BY id ASC");
                    $stmt->execute();
                    $locations = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    foreach ($locations as $location):
                        $imgPath = 'admin/pages/uploads/' . $location['image'];
                        $name = htmlspecialchars($location['name']);
                        $id = (int)$location['id'];
                    ?>
                        <a href="index.php?loc_id=<?= $id ?>" class="text-decoration-none text-dark">
                            <div class="text-center flex-shrink-0" style="width: 110px;">
                                <img src="<?= $imgPath ?>" alt="<?= $name ?>" class="rounded-circle mb-2 shadow" style="width: 100px; height: 100px; object-fit: cover; border: 3px solid #ddd;">
                                <p class="mb-0 small"><?= $name ?></p>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Scroll Right -->
            <button class="btn btn-light shadow rounded-circle position-absolute top-50 end-0 translate-middle-y" id="scrollRightBtn" style="z-index: 10;">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const scrollContainer = document.getElementById('destinationCarousel');
    document.getElementById('scrollLeftBtn').addEventListener('click', () => {
        scrollContainer.scrollBy({ left: -200, behavior: 'smooth' });
    });
    document.getElementById('scrollRightBtn').addEventListener('click', () => {
        scrollContainer.scrollBy({ left: 200, behavior: 'smooth' });
    });
});
</script>

    <!-- Features Section -->
    <section class="section features">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Why Choose Us</h2>
                <p class="section-subtitle">We provide exceptional service to make your travel experience unforgettable</p>
            </div>
            
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-globe-americas"></i>
                        </div>
                        <h3 class="feature-title">Worldwide Coverage</h3>
                        <p class="feature-text">Access to exclusive destinations and experiences across all continents</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-hand-holding-usd"></i>
                        </div>
                        <h3 class="feature-title">Best Price Guarantee</h3>
                        <p class="feature-text">We'll match or beat any competitor's price for the same package</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h3 class="feature-title">24/7 Support</h3>
                        <p class="feature-text">Our travel experts are available round the clock to assist you</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h3 class="feature-title">Safe & Secure</h3>
                        <p class="feature-text">Your safety and security are our top priorities</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="section testimonials">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">What Our Travelers Say</h2>
                <p class="section-subtitle">Hear from our satisfied customers about their experiences</p>
            </div>
            
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="testimonial-card">
                        <div class="rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="testimonial-text">The European tour package was beyond amazing! Everything was perfectly organized, and we didn't have to worry about a thing. Will definitely book with them again.</p>
                        <div class="testimonial-author">
                            <img src="https://randomuser.me/api/portraits/women/32.jpg" alt="Sarah J." class="author-img">
                            <div class="author-info">
                                <h5>Sarah Johnson</h5>
                                <p>European Explorer</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="testimonial-card">
                        <div class="rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                        <p class="testimonial-text">Our family vacation to Bali was unforgettable. The team took care of every detail and even arranged special activities for our kids. Highly recommended!</p>
                        <div class="testimonial-author">
                            <img src="https://randomuser.me/api/portraits/men/45.jpg" alt="Michael T." class="author-img">
                            <div class="author-info">
                                <h5>Michael Thompson</h5>
                                <p>Family Traveler</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="testimonial-card">
                        <div class="rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="testimonial-text">As a solo female traveler, safety is my top concern. This company made me feel secure throughout my Southeast Asia adventure. Exceptional service!</p>
                        <div class="testimonial-author">
                            <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="Priya K." class="author-img">
                            <div class="author-info">
                                <h5>Priya Khan</h5>
                                <p>Solo Adventurer</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include('includes/footer.php'); ?>
    
    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add smooth scrolling to all links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    document.querySelector(this.getAttribute('href')).scrollIntoView({
                        behavior: 'smooth'
                    });
                });
            });
            
            // Animate elements when they come into view
            const animateOnScroll = function() {
                const elements = document.querySelectorAll('.package-card, .feature-card, .testimonial-card');
                
                elements.forEach(element => {
                    const elementPosition = element.getBoundingClientRect().top;
                    const windowHeight = window.innerHeight;
                    
                    if (elementPosition < windowHeight - 100) {
                        element.style.opacity = '1';
                        element.style.transform = 'translateY(0)';
                    }
                });
            };
            
            // Set initial state for animation
            document.querySelectorAll('.package-card, .feature-card, .testimonial-card').forEach(element => {
                element.style.opacity = '0';
                element.style.transform = 'translateY(30px)';
                element.style.transition = 'all 0.6s ease-out';
            });
            
            // Run on load and scroll
            window.addEventListener('load', animateOnScroll);
            window.addEventListener('scroll', animateOnScroll);
        });
    </script>
</body>
</html>