<?php
require_once __DIR__ . '/../config/class.user.php';
$user = new USER();
include('../includes/header.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us - TravelGo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --navy-primary: #055570;
      --navy-secondary: #066a85;
      --gold-accent: #fbbf24;
      --blue-accent: #3b82f6;
      --white: #ffffff;
      --gray-light: #f8fafc;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: var(--white);
      color: #333;
    }

    .hero-section {
      background: linear-gradient(135deg, var(--navy-primary), var(--navy-secondary));
      color: var(--white);
      padding: 100px 0 80px;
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

    .contact-section {
      padding: 80px 0;
      background: var(--white);
    }

    .contact-card {
      background: var(--navy-primary);
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0 20px 40px rgba(0,0,0,0.1);
      color: var(--white);
      height: 100%;
    }

    .form-label {
      color: var(--white);
      font-weight: 500;
      margin-bottom: 8px;
    }

    .form-control {
      background: rgba(255,255,255,0.1);
      border: 2px solid rgba(255,255,255,0.2);
      border-radius: 8px;
      padding: 12px 15px;
      color: var(--white);
      margin-bottom: 20px;
    }

    .form-control::placeholder {
      color: rgba(255,255,255,0.6);
    }

    .form-control:focus {
      background: rgba(255,255,255,0.15);
      border-color: var(--gold-accent);
      box-shadow: 0 0 0 3px rgba(251,191,36,0.2);
      color: var(--white);
    }

    .btn-primary {
      background: linear-gradient(45deg, var(--gold-accent), var(--blue-accent));
      border: none;
      padding: 12px 30px;
      border-radius: 8px;
      font-weight: 600;
      width: 100%;
    }

    .contact-info h5 {
      color: var(--gold-accent);
      font-size: 1.5rem;
      margin-bottom: 30px;
      text-align: center;
    }

    .info-item {
      text-align: center;
      margin-bottom: 30px;
    }

    .info-icon {
      width: 60px;
      height: 60px;
      background: linear-gradient(45deg, var(--gold-accent), var(--blue-accent));
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 15px;
      font-size: 1.5rem;
      color: var(--white);
    }

    .info-title {
      color: var(--gold-accent);
      font-weight: 600;
      font-size: 1.1rem;
      margin-bottom: 8px;
    }

    .info-text {
      color: rgba(255,255,255,0.9);
      font-size: 1rem;
    }

    .map-container {
      margin-top: 30px;
      border-radius: 12px;
      overflow: hidden;
    }

    .map-container iframe {
      width: 100%;
      height: 250px;
      border: none;
    }

    @media (max-width: 768px) {
      .hero-title {
        font-size: 2.5rem;
      }
      
      .contact-card {
        padding: 30px 20px;
        margin-bottom: 30px;
      }
    }
  </style>
</head>
<body>

<!-- Hero Section -->
<section class="hero-section">
  <div class="container">
    <h1 class="hero-title">Contact Us</h1>
    <p class="hero-subtitle">Get in touch with TravelGo - We're here to help plan your perfect journey</p>
  </div>
</section>

<!-- Contact Section -->
<section class="contact-section">
  <div class="container">
    <div class="row g-4">

      <!-- Contact Form -->
      <div class="col-lg-6">
        <div class="contact-card">
          <h3 class="text-center mb-4" style="color: var(--gold-accent);">Send us a Message</h3>
          <form method="POST" action="">
            <div class="mb-3">
              <label for="name" class="form-label">Your Name</label>
              <input type="text" class="form-control" id="name" name="name" placeholder="Enter your full name" required>
            </div>
            <div class="mb-3">
              <label for="email" class="form-label">Your Email</label>
              <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email address" required>
            </div>
            <div class="mb-3">
              <label for="subject" class="form-label">Subject</label>
              <input type="text" class="form-control" id="subject" name="subject" placeholder="What's this about?" required>
            </div>
            <div class="mb-4">
              <label for="message" class="form-label">Your Message</label>
              <textarea class="form-control" id="message" name="message" rows="5" placeholder="Tell us how we can help you..." required></textarea>
            </div>
            <button type="submit" name="send_message" class="btn btn-primary">
              Send Message
            </button>
          </form>

          <?php
          if (isset($_POST['send_message'])) {
            echo "<div class='alert alert-success mt-3'>Thank you for contacting us! We'll respond shortly.</div>";
          }
          ?>
        </div>
      </div>

      <!-- Contact Info -->
      <div class="col-lg-6">
        <div class="contact-card">
          <h5>Contact Details</h5>
          
          <div class="info-item">
            <div class="info-icon">
              <i class="fas fa-phone"></i>
            </div>
            <div class="info-title">Phone</div>
            <div class="info-text">+880 1736-495421</div>
          </div>

          <div class="info-item">
            <div class="info-icon">
              <i class="fas fa-envelope"></i>
            </div>
            <div class="info-title">Email</div>
            <div class="info-text">contact@travelgo.com</div>
          </div>

          <div class="info-item">
            <div class="info-icon">
              <i class="fas fa-map-marker-alt"></i>
            </div>
            <div class="info-title">Address</div>
            <div class="info-text">Mirpur DOHS, Dhaka, Bangladesh</div>
          </div>

          <div class="info-item">
            <div class="info-icon">
              <i class="fas fa-clock"></i>
            </div>
            <div class="info-title">Business Hours</div>
            <div class="info-text">Mon - Fri: 9:00 AM - 6:00 PM</div>
          </div>

          <div class="map-container">
            <iframe
              src="https://maps.google.com/maps?q=dhaka%20bangladesh&t=&z=13&ie=UTF8&iwloc=&output=embed"
              allowfullscreen="" loading="lazy">
            </iframe>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<?php include('../includes/footer.php'); ?>

</body>
</html>