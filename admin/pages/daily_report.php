<?php
//session_start();
if (!isset($_SESSION['user_session']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/../class.user.php';
$user = new USER();

// Fetch daily booking report: group by booking_date (date only)
$stmt = $user->runQuery("
    SELECT
        DATE(booking_date) AS booking_day,
        COUNT(*) AS total_bookings,
        SUM(price) AS total_revenue
    FROM bookings
    GROUP BY booking_day
    ORDER BY booking_day DESC
");
$stmt->execute();
$daily = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch status distribution
$status_stmt = $user->runQuery("
    SELECT status, COUNT(*) AS count
    FROM bookings
    GROUP BY status
");
$status_stmt->execute();
$status_data = $status_stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch monthly bookings for last 12 months
$monthly_stmt = $user->runQuery("
    SELECT
        DATE_FORMAT(booking_date, '%Y-%m') AS month,
        COUNT(*) AS total_bookings,
        SUM(price) AS total_revenue
    FROM bookings
    WHERE booking_date >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
    GROUP BY month
    ORDER BY month ASC
");
$monthly_stmt->execute();
$monthly = $monthly_stmt->fetchAll(PDO::FETCH_ASSOC);

// Prepare data for JS
$daily_labels = array_column($daily, 'booking_day');
$daily_bookings = array_column($daily, 'total_bookings');
$daily_revenue = array_column($daily, 'total_revenue');

$monthly_labels = array_column($monthly, 'month');
$monthly_bookings = array_column($monthly, 'total_bookings');
$monthly_revenue = array_column($monthly, 'total_revenue');

$status_labels = array_column($status_data, 'status');
$status_counts = array_column($status_data, 'count');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Report - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

        .report-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .page-header {
            background: linear-gradient(135deg, var(--primary-color), #1e40af);
            color: white;
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
            box-shadow: var(--shadow-lg);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .page-header h1 {
            margin: 0;
            font-size: 2rem;
            font-weight: 700;
        }

        .chart-container {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow);
        }

        .chart-title {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 1rem;
            text-align: center;
        }

        .table-container {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: var(--shadow);
            overflow-x: auto;
        }

        .table {
            margin-bottom: 0;
        }

        .table th {
            background: linear-gradient(135deg, var(--primary-color), #1e40af);
            color: white;
            border: none;
            padding: 1rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table td {
            padding: 1rem;
            vertical-align: middle;
            border-color: var(--border-color);
        }

        .table tbody tr {
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            background: var(--light-bg);
        }

        .metric-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: var(--shadow);
            text-align: center;
            margin-bottom: 2rem;
        }

        .metric-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-color);
        }

        .metric-label {
            color: var(--secondary-color);
            font-weight: 500;
        }

        @media (max-width: 768px) {
            .page-header {
                flex-direction: column;
                text-align: center;
            }

            .chart-container {
                padding: 1rem;
            }

            .table-container {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>

<div class="report-container">
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1>
                <i class="fas fa-chart-bar me-3"></i>Booking Report
            </h1>
            <p class="mb-0 opacity-75">Comprehensive booking analytics and insights</p>
        </div>
        <a href="index.php?page=dashboard" class="btn btn-light">
            <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
        </a>
    </div>

    <!-- Metrics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="metric-card">
                <div class="metric-value"><?php echo array_sum($daily_bookings); ?></div>
                <div class="metric-label">Total Bookings</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="metric-card">
                <div class="metric-value">৳<?php echo number_format(array_sum($daily_revenue), 2); ?></div>
                <div class="metric-label">Total Revenue</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="metric-card">
                <div class="metric-value"><?php echo count($daily); ?></div>
                <div class="metric-label">Active Days</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="metric-card">
                <div class="metric-value">৳<?php echo count($daily) > 0 ? number_format(array_sum($daily_revenue) / count($daily), 2) : '0.00'; ?></div>
                <div class="metric-label">Avg Daily Revenue</div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row">
        <div class="col-lg-6">
            <div class="chart-container">
                <h5 class="chart-title">
                    <i class="fas fa-calendar-day me-2"></i>Daily Bookings
                </h5>
                <canvas id="dailyBookingsChart"></canvas>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="chart-container">
                <h5 class="chart-title">
                    <i class="fas fa-chart-pie me-2"></i>Booking Status Distribution
                </h5>
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="chart-container">
                <h5 class="chart-title">
                    <i class="fas fa-chart-line me-2"></i>Monthly Revenue Trend
                </h5>
                <canvas id="monthlyRevenueChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Detailed Table -->
    <div class="table-container">
        <h5 class="chart-title">
            <i class="fas fa-table me-2"></i>Daily Booking Details
        </h5>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Date</th>
                    <th>Total Bookings</th>
                    <th>Total Revenue (৳)</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($daily) > 0): ?>
                    <?php foreach ($daily as $i => $row): ?>
                        <tr>
                            <td><?php echo $i + 1; ?></td>
                            <td><?php echo htmlspecialchars($row['booking_day']); ?></td>
                            <td><?php echo $row['total_bookings']; ?></td>
                            <td>৳<?php echo number_format($row['total_revenue'], 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="4" class="text-center">No bookings found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Daily Bookings Bar Chart
    const dailyCtx = document.getElementById('dailyBookingsChart').getContext('2d');
    new Chart(dailyCtx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($daily_labels); ?>,
            datasets: [{
                label: 'Bookings',
                data: <?php echo json_encode($daily_bookings); ?>,
                backgroundColor: 'rgba(30, 58, 138, 0.8)',
                borderColor: 'rgba(30, 58, 138, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Status Distribution Pie Chart
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'pie',
        data: {
            labels: <?php echo json_encode($status_labels); ?>,
            datasets: [{
                data: <?php echo json_encode($status_counts); ?>,
                backgroundColor: [
                    'rgba(6, 95, 70, 0.8)',  // confirmed
                    'rgba(217, 119, 6, 0.8)', // pending
                    'rgba(220, 38, 38, 0.8)'  // cancelled
                ],
                borderColor: [
                    'rgba(6, 95, 70, 1)',
                    'rgba(217, 119, 6, 1)',
                    'rgba(220, 38, 38, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true
        }
    });

    // Monthly Revenue Line Chart
    const monthlyCtx = document.getElementById('monthlyRevenueChart').getContext('2d');
    new Chart(monthlyCtx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($monthly_labels); ?>,
            datasets: [{
                label: 'Revenue (৳)',
                data: <?php echo json_encode($monthly_revenue); ?>,
                backgroundColor: 'rgba(15, 118, 110, 0.2)',
                borderColor: 'rgba(15, 118, 110, 1)',
                borderWidth: 2,
                fill: true
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
</body>
</html>
