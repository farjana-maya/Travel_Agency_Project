<?php
require_once '../includes/header.php';

// Fetch all admin notifications (user_id = 0)
$stmt = $user->runQuery("SELECT * FROM notifications WHERE user_id = 0 ORDER BY created_at DESC");
$stmt->execute();
$notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate stats
$totalNotifications = count($notifications);
$unreadNotifications = count(array_filter($notifications, function($notif) { return !$notif['is_read']; }));
$readNotifications = $totalNotifications - $unreadNotifications;
?>

<style>
    .content-area {
        max-width: 1400px;
        margin: 0 auto;
        padding: 2rem;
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
        color: white;
    }

    .page-header p {
        opacity: 0.9;
        margin: 0;
    }

    .stats-bar {
        background: linear-gradient(135deg, var(--success-color), #059669);
        color: white;
        padding: 1.5rem;
        border-radius: 10px;
        margin-bottom: 2rem;
        text-align: center;
        box-shadow: var(--shadow);
    }

    .stats-bar h5 {
        color: white;
        font-weight: 600;
        margin: 0;
    }

    .stats-bar i {
        color: rgba(255, 255, 255, 0.8);
    }

    .search-filters {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        box-shadow: var(--shadow);
    }

    .search-filters .form-label {
        color: var(--secondary-color);
        font-size: 0.9rem;
        font-weight: 600;
    }

    .search-input {
        border-radius: 25px;
        padding: 0.75rem 1.5rem;
        border: 2px solid var(--border-color);
        font-size: 0.9rem;
    }

    .search-input:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(30, 58, 138, 0.25);
    }

    .filter-select {
        border-radius: 10px;
        border: 2px solid var(--border-color);
        padding: 0.5rem 1rem;
    }

    .filter-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(30, 58, 138, 0.25);
    }

    .messages-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
        gap: 1.5rem;
    }

    .message-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: var(--shadow);
        transition: all 0.3s ease;
        border: 1px solid var(--border-color);
        position: relative;
    }

    .message-card.unread {
        border-left: 5px solid var(--warning-color);
        background: linear-gradient(135deg, #dbeafe, #bfdbfe);
    }

    .message-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
    }

    .message-header {
        padding: 1rem 1.5rem;
        background: linear-gradient(135deg, var(--info-color), #0891b2);
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .message-user {
        font-weight: 600;
        font-size: 1rem;
    }

    .message-status {
        padding: 0.25rem 0.75rem;
        border-radius: 15px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .status-read {
        background: rgba(255, 255, 255, 0.2);
        color: white;
    }

    .status-unread {
        background: rgba(255, 255, 255, 0.9);
        color: var(--warning-color);
    }

    .message-content {
        padding: 1.5rem;
    }

    .message-text {
        color: var(--secondary-color);
        font-size: 0.95rem;
        line-height: 1.6;
        margin-bottom: 1rem;
    }

    .message-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.8rem;
        color: var(--secondary-color);
    }

    .message-date {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .message-actions {
        display: flex;
        gap: 0.5rem;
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
        cursor: pointer;
        text-decoration: none;
        background: linear-gradient(135deg, var(--success-color), #059669);
        color: white;
    }

    .btn-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: var(--secondary-color);
        background: white;
        border-radius: 15px;
        box-shadow: var(--shadow);
        grid-column: 1 / -1;
    }

    .empty-state i {
        font-size: 4rem;
        color: var(--border-color);
        margin-bottom: 1rem;
    }

    .empty-state h4 {
        margin-bottom: 0.5rem;
        color: var(--secondary-color);
    }

    @media (max-width: 768px) {
        .content-area {
            padding: 1rem;
        }

        .page-header {
            flex-direction: column;
            text-align: center;
        }

        .messages-grid {
            grid-template-columns: 1fr;
        }

        .message-meta {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
        }
    }
</style>

<div class="content-area">
    <!-- Page Header -->
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1>
                    <i class="fas fa-bell me-3"></i>All Notifications
                </h1>
                <p class="mb-0 opacity-75">View and manage all admin notifications</p>
            </div>
            <a href="../index.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
            </a>
        </div>
    </div>

    <!-- Stats Bar -->
    <div class="stats-bar">
        <div class="row align-items-center">
            <div class="col-md-4">
                <h5 class="mb-0">
                    <i class="fas fa-bell me-2"></i>Total Notifications: <?php echo $totalNotifications; ?>
                </h5>
            </div>
            <div class="col-md-4">
                <h5 class="mb-0">
                    <i class="fas fa-envelope-open me-2"></i>Read: <?php echo $readNotifications; ?>
                </h5>
            </div>
            <div class="col-md-4">
                <h5 class="mb-0">
                    <i class="fas fa-bell me-2"></i>Unread: <?php echo $unreadNotifications; ?>
                </h5>
            </div>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="search-filters">
        <div class="row g-3 align-items-end">
            <div class="col-md-6">
                <label class="form-label fw-bold">
                    <i class="fas fa-search me-1"></i>Search Notifications
                </label>
                <input type="text" class="form-control search-input" id="searchInput" placeholder="Search by message content...">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">
                    <i class="fas fa-filter me-1"></i>Status Filter
                </label>
                <select class="form-select filter-select" id="statusFilter">
                    <option value="">All Notifications</option>
                    <option value="unread">Unread Only</option>
                    <option value="read">Read Only</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-outline-secondary w-100" onclick="resetFilters()">
                    <i class="fas fa-undo me-1"></i>Reset
                </button>
            </div>
        </div>
    </div>

    <!-- Notifications Grid -->
    <div class="messages-grid" id="notificationsContainer">
        <?php if ($notifications): ?>
            <?php foreach ($notifications as $notif): ?>
                <div class="message-card <?php echo !$notif['is_read'] ? 'unread' : ''; ?>" data-message="<?php echo htmlspecialchars(strtolower($notif['message'])); ?>" data-status="<?php echo $notif['is_read'] ? 'read' : 'unread'; ?>">
                    <div class="message-header">
                        <div class="message-user">
                            <i class="fas fa-bell me-2"></i>System Notification
                        </div>
                        <div class="message-status <?php echo $notif['is_read'] ? 'status-read' : 'status-unread'; ?>">
                            <?php echo $notif['is_read'] ? 'Read' : 'Unread'; ?>
                        </div>
                    </div>
                    <div class="message-content">
                        <div class="message-text">
                            <?php echo nl2br($notif['message']); ?>
                        </div>
                        <div class="message-meta">
                            <div class="message-date">
                                <i class="fas fa-calendar me-1"></i><?php echo date('M d, Y H:i', strtotime($notif['created_at'])); ?>
                            </div>
                            <div class="message-actions">
                                <?php if (!$notif['is_read']): ?>
                                    <a href="mark_notification.php?id=<?php echo $notif['id']; ?>" class="btn-action btn-mark-read">
                                        <i class="fas fa-check me-1"></i>Mark Read
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-bell-slash"></i>
                <h4>No Notifications Found</h4>
                <p class="mb-3">You haven't received any notifications yet.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    // Search and Filter Functionality
    document.getElementById('searchInput').addEventListener('input', filterNotifications);
    document.getElementById('statusFilter').addEventListener('change', filterNotifications);

    // Mark as Read Functionality
    document.addEventListener('DOMContentLoaded', function() {
        const markReadLinks = document.querySelectorAll('.btn-mark-read');
        markReadLinks.forEach(link => {
            link.addEventListener('click', async function(e) {
                e.preventDefault();
                const href = this.getAttribute('href');
                const card = this.closest('.message-card');

                try {
                    // Update database via AJAX
                    const response = await fetch(href, {
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    if (response.ok) {
                        // Update UI immediately
                        card.classList.remove('unread');
                        card.dataset.status = 'read';
                        const statusBadge = card.querySelector('.message-status');
                        statusBadge.className = 'message-status status-read';
                        statusBadge.textContent = 'Read';
                        this.style.display = 'none';

                        // Update stats bar
                        const unreadH5 = document.querySelector('.stats-bar h5:last-of-type');
                        const readH5 = document.querySelector('.stats-bar h5:nth-of-type(2)');
                        if (unreadH5 && readH5) {
                            const unreadMatch = unreadH5.textContent.match(/Unread:\s*(\d+)/);
                            const readMatch = readH5.textContent.match(/Read:\s*(\d+)/);
                            if (unreadMatch && readMatch) {
                                const newUnread = parseInt(unreadMatch[1]) - 1;
                                const newRead = parseInt(readMatch[1]) + 1;
                                unreadH5.textContent = unreadH5.textContent.replace(unreadMatch[0], `Unread: ${newUnread}`);
                                readH5.textContent = readH5.textContent.replace(readMatch[0], `Read: ${newRead}`);
                            }
                        }

                    } else {
                        alert('Failed to mark as read. Please try again.');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('An error occurred. Please try again.');
                }
            });
        });
    });

    function filterNotifications() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        const statusFilter = document.getElementById('statusFilter').value;
        const notifications = document.querySelectorAll('.message-card');

        notifications.forEach(notif => {
            const message = notif.dataset.message;
            const status = notif.dataset.status;

            let show = true;

            // Search filter
            if (searchTerm && !message.includes(searchTerm)) {
                show = false;
            }

            // Status filter
            if (statusFilter && status !== statusFilter) {
                show = false;
            }

            notif.style.display = show ? 'block' : 'none';
        });
    }

    function resetFilters() {
        document.getElementById('searchInput').value = '';
        document.getElementById('statusFilter').value = '';
        filterNotifications();
    }
</script>

<?php include '../includes/footer.php'; ?>
