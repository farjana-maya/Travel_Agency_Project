<?php
require_once __DIR__ . '/../config/class.user.php';
require_once __DIR__ . '/../config/dbconfig.php';
$user = new USER();
$database = new Database();
$conn = $database->dbConnection();
include('../includes/header.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Reviews | Travel Explorer</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --secondary: #f1f5f9;
            --accent: #06b6d4;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --dark: #0f172a;
            --light: #ffffff;
            --gray-50: #f8fafc;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-300: #cbd5e1;
            --gray-400: #94a3b8;
            --gray-500: #64748b;
            --gray-600: #475569;
            --gray-700: #334155;
            --gray-800: #1e293b;
            --gray-900: #0f172a;
            --gradient-primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --gradient-secondary: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --gradient-accent: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
            --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--gray-50);
            color: var(--gray-900);
            line-height: 1.6;
            overflow-x: hidden;
        }

        .hero-section {
            background: var(--gradient-primary);
            padding: 120px 0 80px;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="white" opacity="0.1"/><circle cx="10" cy="60" r="0.5" fill="white" opacity="0.1"/><circle cx="90" cy="40" r="0.5" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
            color: white;
        }

        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            background: linear-gradient(45deg, #ffffff, #e2e8f0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-subtitle {
            font-size: 1.25rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto 2rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin: 4rem 0;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.15);
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            color: white;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 1rem;
            opacity: 0.8;
            color: white;
        }

        .reviews-section {
            padding: 80px 0;
        }

        .section-header {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            font-weight: 600;
            color: var(--gray-900);
            margin-bottom: 1rem;
        }

        .section-subtitle {
            font-size: 1.125rem;
            color: var(--gray-600);
            max-width: 600px;
            margin: 0 auto;
        }

        .featured-review {
            background: var(--light);
            border-radius: 24px;
            padding: 3rem;
            margin-bottom: 4rem;
            box-shadow: var(--shadow-xl);
            position: relative;
            overflow: hidden;
        }

        .featured-review::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-primary);
        }

        .featured-content {
            text-align: center;
        }

        .featured-quote {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-style: italic;
            color: var(--gray-700);
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        .featured-author {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
        }

        .featured-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid var(--primary);
        }

        .featured-info h4 {
            font-weight: 600;
            color: var(--gray-900);
            margin-bottom: 0.25rem;
        }

        .featured-rating {
            color: var(--warning);
            margin-bottom: 0.25rem;
        }

        .featured-trip {
            color: var(--primary);
            font-weight: 500;
        }

        .reviews-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .review-card {
            background: var(--light);
            border-radius: 20px;
            padding: 2rem;
            box-shadow: var(--shadow-md);
            transition: all 0.3s ease;
            border: 1px solid var(--gray-200);
            position: relative;
            overflow: hidden;
        }

        .review-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: var(--gradient-accent);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .review-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-xl);
        }

        .review-card:hover::before {
            opacity: 0.03;
        }

        .review-header {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
            position: relative;
            z-index: 2;
        }

        .review-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 1rem;
            border: 3px solid var(--gray-200);
            transition: all 0.3s ease;
        }

        .review-card:hover .review-avatar {
            border-color: var(--primary);
            transform: scale(1.05);
        }

        .reviewer-info h5 {
            font-weight: 600;
            color: var(--gray-900);
            margin-bottom: 0.25rem;
        }

        .review-date {
            color: var(--gray-500);
            font-size: 0.875rem;
        }

        .review-rating {
            color: var(--warning);
            margin-bottom: 1rem;
            position: relative;
            z-index: 2;
        }

        .review-title {
            font-weight: 600;
            color: var(--gray-900);
            margin-bottom: 1rem;
            font-size: 1.125rem;
            position: relative;
            z-index: 2;
        }

        .review-text {
            color: var(--gray-600);
            line-height: 1.6;
            margin-bottom: 1rem;
            position: relative;
            z-index: 2;
        }

        .review-trip {
            color: var(--primary);
            font-weight: 500;
            font-size: 0.875rem;
            position: relative;
            z-index: 2;
        }

        .review-form {
            background: var(--light);
            border-radius: 24px;
            padding: 3rem;
            box-shadow: var(--shadow-lg);
            margin-top: 4rem;
        }

        .form-title {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 600;
            text-align: center;
            margin-bottom: 2rem;
            color: var(--gray-900);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            font-weight: 500;
            color: var(--gray-700);
            margin-bottom: 0.5rem;
            display: block;
        }

        .form-control {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid var(--gray-200);
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: var(--gray-50);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            background: var(--light);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        .rating-input {
            display: flex;
            gap: 0.5rem;
            justify-content: center;
            margin: 1rem 0;
        }

        .rating-star {
            font-size: 2rem;
            color: var(--gray-300);
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .rating-star:hover,
        .rating-star.active {
            color: var(--warning);
            transform: scale(1.1);
        }

        .btn-primary {
            background: var(--gradient-primary);
            border: none;
            padding: 1rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            color: white;
            transition: all 0.3s ease;
            width: 100%;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .reviews-grid {
                grid-template-columns: 1fr;
            }
            
            .featured-review,
            .review-form {
                padding: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">Traveler Reviews</h1>
                <p class="hero-subtitle">Discover authentic experiences from our community of adventurers</p>
                
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-number">4.9</div>
                        <div class="stat-label">Average Rating</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">2.5K+</div>
                        <div class="stat-label">Happy Travelers</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">99%</div>
                        <div class="stat-label">Recommend Us</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">150+</div>
                        <div class="stat-label">Destinations</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Reviews Section -->
    <section class="reviews-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">What Our Travelers Say</h2>
                <p class="section-subtitle">Real stories from real adventures around the world</p>
            </div>

            <!-- Featured Review -->
            <div class="featured-review">
                <div class="featured-content">
                    <div class="featured-quote">
                        "This was hands down the most incredible travel experience of my life. Every detail was perfectly planned, and the memories will last forever. The team went above and beyond to make our honeymoon magical."
                    </div>
                    <div class="featured-author">
                        <img src="https://randomuser.me/api/portraits/women/32.jpg" alt="Sarah Johnson" class="featured-avatar">
                        <div class="featured-info">
                            <h4>Sarah Johnson</h4>
                            <div class="featured-rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <div class="featured-trip">Maldives Luxury Escape</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Reviews Grid -->
            <div class="reviews-grid">
                <!-- Review Card 1 -->
                <div class="review-card">
                    <div class="review-header">
                        <img src="https://randomuser.me/api/portraits/men/15.jpg" alt="Michael Chen" class="review-avatar">
                        <div class="reviewer-info">
                            <h5>Michael Chen</h5>
                            <div class="review-date">March 15, 2024</div>
                        </div>
                    </div>
                    <div class="review-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4 class="review-title">Absolutely Amazing Experience!</h4>
                    <p class="review-text">The Japan cultural tour exceeded all expectations. From the bustling streets of Tokyo to the serene temples of Kyoto, every moment was perfectly curated. Our guide was knowledgeable and passionate.</p>
                    <div class="review-trip">Japan Cultural Journey</div>
                </div>

                <!-- Review Card 2 -->
                <div class="review-card">
                    <div class="review-header">
                        <img src="https://randomuser.me/api/portraits/women/28.jpg" alt="Emma Rodriguez" class="review-avatar">
                        <div class="reviewer-info">
                            <h5>Emma Rodriguez</h5>
                            <div class="review-date">March 10, 2024</div>
                        </div>
                    </div>
                    <div class="review-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4 class="review-title">Safari Adventure of a Lifetime</h4>
                    <p class="review-text">The Tanzania safari was breathtaking! Seeing the Big Five in their natural habitat was incredible. The accommodations were luxurious and the staff was exceptional throughout our journey.</p>
                    <div class="review-trip">Tanzania Safari Adventure</div>
                </div>

                <!-- Review Card 3 -->
                <div class="review-card">
                    <div class="review-header">
                        <img src="https://randomuser.me/api/portraits/men/42.jpg" alt="David Thompson" class="review-avatar">
                        <div class="reviewer-info">
                            <h5>David Thompson</h5>
                            <div class="review-date">March 8, 2024</div>
                        </div>
                    </div>
                    <div class="review-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="far fa-star"></i>
                    </div>
                    <h4 class="review-title">European Dream Come True</h4>
                    <p class="review-text">The 14-day European highlights tour was fantastic. We visited 8 countries and each destination was unique and beautiful. Great value for money and excellent organization.</p>
                    <div class="review-trip">European Highlights Tour</div>
                </div>

                <!-- Review Card 4 -->
                <div class="review-card">
                    <div class="review-header">
                        <img src="https://randomuser.me/api/portraits/women/19.jpg" alt="Lisa Park" class="review-avatar">
                        <div class="reviewer-info">
                            <h5>Lisa Park</h5>
                            <div class="review-date">March 5, 2024</div>
                        </div>
                    </div>
                    <div class="review-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4 class="review-title">Perfect Family Vacation</h4>
                    <p class="review-text">Costa Rica was perfect for our family! The kids loved the wildlife, zip-lining, and beach time. Everything was well-organized and stress-free for parents. Highly recommend!</p>
                    <div class="review-trip">Costa Rica Family Explorer</div>
                </div>

                <!-- Review Card 5 -->
                <div class="review-card">
                    <div class="review-header">
                        <img src="https://randomuser.me/api/portraits/men/33.jpg" alt="James Wilson" class="review-avatar">
                        <div class="reviewer-info">
                            <h5>James Wilson</h5>
                            <div class="review-date">March 2, 2024</div>
                        </div>
                    </div>
                    <div class="review-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4 class="review-title">Bali Paradise Found</h4>
                    <p class="review-text">Bali exceeded our expectations in every way. The temples, rice terraces, and beaches were stunning. The cultural experiences and local cuisine were highlights of our trip.</p>
                    <div class="review-trip">Bali Cultural Adventure</div>
                </div>

                <!-- Review Card 6 -->
                <div class="review-card">
                    <div class="review-header">
                        <img src="https://randomuser.me/api/portraits/women/25.jpg" alt="Sophie Martin" class="review-avatar">
                        <div class="reviewer-info">
                            <h5>Sophie Martin</h5>
                            <div class="review-date">February 28, 2024</div>
                        </div>
                    </div>
                    <div class="review-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4 class="review-title">Mediterranean Magic</h4>
                    <p class="review-text">The Mediterranean cruise was absolutely magical. Each port offered unique experiences, from Greek islands to Italian coastlines. The ship was luxurious and service impeccable.</p>
                    <div class="review-trip">Mediterranean Cruise Escape</div>
                </div>
            </div>

            <!-- Review Form -->
            <div class="review-form">
                <h3 class="form-title">Share Your Adventure</h3>
                <form id="reviewForm">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Your Name</label>
                                <input type="text" class="form-control" placeholder="Enter your full name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Email Address</label>
                                <input type="email" class="form-control" placeholder="Enter your email" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Which trip did you take?</label>
                        <select class="form-control" required>
                            <option value="">Select your trip</option>
                            <option value="japan-cultural">Japan Cultural Journey</option>
                            <option value="tanzania-safari">Tanzania Safari Adventure</option>
                            <option value="european-highlights">European Highlights Tour</option>
                            <option value="costa-rica-family">Costa Rica Family Explorer</option>
                            <option value="bali-adventure">Bali Cultural Adventure</option>
                            <option value="mediterranean-cruise">Mediterranean Cruise Escape</option>
                            <option value="maldives-luxury">Maldives Luxury Escape</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Your Rating</label>
                        <div class="rating-input">
                            <i class="far fa-star rating-star" data-rating="1"></i>
                            <i class="far fa-star rating-star" data-rating="2"></i>
                            <i class="far fa-star rating-star" data-rating="3"></i>
                            <i class="far fa-star rating-star" data-rating="4"></i>
                            <i class="far fa-star rating-star" data-rating="5"></i>
                        </div>
                        <input type="hidden" id="rating" name="rating" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Review Title</label>
                        <input type="text" class="form-control" placeholder="Give your review a title" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Your Review</label>
                        <textarea class="form-control" rows="5" placeholder="Share your experience with us..." required></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane me-2"></i>
                        Submit Review
                    </button>
                </form>
            </div>
        </div>
    </section>

    <script>
        // Rating functionality
        const stars = document.querySelectorAll('.rating-star');
        const ratingInput = document.getElementById('rating');
        
        stars.forEach(star => {
            star.addEventListener('click', () => {
                const rating = star.getAttribute('data-rating');
                ratingInput.value = rating;
                
                stars.forEach((s, index) => {
                    if (index < rating) {
                        s.classList.remove('far');
                        s.classList.add('fas', 'active');
                    } else {
                        s.classList.remove('fas', 'active');
                        s.classList.add('far');
                    }
                });
            });
            
            star.addEventListener('mouseover', () => {
                const hoverRating = star.getAttribute('data-rating');
                
                stars.forEach((s, index) => {
                    if (index < hoverRating) {
                        s.style.color = '#f59e0b';
                    } else {
                        s.style.color = '#cbd5e1';
                    }
                });
            });
        });
        
        document.querySelector('.rating-input').addEventListener('mouseleave', () => {
            const currentRating = ratingInput.value;
            stars.forEach((s, index) => {
                if (index < currentRating) {
                    s.style.color = '#f59e0b';
                } else {
                    s.style.color = '#cbd5e1';
                }
            });
        });
        
        // Form submission
        document.getElementById('reviewForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (!ratingInput.value) {
                alert('Please select a rating');
                return;
            }
            
            alert('Thank you for your review! It will be published after moderation.');
            this.reset();
            
            // Reset stars
            stars.forEach(star => {
                star.classList.remove('fas', 'active');
                star.classList.add('far');
                star.style.color = '#cbd5e1';
            });
            ratingInput.value = '';
        });

        // Scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe review cards
        document.querySelectorAll('.review-card').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = 'all 0.6s ease';
            observer.observe(card);
        });
    </script>

    <?php include('../includes/footer.php'); ?>
</body>
</html>