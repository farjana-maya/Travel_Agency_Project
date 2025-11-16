<?php
date_default_timezone_set('Asia/Dhaka');
require_once __DIR__ . '/../class.user.php';
$user = new USER();

// Dashboard Statistics
$stats = [
    'users' => "SELECT COUNT(*) FROM users WHERE LOWER(TRIM(user_type)) = 'user'",
    'bookings' => "SELECT COUNT(*) FROM bookings",
    'pending' => "SELECT COUNT(*) FROM bookings WHERE status = 'pending'",
    'confirmed' => "SELECT COUNT(*) FROM bookings WHERE status = 'confirmed'",
    'cancelled' => "SELECT COUNT(*) FROM bookings WHERE status = 'cancelled'",
    'packages' => "SELECT COUNT(*) FROM packages",
    'locations' => "SELECT COUNT(*) FROM locations",
    'reviews' => "SELECT COUNT(*) FROM reviews",
    'confirmed_bookings' => "SELECT COUNT(*) FROM bookings WHERE status = 'confirmed'",
    'revenue' => "SELECT COALESCE(SUM(price), 0) FROM bookings WHERE status = 'confirmed'",
];

foreach ($stats as $key => $sql) {
    $stmt = $user->runQuery($sql);
    $stmt->execute();
    $$key = $stmt->fetchColumn() ?? 0;
}

$orders = $confirmed_bookings; // Repurpose for display

// Recent Bookings
$stmt = $user->runQuery("
    SELECT b.*, u.user_name, p.title as package_name
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    LEFT JOIN packages p ON b.package_id = p.id
    ORDER BY b.booking_date DESC
    LIMIT 8
");
$stmt->execute();
$recentBookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

$recentOrders = []; // Use recentBookings for orders section or fetch separately if needed
// Since bookings serve as orders, we can use recentBookings or duplicate
$recentOrders = $recentBookings; // Reuse for now to avoid duplication

// Monthly Revenue Data for Chart
$stmt = $user->runQuery("
    SELECT
        DATE_FORMAT(booking_date, '%Y-%m') as month,
        COALESCE(SUM(price), 0) as monthly_revenue
    FROM bookings
    WHERE status = 'confirmed'
        AND booking_date >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
    GROUP BY DATE_FORMAT(booking_date, '%Y-%m')
    ORDER BY month ASC
");
$stmt->execute();
$monthlyRevenueData = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Prepare data for JavaScript
$revenueLabels = [];
$revenueValues = [];
foreach ($monthlyRevenueData as $data) {
    $revenueLabels[] = date('M Y', strtotime($data['month'] . '-01'));
    $revenueValues[] = (float)$data['monthly_revenue'];
}

// If no data, provide default labels
if (empty($revenueLabels)) {
    $revenueLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];
    $revenueValues = [0, 0, 0, 0, 0, 0];
}
?>

<style>
    :root {
        --primary-color: #1e3a8a;
        --secondary-color: #374151;
        --success-color: #065f46;
        --danger-color: #991b1b;
        --warning-color: #92400e;
        --info-color: #0f766e;
        --light-bg: #f9fafb;
        --border-color: #d1d5db;
        --shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }

    .dashboard-container {
        max-width: 1400px;
        margin: 0 auto;
    }

    .welcome-section {
        background: linear-gradient(135deg, var(--primary-color), #1e40af);
        border-radius: 15px;
        padding: 2rem;
        color: white;
        margin-bottom: 2rem;
        box-shadow: var(--shadow-lg);
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        box-shadow: var(--shadow);
        border-left: 5px solid var(--primary-color);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, rgba(30, 58, 138, 0.1), transparent);
        border-radius: 50%;
        transform: translate(30px, -30px);
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }

    .stat-value {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .stat-label {
        font-size: 0.9rem;
        color: var(--secondary-color);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .charts-section {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .chart-card {
        background: white;
        border-radius: 15px;
        padding: 1rem;
        box-shadow: var(--shadow);
        height: fit-content;
    }

    .chart-container {
        position: relative;
        height: 200px;
        width: 100%;
    }

    .recent-activity {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        box-shadow: var(--shadow);
        margin-bottom: 2rem;
    }

    .activity-item {
        padding: 1rem;
        border-left: 4px solid var(--primary-color);
        background: var(--light-bg);
        border-radius: 8px;
        margin-bottom: 1rem;
        transition: all 0.3s ease;
    }

    .activity-item:hover {
        background: #e5e7eb;
        transform: translateX(5px);
    }

    .activity-header {
        display: flex;
        justify-content: between;
        align-items: center;
        margin-bottom: 0.5rem;
    }

    .activity-user {
        font-weight: 600;
        color: var(--primary-color);
    }

    .activity-time {
        font-size: 0.8rem;
        color: var(--secondary-color);
    }

    .activity-details {
        font-size: 0.9rem;
        color: #374151;
    }

    .status-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
    }

    .badge-pending { background: linear-gradient(135deg, var(--warning-color), #d97706); color: white; }
    .badge-confirmed { background: linear-gradient(135deg, var(--success-color), #059669); color: white; }
    .badge-cancelled { background: linear-gradient(135deg, var(--danger-color), #dc2626); color: white; }

    @media (max-width: 768px) {
        .charts-section {
            grid-template-columns: 1fr;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        .welcome-section {
            padding: 1.5rem;
        }

        .stat-value {
            font-size: 2rem;
        }

        .chart-container {
            height: 180px;
        }

        .chart-card {
            padding: 0.75rem;
        }

        .chart-card h5 {
            font-size: 1rem;
            margin-bottom: 0.5rem;
        }
    }

    @media (max-width: 480px) {
        .chart-container {
            height: 150px;
        }

        .charts-section {
            gap: 1rem;
        }
    }
</style>

<div class="dashboard-container">
    <!-- Welcome Section -->
    <div class="welcome-section">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="display-5 fw-bold mb-2">
                    <i class="fas fa-tachometer-alt me-3"></i>Welcome back, Admin!
                </h1>
                <p class="lead mb-0">Here's what's happening with your travel agency today.</p>
            </div>
            <div class="col-md-4 text-end">
                <div class="d-flex align-items-center justify-content-end">
                    <i class="fas fa-calendar-alt fa-2x me-3 text-white-50"></i>
                    <div>
                        <div class="h5 mb-0"><?php echo date('l'); ?></div>
                        <small class="text-white-50"><?php echo date('F j, Y'); ?></small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, var(--primary-color), #1e40af); color: white;">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-value"><?php echo number_format($users); ?></div>
            <div class="stat-label">Total Users</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, var(--success-color), #059669); color: white;">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="stat-value"><?php echo number_format($bookings); ?></div>
            <div class="stat-label">Total Bookings</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, var(--warning-color), #d97706); color: white;">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-value"><?php echo number_format($pending); ?></div>
            <div class="stat-label">Pending Bookings</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, var(--info-color), #0891b2); color: white;">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-value"><?php echo number_format($confirmed); ?></div>
            <div class="stat-label">Confirmed Bookings</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, var(--danger-color), #dc2626); color: white;">
                <i class="fas fa-times-circle"></i>
            </div>
            <div class="stat-value"><?php echo number_format($cancelled); ?></div>
            <div class="stat-label">Cancelled Bookings</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #7c3aed, #a855f7); color: white;">
                <i class="fas fa-box"></i>
            </div>
            <div class="stat-value"><?php echo number_format($packages); ?></div>
            <div class="stat-label">Total Packages</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #374151, #4b5563); color: white;">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <div class="stat-value"><?php echo number_format($orders); ?></div>
            <div class="stat-label">Confirmed Bookings</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #059669, #0d9488); color: white;">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <div class="stat-value">৳<?php echo number_format($revenue, 2); ?></div>
            <div class="stat-label">Total Revenue</div>
        </div>
    </div>

    <!-- Charts and Recent Activity -->
    <div class="charts-section">
        <!-- Booking Status Chart -->
        <div class="chart-card">
            <h5 class="mb-3">
                <i class="fas fa-chart-bar me-2 text-primary"></i>Booking Status Overview
            </h5>
            <div class="chart-container">
                <canvas id="bookingChart"></canvas>
            </div>
        </div>

        <!-- Revenue Chart -->
        <div class="chart-card">
            <h5 class="mb-3">
                <i class="fas fa-chart-line me-2 text-success"></i>Monthly Revenue Trend
            </h5>
            <div class="chart-container">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="recent-activity">
        <h5 class="mb-4">
            <i class="fas fa-history me-2 text-primary"></i>Recent Activity
        </h5>

        <div class="row">
            <!-- Recent Bookings -->
            <div class="col-md-6">
                <h6 class="text-secondary mb-3">
                    <i class="fas fa-calendar-check me-2"></i>Recent Bookings
                </h6>
                <?php if (empty($recentBookings)): ?>
                    <p class="text-muted">No recent bookings</p>
                <?php else: ?>
                    <?php foreach ($recentBookings as $booking): ?>
                        <div class="activity-item">
                            <div class="activity-header">
                                <span class="activity-user"><?php echo htmlspecialchars($booking['user_name']); ?></span>
                                <small class="activity-time"><?php echo date('M d, H:i', strtotime($booking['booking_date'])); ?></small>
                            </div>
                            <div class="activity-details">
                                Booked: <?php echo htmlspecialchars($booking['package_name'] ?? 'Package'); ?>
                                <span class="status-badge badge-<?php echo $booking['status']; ?> ms-2">
                                    <?php echo ucfirst($booking['status']); ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Recent Orders -->
            <div class="col-md-6">
                <h6 class="text-secondary mb-3">
                    <i class="fas fa-shopping-cart me-2"></i>Recent Orders
                </h6>
                <?php if (empty($recentOrders)): ?>
                    <p class="text-muted">No recent bookings</p>
                <?php else: ?>
                    <?php foreach ($recentOrders as $order): ?>
                        <div class="activity-item">
                            <div class="activity-header">
                                <span class="activity-user"><?php echo htmlspecialchars($order['user_name']); ?></span>
                                <small class="activity-time"><?php echo date('M d, H:i', strtotime($order['booking_date'])); ?></small>
                            </div>
                            <div class="activity-details">
                                Booked: <?php echo htmlspecialchars($order['package_name'] ?? 'Package'); ?> -
                                ৳<?php echo number_format($order['price'], 2); ?>
                                <span class="status-badge badge-<?php echo $order['status']; ?> ms-2">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Booking Status Chart
    const bookingCtx = document.getElementById('bookingChart').getContext('2d');
    new Chart(bookingCtx, {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'Confirmed', 'Cancelled'],
            datasets: [{
                data: [<?php echo $pending; ?>, <?php echo $confirmed; ?>, <?php echo $cancelled; ?>],
                backgroundColor: [
                    'rgba(146, 64, 14, 0.8)',
                    'rgba(6, 95, 70, 0.8)',
                    'rgba(153, 27, 27, 0.8)'
                ],
                borderColor: [
                    'rgba(146, 64, 14, 1)',
                    'rgba(6, 95, 70, 1)',
                    'rgba(153, 27, 27, 1)'
                ],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true
                    }
                }
            }
        }
    });

    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: [<?php echo '"' . implode('","', $revenueLabels) . '"'; ?>],
            datasets: [{
                label: 'Revenue (৳)',
                data: [<?php echo implode(',', $revenueValues); ?>],
                borderColor: 'rgba(6, 95, 70, 1)',
                backgroundColor: 'rgba(6, 95, 70, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '৳' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });

    // Add animation on page load
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.stat-card');
        cards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            setTimeout(() => {
                card.style.transition = 'all 0.5s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 100);
        });
    });
</script>
