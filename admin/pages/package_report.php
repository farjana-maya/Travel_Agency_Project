<?php
//session_start();
if (!isset($_SESSION['user_session']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/../class.user.php';
$user = new USER();

// Fetch package report: package info, total bookings, total revenue
$stmt = $user->runQuery("
    SELECT
        p.id,
        p.title,
        p.price,
        p.duration,
        p.package_type,
        COUNT(b.id) AS total_bookings,
        COALESCE(SUM(b.price), 0) AS total_revenue
    FROM packages p
    LEFT JOIN bookings b ON p.id = b.package_id
    GROUP BY p.id, p.title, p.price, p.duration, p.package_type
    ORDER BY total_bookings DESC, p.title ASC
");
$stmt->execute();
$packages = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate metrics
$total_packages = count($packages);
$total_bookings = array_sum(array_column($packages, 'total_bookings'));
$total_revenue = array_sum(array_column($packages, 'total_revenue'));

// Prepare data for charts
$package_titles = array_column($packages, 'title');
$package_bookings = array_column($packages, 'total_bookings');
$package_revenue = array_column($packages, 'total_revenue');

// Package types distribution
$types_stmt = $user->runQuery("SELECT package_type, COUNT(*) AS count FROM packages GROUP BY package_type");
$types_stmt->execute();
$types_data = $types_stmt->fetchAll(PDO::FETCH_ASSOC);
$types_labels = array_column($types_data, 'package_type');
$types_counts = array_column($types_data, 'count');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Package Report - Admin Panel</title>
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

        .search-filters {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow);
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
                <i class="fas fa-boxes me-3"></i>Package Report
            </h1>
            <p class="mb-0 opacity-75">Comprehensive package analytics and insights</p>
        </div>
        <a href="index.php?page=dashboard" class="btn btn-light">
            <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
        </a>
    </div>

    <!-- Metrics Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="metric-card">
                <div class="metric-value"><?php echo $total_packages; ?></div>
                <div class="metric-label">Total Packages</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="metric-card">
                <div class="metric-value"><?php echo $total_bookings; ?></div>
                <div class="metric-label">Total Bookings</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="metric-card">
                <div class="metric-value">৳<?php echo number_format($total_revenue, 2); ?></div>
                <div class="metric-label">Total Revenue</div>
            </div>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="search-filters">
        <div class="row g-3 align-items-end">
            <div class="col-md-6">
                <label class="form-label fw-bold">
                    <i class="fas fa-search me-1"></i>Search Packages
                </label>
                <input type="text" class="form-control search-input" id="searchInput" placeholder="Search by package title...">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">
                    <i class="fas fa-filter me-1"></i>Filter by Type
                </label>
                <select class="form-select filter-select" id="typeFilter">
                    <option value="">All Types</option>
                    <option value="domestic">Domestic</option>
                    <option value="international">International</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-outline-secondary w-100" onclick="resetFilters()">
                    <i class="fas fa-undo me-1"></i>Reset
                </button>
            </div>
        </div>
    </div>

    <!-- Detailed Table -->
    <div class="table-container">
        <h5 class="chart-title">
            <i class="fas fa-table me-2"></i>Package Details
        </h5>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Package Title</th>
                    <th>Type</th>
                    <th>Duration</th>
                    <th>Price (৳)</th>
                    <th>Total Bookings</th>
                    <th>Total Revenue (৳)</th>
                </tr>
            </thead>
            <tbody id="packagesTableBody">
                <?php if (count($packages) > 0): ?>
                    <?php foreach ($packages as $i => $pkg): ?>
                        <tr data-title="<?php echo htmlspecialchars(strtolower($pkg['title'])); ?>" data-type="<?php echo $pkg['package_type']; ?>">
                            <td><?php echo $i + 1; ?></td>
                            <td><?php echo htmlspecialchars($pkg['title']); ?></td>
                            <td><?php echo htmlspecialchars($pkg['package_type']); ?></td>
                            <td><?php echo htmlspecialchars($pkg['duration']); ?></td>
                            <td>৳<?php echo number_format($pkg['price'], 2); ?></td>
                            <td><?php echo $pkg['total_bookings']; ?></td>
                            <td>৳<?php echo number_format($pkg['total_revenue'], 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="7" class="text-center">No packages found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Charts Row -->
    <div class="row">
        <div class="col-lg-6">
            <div class="chart-container">
                <h5 class="chart-title">
                    <i class="fas fa-chart-pie me-2"></i>Package Types Distribution
                </h5>
                <canvas id="typesChart"></canvas>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="chart-container">
                <h5 class="chart-title">
                    <i class="fas fa-chart-bar me-2"></i>Top Packages by Bookings
                </h5>
                <canvas id="bookingsChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Revenue Chart -->
    <div class="row">
        <div class="col-12">
            <div class="chart-container">
                <h5 class="chart-title">
                    <i class="fas fa-chart-line me-2"></i>Package Revenue
                </h5>
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Types Distribution Chart
    const typesCtx = document.getElementById('typesChart').getContext('2d');
    new Chart(typesCtx, {
        type: 'pie',
        data: {
            labels: <?php echo json_encode($types_labels); ?>,
            datasets: [{
                data: <?php echo json_encode($types_counts); ?>,
                backgroundColor: [
                    'rgba(30, 58, 138, 0.8)',
                    'rgba(6, 95, 70, 0.8)',
                    'rgba(146, 64, 14, 0.8)',
                    'rgba(15, 118, 110, 0.8)',
                    'rgba(153, 27, 27, 0.8)'
                ],
                borderColor: [
                    'rgba(30, 58, 138, 1)',
                    'rgba(6, 95, 70, 1)',
                    'rgba(146, 64, 14, 1)',
                    'rgba(15, 118, 110, 1)',
                    'rgba(153, 27, 27, 1)'
                ],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Bookings Chart
    const bookingsCtx = document.getElementById('bookingsChart').getContext('2d');
    new Chart(bookingsCtx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode(array_slice($package_titles, 0, 10)); ?>,
            datasets: [{
                label: 'Total Bookings',
                data: <?php echo json_encode(array_slice($package_bookings, 0, 10)); ?>,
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

    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($package_titles); ?>,
            datasets: [{
                label: 'Total Revenue (৳)',
                data: <?php echo json_encode($package_revenue); ?>,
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

    // Search and Filter Functionality
    document.getElementById('searchInput').addEventListener('input', filterPackages);
    document.getElementById('typeFilter').addEventListener('change', filterPackages);

    function filterPackages() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        const typeFilter = document.getElementById('typeFilter').value.toLowerCase();
        const rows = document.querySelectorAll('#packagesTableBody tr');

        rows.forEach(row => {
            const title = row.dataset.title;
            const type = row.dataset.type.toLowerCase();

            let show = true;

            // Search filter
            if (searchTerm && !title.includes(searchTerm)) {
                show = false;
            }

            // Type filter
            if (typeFilter && type !== typeFilter) {
                show = false;
            }

            row.style.display = show ? '' : 'none';
        });
    }

    function resetFilters() {
        document.getElementById('searchInput').value = '';
        document.getElementById('typeFilter').value = '';
        filterPackages();
    }
</script>
</body>
</html>
