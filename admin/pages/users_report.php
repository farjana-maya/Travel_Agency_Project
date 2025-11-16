<?php
//session_start();
if (!isset($_SESSION['user_session']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/../class.user.php';
$user = new USER();

// Fetch all users with booking stats
$stmt = $user->runQuery("
    SELECT
        u.id, u.user_name, u.f_name, u.l_name, u.contact, u.user_email, u.gender, u.user_type, u.status, u.is_active, u.created_at,
        COUNT(b.id) AS total_bookings,
        COALESCE(SUM(b.price),0) AS total_spent
    FROM users u
    LEFT JOIN bookings b ON u.id = b.user_id
    GROUP BY u.id
    ORDER BY u.created_at DESC
");
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate metrics
$total_admins = count(array_filter($users, fn($u) => $u['user_type'] === 'admin'));
$total_user_role = count(array_filter($users, fn($u) => $u['user_type'] === 'user'));
$total_bookings = array_sum(array_column($users, 'total_bookings'));
$total_revenue = array_sum(array_column($users, 'total_spent'));

// Fetch user registrations over time (last 12 months)
$registration_stmt = $user->runQuery("
    SELECT
        DATE_FORMAT(created_at, '%Y-%m') AS month,
        COUNT(*) AS registrations
    FROM users
    WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
    GROUP BY month
    ORDER BY month ASC
");
$registration_stmt->execute();
$registrations = $registration_stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch roles distribution
$roles_stmt = $user->runQuery("SELECT user_type, COUNT(*) AS count FROM users GROUP BY user_type");
$roles_stmt->execute();
$roles_data = $roles_stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch top users by bookings
$top_users_stmt = $user->runQuery("
    SELECT u.user_name, COUNT(b.id) AS total_bookings
    FROM users u
    LEFT JOIN bookings b ON u.id = b.user_id
    GROUP BY u.id
    ORDER BY total_bookings DESC
    LIMIT 5
");
$top_users_stmt->execute();
$top_users = $top_users_stmt->fetchAll(PDO::FETCH_ASSOC);

// Prepare data for JS
$registration_labels = array_column($registrations, 'month');
$registration_counts = array_column($registrations, 'registrations');

$roles_labels = array_column($roles_data, 'user_type');
$roles_counts = array_column($roles_data, 'count');

$top_users_labels = array_column($top_users, 'user_name');
$top_users_bookings = array_column($top_users, 'total_bookings');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users Report - Admin Panel</title>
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

        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-active {
            background: linear-gradient(135deg, var(--success-color), #059669);
            color: white;
        }

        .status-inactive {
            background: linear-gradient(135deg, var(--danger-color), #dc2626);
            color: white;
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
                <i class="fas fa-user-chart me-3"></i>Users Report
            </h1>
            <p class="mb-0 opacity-75">Comprehensive user analytics and insights</p>
        </div>
        <a href="index.php?page=dashboard" class="btn btn-light">
            <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
        </a>
    </div>

    <!-- Metrics Cards -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="metric-card">
                <div class="metric-value"><?php echo $total_admins; ?></div>
                <div class="metric-label">Total Admin</div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="metric-card">
                <div class="metric-value"><?php echo $total_user_role; ?></div>
                <div class="metric-label">Total user</div>
            </div>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="search-filters">
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-bold">
                    <i class="fas fa-search me-1"></i>Search Users
                </label>
                <input type="text" class="form-control search-input" id="searchInput" placeholder="Search by name, email, or username...">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold">
                    <i class="fas fa-filter me-1"></i>Filter by Role
                </label>
                <select class="form-select filter-select" id="roleFilter">
                    <option value="">All Roles</option>
                    <option value="admin">Admin</option>
                    <option value="manager">Manager</option>
                    <option value="moderator">Moderator</option>
                    <option value="user">User</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold">
                    <i class="fas fa-info-circle me-1"></i>Filter by Status
                </label>
                <select class="form-select filter-select" id="statusFilter">
                    <option value="">All Statuses</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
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
            <i class="fas fa-table me-2"></i>User Details
        </h5>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Username</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Contact</th>
                    <th>Gender</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Registered</th>
                    <th>Total Bookings</th>
                    <th>Total Spent (৳)</th>
                </tr>
            </thead>
            <tbody id="usersTableBody">
                <?php if (count($users) > 0): ?>
                    <?php foreach ($users as $i => $u): ?>
                        <tr data-name="<?php echo htmlspecialchars(strtolower($u['user_name'] . ' ' . $u['f_name'] . ' ' . $u['l_name'])); ?>" data-email="<?php echo htmlspecialchars(strtolower($u['user_email'])); ?>" data-role="<?php echo $u['user_type']; ?>" data-status="<?php echo $u['status']; ?>">
                            <td><?php echo $i + 1; ?></td>
                            <td><?php echo htmlspecialchars($u['user_name']); ?></td>
                            <td><?php echo htmlspecialchars(trim($u['f_name'] . ' ' . $u['l_name'])); ?></td>
                            <td><?php echo htmlspecialchars($u['user_email']); ?></td>
                            <td><?php echo htmlspecialchars($u['contact']); ?></td>
                            <td><?php echo htmlspecialchars($u['gender']); ?></td>
                            <td><?php echo htmlspecialchars($u['user_type']); ?></td>
                            <td><span class="status-badge status-<?php echo $u['status']; ?>"><?php echo ucfirst($u['status']); ?></span></td>
                            <td><?php echo htmlspecialchars($u['created_at']); ?></td>
                            <td><?php echo $u['total_bookings']; ?></td>
                            <td>৳<?php echo number_format($u['total_spent'], 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="11" class="text-center">No users found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Charts Row -->
    <div class="row">
        <div class="col-lg-6">
            <div class="chart-container">
                <h5 class="chart-title">
                    <i class="fas fa-chart-pie me-2"></i>User Roles Distribution
                </h5>
                <canvas id="rolesChart"></canvas>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="chart-container">
                <h5 class="chart-title">
                    <i class="fas fa-chart-bar me-2"></i>Top Users by Bookings
                </h5>
                <canvas id="topUsersChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Registration Chart at Bottom -->
    <div class="row">
        <div class="col-12">
            <div class="chart-container">
                <h5 class="chart-title">
                    <i class="fas fa-chart-line me-2"></i>User Registrations (Last 12 Months)
                </h5>
                <canvas id="registrationChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Roles Distribution Chart
    const rolesCtx = document.getElementById('rolesChart').getContext('2d');
    new Chart(rolesCtx, {
        type: 'pie',
        data: {
            labels: <?php echo json_encode($roles_labels); ?>,
            datasets: [{
                data: <?php echo json_encode($roles_counts); ?>,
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

    // Top Users Chart
    const topUsersCtx = document.getElementById('topUsersChart').getContext('2d');
    new Chart(topUsersCtx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($top_users_labels); ?>,
            datasets: [{
                label: 'Total Bookings',
                data: <?php echo json_encode($top_users_bookings); ?>,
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

    // Registration Chart
    const regCtx = document.getElementById('registrationChart').getContext('2d');
    new Chart(regCtx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($registration_labels); ?>,
            datasets: [{
                label: 'Registrations',
                data: <?php echo json_encode($registration_counts); ?>,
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
    document.getElementById('searchInput').addEventListener('input', filterUsers);
    document.getElementById('roleFilter').addEventListener('change', filterUsers);
    document.getElementById('statusFilter').addEventListener('change', filterUsers);

    function filterUsers() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        const roleFilter = document.getElementById('roleFilter').value;
        const statusFilter = document.getElementById('statusFilter').value;
        const rows = document.querySelectorAll('#usersTableBody tr');

        rows.forEach(row => {
            const name = row.dataset.name;
            const email = row.dataset.email;
            const role = row.dataset.role;
            const status = row.dataset.status;

            let show = true;

            // Search filter
            if (searchTerm && !name.includes(searchTerm) && !email.includes(searchTerm)) {
                show = false;
            }

            // Role filter
            if (roleFilter && role !== roleFilter) {
                show = false;
            }

            // Status filter
            if (statusFilter && status !== statusFilter) {
                show = false;
            }

            row.style.display = show ? '' : 'none';
        });
    }

    function resetFilters() {
        document.getElementById('searchInput').value = '';
        document.getElementById('roleFilter').value = '';
        document.getElementById('statusFilter').value = '';
        filterUsers();
    }
</script>
</body>
</html>
