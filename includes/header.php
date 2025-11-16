<?php
date_default_timezone_set('Asia/Dhaka');
require_once __DIR__ . '/../config/class.user.php';
$auth_user = new USER();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TravelGo Navigation</title>
    
    <!-- CSS Links -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #1a1a2e;
            --secondary-color: #16213e;
            --accent-color: #0f3460;
            --dark-color: #80220E;
            --light-color: #f8f9fa;
            --success-color: #4bb543;
            --warning-color: #ffcc00;
            --danger-color: #ff3333;
            --glass-bg: rgba(255, 255, 255, 0.1);
            --glass-border: rgba(255, 255, 255, 0.2);
        --text-glow: 0 0 5px rgba(0, 0, 0, 0.1);
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f7fa;
            color: #333;
        }
        
        /* Top Bar Styles */
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            padding: 12px 30px;
            color: white;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            position: relative;
            overflow: hidden;
        }
        
        .contact-info {
            display: flex;
            align-items: center;
            gap: 2rem;
            font-size: 0.9rem;
        }
        
        .contact-number, .contact-email {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .top-bar::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transition: left 0.5s;
        }
        
        .top-bar:hover::before {
            left: 100%;
        }
        
        .search-container {
            position: relative;
            width: 300px;
            background: var(--glass-bg);
            border-radius: 8px;
            border: 1px solid var(--glass-border);
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .search-container:hover {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
        }
        
        .search-bar {
            width: 100%;
            padding: 12px 50px 12px 20px;
            border: none;
            background: transparent;
            color: white;
            font-weight: 500;
            font-size: 0.95rem;
        }
        
        .search-bar::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }
        
        .search-button {
            position: absolute;
            right: 0;
            top: 0;
            height: 100%;
            background: linear-gradient(135deg, var(--dark-color), #a83232);
            border: none;
            padding: 0 15px;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }
        
        .search-button:hover {
            background: linear-gradient(135deg, #a83232, var(--dark-color));
        }
        
        /* Navbar Styles */
        .custom-navbar {
            background: rgba(26, 26, 46, 0.95) !important;
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--glass-border);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease;
        }
        
        .custom-navbar.scrolled {
            background: rgba(26, 26, 46, 0.98) !important;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.2);
        }
        
        .navbar-nav .nav-link {
            font-size: 1.1rem;
            margin-left: 20px;
            color: white !important;
            transition: all 0.3s ease;
            position: relative;
            padding: 10px 0;
        }
        
        .navbar-nav .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--dark-color), #a83232);
            transition: width 0.3s ease;
        }
        
        .navbar-nav .nav-link:hover {
            color: var(--dark-color) !important;
            transform: translateY(-2px);
        }
        
        .navbar-nav .nav-link:hover::after {
            width: 100%;
        }
        
        /* Dropdown Styles */
        .hover-dropdown {
            position: relative;
        }
        
        .custom-dropdown {
            display: none;
            position: absolute;
            left: 0;
            top: 100%;
            width: 750px;
            background: rgba(26, 26, 46, 0.95);
            color: white;
            padding: 25px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            border-radius: 20px;
            border: 1px solid var(--glass-border);
            backdrop-filter: blur(10px);
            z-index: 9999;
            margin-top: 10px;
        }
        
        .hover-dropdown:hover .custom-dropdown {
            display: block;
            animation: slideDownFade 0.4s ease;
        }
        
        @keyframes slideDownFade {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .custom-dropdown .col-md-3 {
            display: inline-block;
            vertical-align: top;
            width: 24%;
            padding: 0 15px;
        }
        
        .custom-dropdown a {
            display: block;
            color: rgba(255, 255, 255, 0.9);
            padding: 8px 0;
            text-decoration: none;
            transition: all 0.3s ease;
            border-radius: 8px;
            margin: 2px 0;
            padding-left: 10px;
        }
        
        .custom-dropdown a:hover {
            color: var(--dark-color);
            background: rgba(128, 34, 14, 0.1);
            transform: translateX(5px);
            box-shadow: 0 2px 10px rgba(128, 34, 14, 0.2);
        }
        
        .custom-dropdown a strong {
            font-weight: 600;
            margin-bottom: 12px;
            display: inline-block;
            color: white;
            font-size: 1.1rem;
            border-bottom: 2px solid var(--dark-color);
            padding-bottom: 5px;
        }
        
        /* Notification Badge */
        .notification-badge {
            position: absolute;
            top: -8px;
            right: -12px;
            font-size: 0.75rem;
            background: var(--dark-color);
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: pulse 2s infinite;
            color: white;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        
        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @media (max-width: 768px) {
            .top-bar {
                flex-direction: column;
                gap: 15px;
                padding: 15px;
            }
            
            .search-container {
                width: 100%;
                max-width: 300px;
            }
            
            .contact-info {
                flex-direction: column;
                gap: 0.5rem;
                text-align: center;
            }
            
            .custom-navbar .navbar-nav .nav-link {
                margin-left: 0;
                text-align: center;
                margin-bottom: 10px;
            }
            
            .custom-dropdown {
                width: 100%;
                position: static;
                margin-top: 0;
                box-shadow: none;
                background: rgba(26, 26, 46, 0.95);
                border-radius: 0;
            }
        }
    </style>
</head>
<body>

<!-- Top Bar -->
<div class="top-bar">
    <a href="<?= strpos($_SERVER['REQUEST_URI'], '/pages/') !== false ? '../' : '/Travel_Agency_Project/' ?>index.php" class="text-decoration-none">
        <h2 class="font-weight-bold" style="color: white;">TravelGo</h2>
    </a>
    <div class="search-container">
        <input id="searchInput" class="form-control search-bar" type="text" placeholder="Explore & Discover" aria-label="Search">
        <button class="search-button"><i class="fas fa-search"></i></button>
    </div>
    <div class="contact-info d-flex align-items-center gap-3">
        <span class="contact-number font-weight-bold">
            <i class="fas fa-phone me-2"></i>+880 188-4301129
        </span>
        <span class="contact-email font-weight-bold">
            <i class="fas fa-envelope me-2"></i>travelgo@gmail.com
        </span>
    </div>
</div>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg custom-navbar">
    <div class="container">
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="/Travel_Agency_Project/index.php">Home</a></li>
                <li class="nav-item hover-dropdown">
                    <a class="nav-link" href="#" id="destinationBtn">Destinations</a>
                    <div class="custom-dropdown p-4" id="destinationDropdown">
                        <div class="row">
                            <div class="col-md-3">
                                <a href="#"><strong>Australia</strong></a>
                                <a href="#">Bangladesh</a>
                                <a href="#">Bhutan</a>
                                <a href="#">Cambodia</a>
                                <a href="#">China</a>
                                <a href="#">Egypt</a>
                                <a href="#">UK</a>
                                <a href="#">USA</a>
                                <a href="#">Vietnam</a>
                                <a href="#">Europe</a>
                            </div>
                            <div class="col-md-3">
                                <a href="#"><strong>India</strong></a>
                                <a href="#">Indonesia</a>
                                <a href="#">Japan</a>
                                <a href="#">Jordan</a>
                                <a href="#">Kenya</a>
                                <a href="#">South Korea</a>
                            </div>
                            <div class="col-md-3">
                                <a href="#"><strong>Malaysia</strong></a>
                                <a href="#">Maldives</a>
                                <a href="#">Morocco</a>
                                <a href="#">Nepal</a>
                                <a href="#">New Zealand</a>
                                <a href="#">Philippines</a>
                            </div>
                            <div class="col-md-3">
                                <a href="#"><strong>Saudi Arabia</strong></a>
                                <a href="#">Singapore</a>
                                <a href="#">Sri Lanka</a>
                                <a href="#">Thailand</a>
                                <a href="#">Turkey</a>
                                <a href="#">UAE</a>
                                <a class="font-weight-bold mt-3" href="#">More Tours</a>
                            </div>
                        </div>
                    </div>
                </li>
                <li class="nav-item"><a class="nav-link" href="/Travel_Agency_Project/pages/package.php">Packages</a></li>
                <li class="nav-item"><a class="nav-link" href="/Travel_Agency_Project/pages/review.php">Review</a></li>
                <li class="nav-item"><a class="nav-link" href="/Travel_Agency_Project/pages/about.php">About Us</a></li>
                <li class="nav-item"><a class="nav-link" href="/Travel_Agency_Project/pages/contact.php">Contact Us</a></li>

                <?php if (!isset($_SESSION['user_session'])): ?>
                    <li class="nav-item"><a class="nav-link" href="/Travel_Agency_Project/sign_in.php">Sign In</a></li>
                    <li class="nav-item"><a class="nav-link" href="/Travel_Agency_Project/sign_up.php">Sign Up</a></li>
                <?php else: ?>
                    <!-- Profile Icon -->
                    <li class="nav-item">
                        <a class="nav-link" href="/Travel_Agency_Project/pages/user.php" title="Profile">
                            <i class="fas fa-user-circle" style="font-size: 1.6rem; color: white;"></i>
                        </a>
                    </li>
                    <li class="nav-item position-relative">
                        <a href="#" id="notificationLink" class="nav-link" style="font-size: 20px; color: white !important;">
                            <i class="fas fa-bell" style="color: white;"></i>
                            <span id="notifCount" class="notification-badge">0</span>
                        </a>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="/Travel_Agency_Project/sign_out.php" style="color: white !important; font-weight: bold;">Sign Out</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- JavaScript Links -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

<script>
$(document).ready(function() {
    // Destination dropdown functionality
    const $dropdown = $('#destinationDropdown');
    const $container = $('.hover-dropdown');
    
    $container.hover(
        function() {
            $dropdown.stop(true, true).slideDown(200);
        },
        function() {
            $dropdown.stop(true, true).slideUp(200);
        }
    );

    // Notification functionality
    function fetchNotificationCount() {
        $.ajax({
            url: 'notification_view.php?ajax=count',
            method: 'GET',
            dataType: 'json',
            success: function(data) {
                if (data.success && data.count > 0) {
                    $('#notifCount').text(data.count).show();
                } else {
                    $('#notifCount').hide();
                }
            },
            error: function() {
                $('#notifCount').hide();
            }
        });
    }

    // Notification dropdown
    $('#notificationLink').click(function(e) {
        e.preventDefault();
        
        // Remove existing dropdown
        $('.notification-dropdown').remove();
        
        // Fetch notifications
        $.ajax({
            url: 'notifications.php',
            method: 'GET',
            dataType: 'json',
            success: function(data) {
                if (data.success) {
                    let dropdown = '<div class="notification-dropdown" style="position: absolute; top: 100%; right: 0; background: white; border: 1px solid #ddd; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); width: 350px; max-height: 400px; overflow-y: auto; z-index: 1000;">';
                    
                    if (data.notifications.length > 0) {
                        dropdown += '<div style="padding: 15px; border-bottom: 1px solid #eee; font-weight: bold; color: #333;">Notifications</div>';
                        
                        data.notifications.forEach(function(notif) {
                            let date = new Date(notif.created_at).toLocaleDateString();
                            let readClass = notif.is_read == 0 ? 'background: #f0f9ff;' : '';
                            
                            dropdown += '<div style="padding: 12px 15px; border-bottom: 1px solid #f0f0f0; ' + readClass + ' cursor: pointer;" onclick="markAsRead(' + notif.id + ')">';
                            dropdown += '<div style="font-size: 14px; color: #333; margin-bottom: 4px;">' + notif.message + '</div>';
                            dropdown += '<div style="font-size: 12px; color: #666;">' + date + '</div>';
                            dropdown += '</div>';
                        });
                    } else {
                        dropdown += '<div style="padding: 20px; text-align: center; color: #666;">No notifications</div>';
                    }
                    
                    dropdown += '</div>';
                    
                    $(this).parent().css('position', 'relative').append(dropdown);
                }
            }.bind(this)
        });
    });

    // Close dropdown when clicking outside
    $(document).click(function(e) {
        if (!$(e.target).closest('#notificationLink, .notification-dropdown').length) {
            $('.notification-dropdown').remove();
        }
    });

    // Mark notification as read
    window.markAsRead = function(notifId) {
        $.ajax({
            url: 'notification_view.php?id=' + notifId,
            method: 'GET',
            success: function() {
                fetchNotificationCount();
                $('.notification-dropdown').remove();
            }
        });
    };

    fetchNotificationCount();
    setInterval(fetchNotificationCount, 30000);

    // Search input animation
    const countries = ["Bangladesh", "India", "USA", "France", "Japan", "Australia", "Thailand", "Maldiv", "Canada"];
    let index = 0;

    function changeCountry() {
        $('#searchInput').css('font-weight', 'bold').val(`Explore & Discover ${countries[index]}`);
        index = (index + 1) % countries.length;
    }

    setInterval(changeCountry, 2000);
});
</script>

</body>
</html>