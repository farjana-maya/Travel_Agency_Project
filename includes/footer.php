<footer class="pt-3 pb-2" style="background: #1a1a2e; color: #f8f9fa;">
    <div class="container">
        <div class="row g-4">

            <!-- About Text Column -->
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="footer-logo mb-3">
                    <h3 class="text-uppercase mb-2 fw-bold" style="color: #4cc9f0;">TravelGo</h3>
                </div>
                <p class="small" style="color: #a8b2d1;">
                    TravelGo is Bangladesh's premier online travel agency, dedicated to making travel easy and accessible for everyone. Since our founding, we've been committed to turning travel dreams into reality.
                </p>
                <div class="trust-badges mt-3 d-flex gap-2">
                    <span class="badge bg-primary">Trusted</span>
                    <span class="badge bg-success">Verified</span>
                </div>
            </div>

            <!-- Quick Links Column -->
            <div class="col-lg-2 col-md-6 mb-4"> 
                <h5 class="mb-3 fw-bold" style="color: #4cc9f0;">Quick Links</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="<?= strpos($_SERVER['REQUEST_URI'], '/pages/') !== false ? '../' : '/Travel_Agency_Project/' ?>index.php" class="text-decoration-none link-light">Home</a></li>
                    <li class="mb-2"><a href="#" class="text-decoration-none link-light">Destinations</a></li>
                    <li class="mb-2"><a href="<?= strpos($_SERVER['REQUEST_URI'], '/pages/') !== false ? '' : '/Travel_Agency_Project' ?>/pages/package.php" class="text-decoration-none link-light">Tour Packages</a></li>
                    <li class="mb-2"><a href="<?= strpos($_SERVER['REQUEST_URI'], '/pages/') !== false ? 'review.php' : '/Travel_Agency_Project/pages/review.php' ?>" class="text-decoration-none link-light">Reviews</a></li>
                    <li class="mb-2"><a href="<?= strpos($_SERVER['REQUEST_URI'], '/pages/') !== false ? 'about.php' : '/Travel_Agency_Project/pages/about.php' ?>" class="text-decoration-none link-light">About Us</a></li>
                    <li class="mb-2"><a href="<?= strpos($_SERVER['REQUEST_URI'], '/pages/') !== false ? 'contact.php' : '/Travel_Agency_Project/pages/contact.php' ?>" class="text-decoration-none link-light">Contact Us</a></li>
                </ul>
            </div>
            
            <!-- Support Column -->
            <div class="col-lg-2 col-md-6 mb-4">
                <h5 class="mb-3 fw-bold" style="color: #4cc9f0;">Support</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="#" class="text-decoration-none link-light">FAQs</a></li>
                    <li class="mb-2"><a href="#" class="text-decoration-none link-light">Help Center</a></li>
                    <li class="mb-2"><a href="#" class="text-decoration-none link-light">Privacy Policy</a></li>
                    <li><a href="#" class="text-decoration-none link-light">Terms & Conditions</a></li>
                </ul>
            </div>
            
            <!-- Get In Touch Column -->
            <div class="col-lg-3 col-md-6 mb-4">
                <h5 class="mb-3 fw-bold" style="color: #4cc9f0;">Contact Info</h5>
                <ul class="list-unstyled">
                    <li class="mb-3 d-flex align-items-start">
                        <i class="fas fa-envelope mt-1 me-2" style="color: #4cc9f0;"></i>
                        <a href="mailto:support@goflybd.com" class="text-decoration-none link-light">travelGo@gmail.com</a>
                    </li>
                    <li class="mb-3 d-flex align-items-start">
                        <i class="fas fa-phone-alt mt-1 me-2" style="color: #4cc9f0;"></i>
                        <a href="tel:+8801713289177" class="text-decoration-none link-light">+880 188-4301129</a>
                    </li>
                    <li class="small mt-4" style="color: #a8b2d1;">
                        <i class="fas fa-clock me-2" style="color: #4cc9f0;"></i> Got Question? Call us 9 AM- 06 PM
                    </li>
                </ul>
            </div>

            <!-- Newsletter Column -->
            <div class="col-lg-2 col-md-6 mb-4">
                <h5 class="mb-3 fw-bold" style="color: #4cc9f0;">Newsletter</h5>
                <p class="small mb-3" style="color: #a8b2d1;">Subscribe for travel deals and updates</p>
                <form class="mb-3">
                    <div class="input-group">
                        <input type="email" class="form-control form-control-sm" placeholder="Your email">
                        <button class="btn btn-primary btn-sm" type="submit">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </form>
                <div class="social-icons mt-3">
                    <a href="https://www.facebook.com/" class="text-decoration-none me-3" style="color: #a8b2d1;"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://twitter.com/login?" class="text-decoration-none me-3" style="color: #a8b2d1;"><i class="fab fa-twitter"></i></a>
                    <a href="https://www.linkedin.com/" class="text-decoration-none me-3" style="color: #a8b2d1;"><i class="fab fa-linkedin-in"></i></a>
                    <a href="https://www.instagram.com/" class="text-decoration-none" style="color: #a8b2d1;"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
        
        <!-- Divider -->
        <hr class="my-3" style="border-color: #2a2a3a;">
        
        <!-- Copyright -->
        <div class="row">
            <div class="col-md-6 text-center text-md-start">
                <p class="mb-0 small" style="color: #a8b2d1;">
                    Powered by TravelGo and the team
                </p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <div class="payment-methods">
                    <span class="me-2 small" style="color: #a8b2d1;">We accept:</span>
                    <i class="fab fa-cc-visa me-2" style="color: #a8b2d1;"></i>
                    <i class="fab fa-cc-mastercard me-2" style="color: #a8b2d1;"></i>
                    <i class="fab fa-cc-paypal me-2" style="color: #a8b2d1;"></i>
                    <i class="fab fa-cc-amazon-pay" style="color: #a8b2d1;"></i>
                </div>
            </div>
        </div>
    </div>
</footer>