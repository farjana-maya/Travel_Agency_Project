<?php
require_once __DIR__ . '/../config/class.user.php';
$user = new USER();
include('../includes/header.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>About Us - TravelGo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --navy-primary: #055570;
      --navy-secondary: #066a85;
      --navy-accent: #077f9a;
      --navy-light: #0894af;
      --gold-accent: #fbbf24;
      --blue-accent: #3b82f6;
      --white: #ffffff;
      --gray-light: #f8fafc;
      --shadow-lg: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
      --shadow-xl: 0 25px 50px -12px rgb(0 0 0 / 0.25);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: var(--white);
      color: var(--white);
      line-height: 1.6;
      min-height: 100vh;
      font-weight: 700;
    }

    .hero-section {
      background: linear-gradient(135deg, var(--navy-primary) 0%, var(--navy-secondary) 50%, var(--navy-accent) 100%);
      padding: 100px 0 80px;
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
      background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="dots" width="20" height="20" patternUnits="userSpaceOnUse"><circle cx="10" cy="10" r="1" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23dots)"/></svg>');
      opacity: 0.3;
    }

    .hero-content {
      position: relative;
      z-index: 2;
      text-align: center;
    }

    .hero-title {
      font-family: 'Playfair Display', serif;
      font-size: 4rem;
      font-weight: 700;
      margin-bottom: 1.5rem;
      background: linear-gradient(45deg, var(--gold-accent), var(--blue-accent));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .hero-subtitle {
      font-size: 1.25rem;
      opacity: 0.9;
      max-width: 600px;
      margin: 0 auto;
    }

    .about-section {
      padding: 80px 0;
      background: var(--white);
      position: relative;
    }

    .about-section::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(45deg, transparent 30%, rgba(59, 130, 246, 0.05) 50%, transparent 70%);
    }

    .content-card {
      background: var(--navy-primary);
      border: 1px solid var(--navy-secondary);
      border-radius: 24px;
      padding: 3rem;
      box-shadow: var(--shadow-xl);
      transition: all 0.3s ease;
      position: relative;
      z-index: 2;
      color: var(--white);
      font-weight: 600;
    }

    .content-card:hover {
      transform: translateY(-5px);
      background: var(--navy-secondary);
      border-color: var(--gold-accent);
    }

    .about-img {
      width: 100%;
      max-width: 400px;
      height: 300px;
      border-radius: 20px;
      box-shadow: var(--shadow-lg);
      object-fit: cover;
      border: 3px solid rgba(255, 255, 255, 0.1);
      transition: all 0.3s ease;
    }

    .about-img:hover {
      transform: scale(1.02);
      border-color: var(--gold-accent);
    }

    .section-title {
      font-family: 'Playfair Display', serif;
      font-size: 2.5rem;
      font-weight: 700;
      margin-bottom: 2rem;
      color: var(--white);
    }

    .highlight {
      background: linear-gradient(45deg, var(--gold-accent), var(--blue-accent));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .lead {
      font-size: 1.125rem;
      margin-bottom: 1.5rem;
      opacity: 0.9;
    }

    .mission-vision-section {
      padding: 80px 0;
      background: var(--white);
    }

    .mission-box {
      background: var(--navy-primary);
      border: 1px solid var(--navy-secondary);
      border-radius: 20px;
      padding: 2.5rem;
      box-shadow: var(--shadow-lg);
      transition: all 0.3s ease;
      height: 100%;
      color: var(--white);
      font-weight: 600;
    }

    .mission-box:hover {
      transform: translateY(-8px);
      background: var(--navy-secondary);
      border-color: var(--blue-accent);
    }

    .mission-box h4 {
      font-family: 'Playfair Display', serif;
      font-size: 1.5rem;
      font-weight: 600;
      margin-bottom: 1rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .mission-icon {
      font-size: 2rem;
      background: linear-gradient(45deg, var(--gold-accent), var(--blue-accent));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .stats-section {
      padding: 60px 0;
      background: var(--gray-light);
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 2rem;
    }

    .stat-card {
      text-align: center;
      padding: 2rem;
      background: var(--navy-primary);
      border-radius: 16px;
      border: 1px solid var(--navy-secondary);
      transition: all 0.3s ease;
      color: var(--white);
      font-weight: 600;
    }

    .stat-card:hover {
      transform: translateY(-5px);
      background: var(--navy-secondary);
    }

    .stat-number {
      font-size: 2.5rem;
      font-weight: 700;
      color: var(--gold-accent);
      margin-bottom: 0.5rem;
    }

    .stat-label {
      font-size: 1rem;
      opacity: 0.8;
    }

    @media (max-width: 768px) {
      .hero-title {
        font-size: 2.5rem;
      }
      
      .section-title {
        font-size: 2rem;
      }
      
      .content-card {
        padding: 2rem;
      }
      
      .mission-box {
        padding: 2rem;
        margin-bottom: 2rem;
      }
    }
  </style>
</head>
<body>

<!-- Hero Section -->
<section class="hero-section">
  <div class="container">
    <div class="hero-content">
      <h1 class="hero-title">About TravelGo</h1>
      <p class="hero-subtitle">Your trusted companion for unforgettable journeys around the world</p>
    </div>
  </div>
</section>

<!-- About Content -->
<section class="about-section">
  <div class="container">
    <div class="row align-items-center g-5">
      
      <div class="col-lg-6">
        <img src="../uploads/about.jpg" alt="About TravelGo" class="about-img">
      </div>

      <div class="col-lg-6">
        <div class="content-card">
          <h2 class="section-title">Who We <span class="highlight">Are</span></h2>
          <p class="lead">
            At <strong>TravelGo</strong>, we believe travel is more than just a journey—it's a memory that lasts a lifetime.
            With years of expertise and partnerships across the globe, we bring curated travel experiences for individuals,
            couples, and families.
          </p>
          <p>
            Whether you're dreaming of pristine beaches, historical wonders, or thrilling adventures—TravelGo is your
            trusted travel companion.
          </p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Stats Section -->
<section class="stats-section">
  <div class="container">
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-number">10K+</div>
        <div class="stat-label">Happy Travelers</div>
      </div>
      <div class="stat-card">
        <div class="stat-number">150+</div>
        <div class="stat-label">Destinations</div>
      </div>
      <div class="stat-card">
        <div class="stat-number">5+</div>
        <div class="stat-label">Years Experience</div>
      </div>
      <div class="stat-card">
        <div class="stat-number">24/7</div>
        <div class="stat-label">Customer Support</div>
      </div>
    </div>
  </div>
</section>

<!-- Mission & Vision -->
<section class="mission-vision-section">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-6">
        <div class="mission-box">
          <h4><i class="fas fa-globe mission-icon"></i> Our Mission</h4>
          <p>
            To provide seamless and memorable travel experiences by offering personalized service, the best deals,
            and 24/7 customer care for all our travelers.
          </p>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="mission-box">
          <h4><i class="fas fa-bullseye mission-icon"></i> Our Vision</h4>
          <p>
            To be the leading online travel agency in Bangladesh and beyond, redefining the way people explore the world.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include('../includes/footer.php'); ?>

</body>
</html>