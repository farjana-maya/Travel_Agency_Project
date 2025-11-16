<?php
// filepath: c:\xampp\htdocs\WEB-64\2-07-25\Travel_Agency_Project\admin\pages\orders.php

// Remove session_start() as session is already started in index.php
if (!isset($_SESSION['user_session']) || !in_array($_SESSION['user_type'], ['admin', 'manager', 'moderator'])) {
    header("Location: ../login.php");
    exit();
}

require_once __DIR__ . '/../class.user.php';
$user = new USER();


// Handle booking status update
if (isset($_POST['update_status']) && isset($_POST['booking_id']) && isset($_POST['status'])) {
    $booking_id = intval($_POST['booking_id']);
    $status = $_POST['status'];

    $update_stmt = $user->runQuery("UPDATE bookings SET status = ? WHERE id = ?");
    $update_stmt->execute([$status, $booking_id]);

    header("Location: index.php?page=orders&updated=1");
    exit();
}

// Fetch bookings with user details (package info denormalized in bookings)
$query = "
    SELECT
        b.*,
        u.user_name,
        u.user_email
    FROM bookings b
    LEFT JOIN users u ON b.user_id = u.id
    ORDER BY b.booking_date DESC
";

$stmt = $user->runQuery($query);
$stmt->execute();
$booking_records = $stmt->fetchAll(PDO::FETCH_ASSOC);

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

// Get recent bookings for activity section
$recent_stmt = $user->runQuery("
    SELECT b.*, u.user_name, p.title as package_name
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    LEFT JOIN packages p ON b.package_id = p.id
    ORDER BY b.booking_date DESC
    LIMIT 5
");
$recent_stmt->execute();
$recent_bookings = $recent_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
        :root {
            --primary-color: #2563eb;
            --secondary-color: #64748b;
            --success-color: #10b981;
            --danger-color: #ef4444;
            --warning-color: #f59e0b;
            --info-color: #06b6d4;
            --light-bg: #f8fafc;
            --border-color: #e2e8f0;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .orders-container {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 2rem;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: var(--shadow-lg);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .page-header {
            text-align: center;
            margin-bottom: 2rem;
            padding: 2rem;
            background: linear-gradient(135deg, var(--primary-color), #1d4ed8);
            border-radius: 15px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .page-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="50" cy="10" r="0.5" fill="rgba(255,255,255,0.05)"/><circle cx="10" cy="60" r="0.5" fill="rgba(255,255,255,0.05)"/><circle cx="90" cy="40" r="0.5" fill="rgba(255,255,255,0.05)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }

        .page-header h1 {
            margin: 0;
            font-size: 2.5rem;
            font-weight: 700;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 1;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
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

        .recent-activity {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: var(--shadow);
            margin-top: 2rem;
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
            justify-content: space-between;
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
        .badge-processing { background: linear-gradient(135deg, var(--info-color), #0891b2); color: white; }

        .orders-table {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        .table {
            margin: 0;
        }

        .table thead th {
            background: linear-gradient(135deg, var(--primary-color), #1d4ed8);
            color: white;
            border: none;
            padding: 1rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table tbody tr {
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            background-color: var(--light-bg);
            transform: scale(1.01);
        }

        .table td {
            padding: 1rem;
            vertical-align: middle;
            border: none;
        }

        .order-id {
            font-weight: 700;
            color: var(--primary-color);
        }

        .customer-name {
            font-weight: 600;
            color: #374151;
        }

        .package-title {
            font-weight: 500;
            color: var(--secondary-color);
        }

        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
        }

        .status-pending {
            background: linear-gradient(135deg, var(--warning-color), #d97706);
            color: white;
        }

        .status-confirmed {
            background: linear-gradient(135deg, var(--success-color), #059669);
            color: white;
        }

        .status-cancelled {
            background: linear-gradient(135deg, var(--danger-color), #dc2626);
            color: white;
        }

        .status-processing {
            background: linear-gradient(135deg, var(--info-color), #0891b2);
            color: white;
        }

        .amount {
            font-weight: 700;
            color: var(--success-color);
            font-size: 1.1rem;
        }

        .btn-custom {
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            border: none;
            font-size: 0.8rem;
        }

        .btn-view {
            background: linear-gradient(135deg, var(--info-color), #0891b2);
            color: white;
        }

        .btn-view:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(6, 182, 212, 0.4);
        }

        .btn-update {
            background: linear-gradient(135deg, var(--primary-color), #1d4ed8);
            color: white;
        }

        .btn-update:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(37, 99, 235, 0.4);
        }

        .filter-section {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow);
        }

        .form-select {
            border-radius: 8px;
            border: 2px solid var(--border-color);
            padding: 0.5rem 1rem;
        }

        .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.25);
        }

        .search-input {
            border-radius: 8px;
            border: 2px solid var(--border-color);
            padding: 0.5rem 1rem;
        }

        .search-input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.25);
        }

        .alert-custom {
            border-radius: 10px;
            border: none;
            box-shadow: var(--shadow);
        }

        @media (max-width: 768px) {
            .orders-container {
                margin: 1rem;
                padding: 1rem;
            }

            .page-header h1 {
                font-size: 1.8rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .table-responsive {
                font-size: 0.8rem;
            }

            .table td, .table th {
                padding: 0.5rem;
            }
        }
    </style>

<div class="orders-container">
            <div class="page-header">
                <h1><i class="fas fa-plane me-2"></i>Manage Bookings</h1>
                <p class="mb-0 mt-2">View and manage all customer bookings</p>
            </div>

            <?php if (isset($_GET['updated'])): ?>
                <div class="alert alert-success alert-custom alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>Booking status updated successfully!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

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

            <!-- Filters -->
            <div class="filter-section">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label for="statusFilter" class="form-label fw-bold">Filter by Status</label>
                        <select class="form-select" id="statusFilter">
                            <option value="">All Statuses</option>
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="processing">Processing</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="dateFilter" class="form-label fw-bold">Filter by Date</label>
                        <select class="form-select" id="dateFilter">
                            <option value="">All Dates</option>
                            <option value="today">Today</option>
                            <option value="week">This Week</option>
                            <option value="month">This Month</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="searchInput" class="form-label fw-bold">Search Bookings</label>
                        <input type="text" class="form-control search-input" id="searchInput" placeholder="Search by booking ID, customer name, or package...">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-custom btn-update w-100" onclick="resetFilters()">
                            <i class="fas fa-undo me-1"></i>Reset
                        </button>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="recent-activity">
                <h5 class="mb-4">
                    <i class="fas fa-history me-2 text-primary"></i>Recent Bookings
                </h5>
                <?php if (empty($recent_bookings)): ?>
                    <p class="text-muted">No recent bookings</p>
                <?php else: ?>
                    <?php foreach ($recent_bookings as $booking): ?>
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

            <!-- Orders Table -->
            <div class="orders-table">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th><i class="fas fa-hashtag me-1"></i>Booking ID</th>
                                <th><i class="fas fa-user me-1"></i>Customer</th>
                                <th><i class="fas fa-plane me-1"></i>Package</th>
                                <th><i class="fas fa-calendar me-1"></i>Booking Date</th>
                                <th><i class="fas fa-users me-1"></i>Travelers</th>
                                <th><i class="fas fa-dollar-sign me-1"></i>Amount</th>
                                <th><i class="fas fa-info-circle me-1"></i>Status</th>
                                <th><i class="fas fa-cogs me-1"></i>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($booking_records)): ?>
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <i class="fas fa-plane fa-3x text-muted mb-3"></i>
                                        <h4 class="text-muted">No bookings found</h4>
                                        <p class="text-muted">Bookings will appear here once customers start booking trips.</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($booking_records as $booking): ?>
                                    <tr data-booking-id="<?= $booking['id'] ?>" data-status="<?= $booking['status'] ?>" data-date="<?= $booking['booking_date'] ?>" data-customer="<?= htmlspecialchars($booking['user_name'] ?? '') ?>" data-package="<?= htmlspecialchars($booking['package_name'] ?? '') ?>">
                                        <td>
                                            <span class="order-id">#<?= htmlspecialchars($booking['id']) ?></span>
                                        </td>
                                        <td>
                                            <div class="customer-name"><?= htmlspecialchars($booking['user_name'] ?? 'N/A') ?></div>
                                            <small class="text-muted"><?= htmlspecialchars($booking['user_email'] ?? 'N/A') ?></small>
                                        </td>
                                        <td>
                                            <div class="package-title"><?= htmlspecialchars($booking['package_name'] ?? 'N/A') ?></div>
                                            <small class="text-muted"><?= htmlspecialchars($booking['duration'] ?? 'N/A') ?></small>
                                        </td>
                                        <td>
                                            <div><?= date('M d, Y', strtotime($booking['booking_date'])) ?></div>
                                            <small class="text-muted"><?= date('H:i', strtotime($booking['booking_date'])) ?></small>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars($booking['travelers'] ?? 0) ?>
                                        </td>
                                        <td>
                                            <span class="amount">$<?= number_format($booking['price'], 2) ?></span>
                                        </td>
                                        <td>
                                            <span class="status-badge status-<?= strtolower($booking['status']) ?>">
                                                <?= htmlspecialchars(ucfirst($booking['status'])) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="index.php?page=order_details&id=<?= $booking['id'] ?>" class="btn btn-custom btn-view btn-sm">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <button class="btn btn-custom btn-update btn-sm" onclick="updateStatus(<?= $booking['id'] ?>, '<?= $booking['status'] ?>')">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            </div>

    <!-- Status Update Modal -->
    <div class="modal fade" id="statusModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Update Booking Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="booking_id" id="modalBookingId">
                        <div class="mb-3">
                            <label for="statusSelect" class="form-label">Select New Status</label>
                            <select class="form-select" name="status" id="statusSelect" required>
                                <option value="pending">Pending</option>
                                <option value="processing">Processing</option>
                                <option value="confirmed">Confirmed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="update_status" class="btn btn-primary">Update Status</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Status update function
        function updateStatus(bookingId, currentStatus) {
            document.getElementById('modalBookingId').value = bookingId;
            document.getElementById('statusSelect').value = currentStatus;
            new bootstrap.Modal(document.getElementById('statusModal')).show();
        }

        // Filter functionality
        document.getElementById('statusFilter').addEventListener('change', filterBookings);
        document.getElementById('dateFilter').addEventListener('change', filterBookings);
        document.getElementById('searchInput').addEventListener('input', filterBookings);

        function filterBookings() {
            const statusFilter = document.getElementById('statusFilter').value.toLowerCase();
            const dateFilter = document.getElementById('dateFilter').value;
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();

            const rows = document.querySelectorAll('tbody tr');

            rows.forEach(row => {
                if (row.cells.length < 8) return; // Skip if not a data row

                const status = row.getAttribute('data-status').toLowerCase();
                const bookingId = row.getAttribute('data-booking-id').toString().toLowerCase();
                const customer = row.getAttribute('data-customer').toLowerCase();
                const package = row.getAttribute('data-package').toLowerCase();
                const dateStr = row.getAttribute('data-date');

                let showRow = true;

                // Status filter
                if (statusFilter && status !== statusFilter) {
                    showRow = false;
                }

                // Date filter
                if (dateFilter) {
                    const bookingDate = new Date(dateStr);
                    const today = new Date();
                    const weekAgo = new Date(today.getTime() - 7 * 24 * 60 * 60 * 1000);
                    const monthAgo = new Date(today.getFullYear(), today.getMonth(), 1);

                    if (dateFilter === 'today' && bookingDate.toDateString() !== today.toDateString()) {
                        showRow = false;
                    } else if (dateFilter === 'week' && bookingDate < weekAgo) {
                        showRow = false;
                    } else if (dateFilter === 'month' && bookingDate < monthAgo) {
                        showRow = false;
                    }
                }

                // Search filter
                if (searchTerm && !bookingId.includes(searchTerm) && !customer.includes(searchTerm) && !package.includes(searchTerm)) {
                    showRow = false;
                }

                row.style.display = showRow ? '' : 'none';
            });
        }

        function resetFilters() {
            document.getElementById('statusFilter').value = '';
            document.getElementById('dateFilter').value = '';
            document.getElementById('searchInput').value = '';
            filterBookings();
        }

        // Add fade-in animation
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.querySelector('.orders-container');
            container.style.opacity = '0';
            container.style.transform = 'translateY(20px)';

            setTimeout(() => {
                container.style.transition = 'all 0.5s ease';
                container.style.opacity = '1';
                container.style.transform = 'translateY(0)';
            }, 100);
        });

    </script>
