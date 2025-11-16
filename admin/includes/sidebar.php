<div class="col-lg-2 col-md-3 sidebar">
    <div class="p-3">
        <h5 class="text-center mb-4 text-secondary fw-bold">
            <i class="fas fa-plane me-2"></i>Navigation
        </h5>
        <ul class="nav flex-column">
            <li class="nav-item mb-2">
                <a class="nav-link <?php if((isset($_GET['page']) && $_GET['page'] == 'dashboard') || !isset($_GET['page'])) echo 'active'; ?>" href="index.php?page=dashboard">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </li>

            <li class="nav-item mb-2">
                <a class="nav-link <?php if(isset($_GET['page']) && $_GET['page'] == 'bookings') echo 'active'; ?>" href="index.php?page=bookings">
                    <i class="fas fa-calendar-check"></i> Manage Bookings
                </a>
            </li>

            <li class="nav-item mb-2">
                <a class="nav-link <?php if(isset($_GET['page']) && $_GET['page'] == 'orders') echo 'active'; ?>" href="index.php?page=orders">
                    <i class="fas fa-shopping-cart"></i> Manage Orders
                </a>
            </li>

            <li class="nav-item mb-2">
                <a class="nav-link <?php if(isset($_GET['page']) && $_GET['page'] == 'packages') echo 'active'; ?>" href="index.php?page=packages">
                    <i class="fas fa-box"></i> Manage Packages
                </a>
            </li>

            <li class="nav-item mb-2">
                <a class="nav-link <?php if(isset($_GET['page']) && $_GET['page'] == 'users') echo 'active'; ?>" href="index.php?page=users">
                    <i class="fas fa-users"></i> Users
                </a>
            </li>

            <li class="nav-item mb-2">
                <a class="nav-link <?php if(isset($_GET['page']) && $_GET['page'] == 'message') echo 'active'; ?>" href="index.php?page=message">
                    <i class="fas fa-envelope"></i> Messages
                </a>
            </li>

            <li class="nav-item mb-2">
                <a class="nav-link <?php if(isset($_GET['page']) && $_GET['page'] == 'reviews') echo 'active'; ?>" href="index.php?page=reviews">
                    <i class="fas fa-star"></i> Reviews & Feedback
                </a>
            </li>

            <li class="nav-item mb-2">
                <a class="nav-link <?php if(strpos(isset($_GET['page']) ? $_GET['page'] : '', 'payment') !== false) echo 'active'; ?>" data-bs-toggle="collapse" href="#paymentMenu" role="button" aria-expanded="<?php echo strpos(isset($_GET['page']) ? $_GET['page'] : '', 'payment') !== false ? 'true' : 'false'; ?>" aria-controls="paymentMenu">
                    <i class="fas fa-credit-card"></i> Payment Methods
                    <i class="fas fa-chevron-down float-end mt-1"></i>
                </a>
                <div class="collapse <?php if(strpos(isset($_GET['page']) ? $_GET['page'] : '', 'payment') !== false) echo 'show'; ?>" id="paymentMenu">
                    <ul class="nav flex-column ms-3 mt-2">
                        <li class="nav-item mb-1">
                            <a class="nav-link <?php if(isset($_GET['page']) && $_GET['page'] == 'cash_payment_report') echo 'active'; ?>" href="index.php?page=cash_payment_report">
                                <i class="fas fa-money-bill-wave"></i> Cash on Delivery
                            </a>
                        </li>
                        <li class="nav-item mb-1">
                            <a class="nav-link <?php if(isset($_GET['page']) && $_GET['page'] == 'debit_credit_payment') echo 'active'; ?>" href="index.php?page=debit_credit_payment">
                                <i class="fas fa-credit-card"></i> Credit/Debit Card
                            </a>
                        </li>
                        <li class="nav-item mb-1">
                            <a class="nav-link <?php if(isset($_GET['page']) && $_GET['page'] == 'rocket_payment') echo 'active'; ?>" href="index.php?page=rocket_payment">
                                <i class="fas fa-mobile-alt"></i> Rocket Payment
                            </a>
                        </li>
                        <li class="nav-item mb-1">
                            <a class="nav-link <?php if(isset($_GET['page']) && $_GET['page'] == 'payment_methods/cheque') echo 'active'; ?>" href="index.php?page=payment_methods/cheque">
                                <i class="fas fa-file-invoice-dollar"></i> Cheque Payment
                            </a>
                        </li>
                        <li class="nav-item mb-1">
                            <a class="nav-link <?php if(isset($_GET['page']) && $_GET['page'] == 'payment_methods/bank_transfer') echo 'active'; ?>" href="index.php?page=payment_methods/bank_transfer">
                                <i class="fas fa-university"></i> Bank Transfer
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <li class="nav-item mb-2">
                <a class="nav-link <?php if(strpos(isset($_GET['page']) ? $_GET['page'] : '', 'admins/') !== false) echo 'active'; ?>" data-bs-toggle="collapse" href="#adminMenu" role="button" aria-expanded="<?php echo strpos(isset($_GET['page']) ? $_GET['page'] : '', 'admins/') !== false ? 'true' : 'false'; ?>" aria-controls="adminMenu">
                    <i class="fas fa-user-cog"></i> Admin Settings
                    <i class="fas fa-chevron-down float-end mt-1"></i>
                </a>
                <div class="collapse <?php if(strpos(isset($_GET['page']) ? $_GET['page'] : '', 'admins/') !== false) echo 'show'; ?>" id="adminMenu">
                    <ul class="nav flex-column ms-3 mt-2">
                        <li class="nav-item mb-1">
                            <a class="nav-link <?php if(isset($_GET['page']) && $_GET['page'] == 'admins/change_password') echo 'active'; ?>" href="index.php?page=admins/change_password">
                                <i class="fas fa-key"></i> Change Password
                            </a>
                        </li>
                        <li class="nav-item mb-1">
                            <a class="nav-link <?php if(isset($_GET['page']) && $_GET['page'] == 'admins/updates') echo 'active'; ?>" href="index.php?page=admins/updates">
                                <i class="fas fa-user-edit"></i> Update Profile
                            </a>
                        </li>
                        <li class="nav-item mb-1">
                            <a class="nav-link <?php if(isset($_GET['page']) && $_GET['page'] == 'admins/manages') echo 'active'; ?>" href="index.php?page=admins/manages">
                                <i class="fas fa-users-cog"></i> Manage Admins
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <li class="nav-item mb-2">
                <a class="nav-link <?php if(strpos(isset($_GET['page']) ? $_GET['page'] : '', 'report') !== false) echo 'active'; ?>" data-bs-toggle="collapse" href="#reportMenu" role="button" aria-expanded="<?php echo strpos(isset($_GET['page']) ? $_GET['page'] : '', 'report') !== false ? 'true' : 'false'; ?>" aria-controls="reportMenu">
                    <i class="fas fa-chart-bar"></i> Reports
                    <i class="fas fa-chevron-down float-end mt-1"></i>
                </a>
                <div class="collapse <?php if(strpos(isset($_GET['page']) ? $_GET['page'] : '', 'report') !== false) echo 'show'; ?>" id="reportMenu">
                    <ul class="nav flex-column ms-3 mt-2">
                        <li class="nav-item mb-1">
                            <a class="nav-link <?php if(isset($_GET['page']) && $_GET['page'] == 'booking_report') echo 'active'; ?>" href="index.php?page=booking_report">
                                <i class="fas fa-chart-bar"></i> Booking Report
                            </a>
                        </li>
                        <li class="nav-item mb-1">
                            <a class="nav-link <?php if(isset($_GET['page']) && $_GET['page'] == 'users_report') echo 'active'; ?>" href="index.php?page=users_report">
                                <i class="fas fa-user"></i> User Reports
                            </a>
                        </li>
                        <li class="nav-item mb-1">
                            <a class="nav-link <?php if(isset($_GET['page']) && $_GET['page'] == 'package_report') echo 'active'; ?>" href="index.php?page=package_report">
                                <i class="fas fa-boxes"></i> Package Reports
                            </a>
                        </li>
                        <li class="nav-item mb-1">
                            <a class="nav-link <?php if(isset($_GET['page']) && $_GET['page'] == 'payment_report') echo 'active'; ?>" href="index.php?page=payment_report">
                                <i class="fas fa-money-check"></i> Payment Reports
                            </a>
                        </li>
                        <li class="nav-item mb-1">
                            <a class="nav-link <?php if(isset($_GET['page']) && $_GET['page'] == 'review_report') echo 'active'; ?>" href="index.php?page=review_report">
                                <i class="fas fa-comments"></i> Review Reports
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <hr class="my-3">

            <li class="nav-item">
                <a class="nav-link text-danger" href="index.php?page=logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </li>
        </ul>
    </div>
</div>

<script>
function toggleSidebar() {
    const sidebar = document.querySelector('.sidebar');
    sidebar.classList.toggle('show');
}

// Close sidebar when clicking outside on mobile
document.addEventListener('click', function(event) {
    const sidebar = document.querySelector('.sidebar');
    const toggleBtn = document.querySelector('.navbar .btn-outline-light');

    if (!sidebar.contains(event.target) && !toggleBtn.contains(event.target) && window.innerWidth < 992) {
        sidebar.classList.remove('show');
    }
});
</script>
