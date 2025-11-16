<?php
//session_start(); // Make sure this is the very first line

// Check admin access
if (!isset($_SESSION['user_session']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/../class.user.php';
$user = new USER();


// Fetch all bookings with user info
$stmt = $user->runQuery("
    SELECT 
        b.id, b.user_id, b.package_id, b.package_name, b.price, b.duration, 
        b.travel_date, b.travelers, b.special_requests, b.booking_date, b.status,
        u.user_name, u.user_email
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    ORDER BY b.booking_date DESC
");
$stmt->execute();
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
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

    .bookings-container {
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
    }

    .page-header h1 {
        margin: 0;
        font-size: 2rem;
        font-weight: 700;
    }

    .search-form {
        display: flex;
        gap: 1rem;
        max-width: 400px;
    }

    .search-form .form-control {
        border-radius: 25px;
        padding: 0.75rem 1.5rem;
        border: 2px solid rgba(255, 255, 255, 0.3);
        background: rgba(255, 255, 255, 0.9);
    }

    .search-form .btn {
        border-radius: 25px;
        padding: 0.75rem 1.5rem;
        background: rgba(255, 255, 255, 0.2);
        border: 2px solid rgba(255, 255, 255, 0.3);
        color: white;
        transition: all 0.3s ease;
    }

    .search-form .btn:hover {
        background: white;
        color: var(--primary-color);
    }

    .bookings-card {
        background: white;
        border-radius: 15px;
        box-shadow: var(--shadow);
        overflow: hidden;
        margin-bottom: 2rem;
    }

    .table-container {
        overflow-x: auto;
    }

    .table {
        margin-bottom: 0;
        font-size: 0.9rem;
    }

    .table th {
        background: linear-gradient(135deg, var(--primary-color), #1e40af);
        color: white;
        border: none;
        padding: 1rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        position: sticky;
        top: 0;
        z-index: 10;
    }

    .table td {
        padding: 1rem;
        vertical-align: middle;
        border-color: var(--border-color);
    }

    .table tbody tr {
        transition: all 0.3s ease;
        border-bottom: 1px solid var(--border-color);
    }

    .table tbody tr:hover {
        background: var(--light-bg);
        transform: scale(1.01);
    }

    .status-badge {
        padding: 0.5rem 1rem;
        border-radius: 25px;
        font-weight: 600;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .badge-pending {
        background: linear-gradient(135deg, var(--warning-color), #d97706);
        color: white;
    }

    .badge-confirmed {
        background: linear-gradient(135deg, var(--success-color), #059669);
        color: white;
    }

    .badge-cancelled {
        background: linear-gradient(135deg, var(--danger-color), #dc2626);
        color: white;
    }

    .action-buttons {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .btn-action {
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        border: none;
    }

    .btn-confirm {
        background: linear-gradient(135deg, var(--success-color), #059669);
        color: white;
    }

    .btn-cancel {
        background: linear-gradient(135deg, var(--danger-color), #dc2626);
        color: white;
    }

    .btn-reject {
        background: linear-gradient(135deg, var(--warning-color), #d97706) !important;
        color: white !important;
    }

    .btn-pending {
        background: linear-gradient(135deg, var(--warning-color), #d97706);
        color: white;
    }

    .btn-view {
        background: linear-gradient(135deg, var(--info-color), #0891b2);
        color: white;
    }

    .btn-delete {
        background: linear-gradient(135deg, var(--secondary-color), #4b5563);
        color: white;
    }

    .btn-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .user-info {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .user-name {
        font-weight: 600;
        color: var(--primary-color);
    }

    .user-email {
        font-size: 0.85rem;
        color: var(--secondary-color);
    }

    .price-highlight {
        font-weight: 700;
        color: var(--success-color);
        font-size: 1.1rem;
    }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: var(--secondary-color);
    }

    .empty-state i {
        font-size: 4rem;
        color: var(--border-color);
        margin-bottom: 1rem;
    }

    .flash-alert {
        border-radius: 12px;
        border: none;
        padding: 1rem 1.5rem;
        margin-bottom: 2rem;
        box-shadow: var(--shadow);
    }

    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            gap: 1rem;
            text-align: center;
        }

        .search-form {
            max-width: 100%;
            justify-content: center;
        }

        .action-buttons {
            justify-content: center;
        }

        .table th,
        .table td {
            padding: 0.75rem 0.5rem;
            font-size: 0.85rem;
        }

        .table-container {
            font-size: 0.9rem;
        }
    }
</style>

<div class="bookings-container">
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1>
                <i class="fas fa-calendar-check me-3"></i>All Bookings
            </h1>
            <p class="mb-0 opacity-75">Manage and track all customer bookings</p>
        </div>
        <form class="search-form" method="GET">
            <input type="hidden" name="page" value="bookings">
            <input type="search" name="search" class="form-control" placeholder="Search bookings..." value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
            <button type="submit" class="btn">
                <i class="fas fa-search"></i>
            </button>
        </form>
    </div>

    <!-- Flash Messages -->
    <?php if (isset($_SESSION['flash'])): ?>
        <div class="alert alert-success flash-alert d-flex align-items-center">
            <i class="fas fa-check-circle me-2"></i>
            <?= $_SESSION['flash'] ?>
            <?php if (strpos($_SESSION['flash'], 'confirmed') !== false): ?>
                <a href="index.php?page=dashboard" class="btn btn-sm btn-outline-success ms-3">
                    <i class="fas fa-chart-line me-1"></i>View Updated Dashboard
                </a>
            <?php endif; ?>
        </div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>

    <!-- Bookings Table -->
    <div class="bookings-card">
        <div class="table-container">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th><i class="fas fa-hashtag me-1"></i>#</th>
                        <th><i class="fas fa-user me-1"></i>User</th>
                        <th><i class="fas fa-box me-1"></i>Package</th>
                        <th><i class="fas fa-dollar-sign me-1"></i>Price</th>
                        <th><i class="fas fa-clock me-1"></i>Duration</th>
                        <th><i class="fas fa-calendar-alt me-1"></i>Travel Date</th>
                        <th><i class="fas fa-users me-1"></i>Travelers</th>
                        <th><i class="fas fa-comment me-1"></i>Requests</th>
                        <th><i class="fas fa-clock me-1"></i>Booked On</th>
                        <th><i class="fas fa-info-circle me-1"></i>Status</th>
                        <th><i class="fas fa-cogs me-1"></i>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($bookings) > 0): ?>
                        <?php foreach ($bookings as $i => $b): ?>
                            <tr>
                                <td>
                                    <strong>#<?= $i + 1 ?></strong>
                                </td>
                                <td>
                                    <div class="user-info">
                                        <span class="user-name"><?= htmlspecialchars($b['user_name']) ?></span>
                                        <span class="user-email"><?= htmlspecialchars($b['user_email']) ?></span>
                                    </div>
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($b['package_name']) ?></strong>
                                </td>
                                <td>
                                    <span class="price-highlight">৳<?= number_format($b['price'], 2) ?></span>
                                </td>
                                <td>
                                    <?= htmlspecialchars($b['duration']) ?> days
                                </td>
                                <td>
                                    <?= date("d M Y", strtotime($b['travel_date'])) ?>
                                </td>
                                <td>
                                    <span class="badge bg-info"><?= (int)$b['travelers'] ?> person<?= (int)$b['travelers'] > 1 ? 's' : '' ?></span>
                                </td>
                                <td>
                                    <?php if (!empty($b['special_requests'])): ?>
                                        <div class="text-truncate" style="max-width: 150px;" data-bs-toggle="tooltip" title="<?= htmlspecialchars($b['special_requests']) ?>">
                                            <?= htmlspecialchars(substr($b['special_requests'], 0, 50)) ?>...
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted">None</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= date("d M, Y h:i A", strtotime($b['booking_date'])) ?>
                                </td>
                                <td>
                                    <span class="status-badge badge-<?= $b['status'] ?>">
                                        <?= ucfirst($b['status']) ?>
                                    </span>
                                    <div class="action-buttons mt-2">
                                        <?php if ($b['status'] !== 'confirmed'): ?>
                                            <a href="?page=bookings&update_id=<?= $b['id'] ?>&status=confirmed"
                                               class="btn-action btn-confirm"
                                               title="Confirm Booking"
                                               onclick="return confirm('Confirm this booking?');">
                                                <i class="fas fa-check me-1"></i>Confirm
                                            </a>
                                        <?php endif; ?>
                                        <?php if ($b['status'] !== 'cancelled'): ?>
                                            <a href="?page=bookings&update_id=<?= $b['id'] ?>&status=cancelled"
                                               class="btn-action btn-cancel <?= $b['status'] == 'confirmed' ? 'btn-reject' : '' ?>"
                                               title="<?= $b['status'] == 'confirmed' ? 'Reject Booking' : 'Cancel Booking' ?>"
                                               onclick="return confirm('<?= $b['status'] == 'confirmed' ? 'Reject this confirmed booking?' : 'Cancel this booking?' ?>');">
                                                <i class="fas fa-times me-1"></i><?= $b['status'] == 'confirmed' ? 'Reject' : 'Cancel' ?>
                                            </a>
                                        <?php endif; ?>
                                        <?php if ($b['status'] !== 'pending' && $b['status'] !== 'confirmed'): ?>
                                            <a href="?page=bookings&update_id=<?= $b['id'] ?>&status=pending"
                                               class="btn-action btn-pending"
                                               title="Mark as Pending"
                                               onclick="return confirm('Mark as pending?');">
                                                <i class="fas fa-clock me-1"></i>Pending
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="view_booking.php?id=<?= $b['id'] ?>" class="btn-action btn-view" title="View Details">
                                            <i class="fas fa-eye me-1"></i>View
                                        </a>
                                        <a href="delete_booking.php?id=<?= $b['id'] ?>"
                                           class="btn-action btn-delete"
                                           title="Delete Booking"
                                           onclick="return confirm('Are you sure you want to delete this booking?');">
                                            <i class="fas fa-trash me-1"></i>Delete
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="11">
                                <div class="empty-state">
                                    <i class="fas fa-calendar-times"></i>
                                    <h4>No Bookings Found</h4>
                                    <p class="mb-0">There are no bookings to display at the moment.</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination Placeholder (if needed) -->
    <div class="d-flex justify-content-between align-items-center mt-3">
        <small class="text-muted">
            Showing <?= count($bookings) ?> bookings
        </small>
        <nav aria-label="Bookings pagination">
            <!-- Add pagination logic here if needed -->
            <ul class="pagination pagination-sm">
                <li class="page-item disabled">
                    <a class="page-link" href="#">Previous</a>
                </li>
                <li class="page-item active">
                    <a class="page-link" href="#">1</a>
                </li>
                <li class="page-item">
                    <a class="page-link" href="#">Next</a>
                </li>
            </ul>
        </nav>
    </div>
</div>

<script>
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Auto-hide flash alerts
    setTimeout(function() {
        var alerts = document.querySelectorAll('.flash-alert');
        alerts.forEach(function(alert) {
            var bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);
</script>
