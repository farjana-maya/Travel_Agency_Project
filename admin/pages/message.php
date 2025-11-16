<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../class.user.php';
$user = new USER();

if (!isset($_SESSION['user_session']) || (isset($_SESSION['user_type']) && $_SESSION['user_type'] !== 'admin')) {
    header('Location: login.php');
    exit;
}

// Mark as read if requested
if (isset($_GET['read']) && is_numeric($_GET['read'])) {
    try {
        $stmt = $user->runQuery("UPDATE notifications SET is_read = 1 WHERE id = ?");
        $result = $stmt->execute([$_GET['read']]);
        $affected = $stmt->rowCount();
        error_log("UPDATE result: " . ($result ? 'true' : 'false') . ", affected rows: " . $affected . " for id " . $_GET['read']);
        if (!$result) {
            error_log("Failed to execute UPDATE for notification id " . $_GET['read']);
        }
    } catch (Exception $e) {
        error_log("Exception updating notification: " . $e->getMessage());
    }

    // Check if it's an AJAX request
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        // Return JSON response for AJAX
        header('Content-Type: application/json');
        echo json_encode(['success' => true]);
        exit;
    } else {
        // Redirect for regular requests
        header("Location: index.php?page=message");
        exit;
    }
}

// Fetch all notifications, join with users and packages for info
$stmt = $user->runQuery("
    SELECT n.*,
           u.user_name,
           p.title AS package_title
    FROM notifications n
    LEFT JOIN users u ON n.user_id = u.id
    LEFT JOIN packages p ON n.package_id = p.id
    ORDER BY n.created_at DESC
");
$stmt->execute();
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate stats
$totalMessages = count($messages);
$unreadMessages = count(array_filter($messages, function($msg) { return !$msg['is_read']; }));
$readMessages = $totalMessages - $unreadMessages;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin - Notifications</title>
    <link rel="stylesheet" href="../../assets/css/bootstrap.min.css">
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

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .messages-container {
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
        }

        .stats-bar {
            background: linear-gradient(135deg, var(--success-color), #059669);
            color: white;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            text-align: center;
        }

        .search-filters {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow);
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

        .message-package {
            background: linear-gradient(135deg, var(--secondary-color), #4b5563);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            display: inline-block;
            margin-bottom: 1rem;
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
        }

        .btn-mark-read {
            background: linear-gradient(135deg, var(--success-color), #059669);
            color: white;
        }

        .btn-mark-read:hover {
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
        }

        .empty-state i {
            font-size: 4rem;
            color: var(--border-color);
            margin-bottom: 1rem;
        }

        @media (max-width: 768px) {
            .messages-container {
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
</head>
<body>
<div class="messages-container">
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1>
                <i class="fas fa-envelope me-3"></i>All Notifications & Messages
            </h1>
            <p class="mb-0 opacity-75">Manage and respond to user notifications</p>
        </div>
    </div>

    <!-- Stats Bar -->
    <div class="stats-bar">
        <div class="row align-items-center">
            <div class="col-md-4">
                <h5 class="mb-0">
                    <i class="fas fa-envelope me-2"></i>Total Messages: <?php echo $totalMessages; ?>
                </h5>
            </div>
            <div class="col-md-4">
                <h5 class="mb-0">
                    <i class="fas fa-envelope-open me-2"></i>Read: <?php echo $readMessages; ?>
                </h5>
            </div>
            <div class="col-md-4">
                <h5 class="mb-0">
                    <i class="fas fa-envelope me-2"></i>Unread: <?php echo $unreadMessages; ?>
                </h5>
            </div>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="search-filters">
        <div class="row g-3 align-items-end">
            <div class="col-md-6">
                <label class="form-label fw-bold">
                    <i class="fas fa-search me-1"></i>Search Messages
                </label>
                <input type="text" class="form-control search-input" id="searchInput" placeholder="Search by user, package, or message content...">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">
                    <i class="fas fa-filter me-1"></i>Status Filter
                </label>
                <select class="form-select filter-select" id="statusFilter">
                    <option value="">All Messages</option>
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

    <!-- Messages Grid -->
    <div class="messages-grid" id="messagesContainer">
        <?php if ($messages): ?>
            <?php foreach ($messages as $msg): ?>
                <div class="message-card <?php echo !$msg['is_read'] ? 'unread' : ''; ?>" data-user="<?php echo htmlspecialchars(strtolower($msg['user_name'] ?: 'system')); ?>" data-package="<?php echo htmlspecialchars(strtolower($msg['package_title'] ?: '')); ?>" data-message="<?php echo htmlspecialchars(strtolower($msg['message'])); ?>" data-status="<?php echo $msg['is_read'] ? 'read' : 'unread'; ?>" data-user-id="<?php echo $msg['user_id']; ?>">
                    <div class="message-header">
                        <div class="message-user">
                            <i class="fas fa-user me-2"></i><?php echo $msg['user_name'] ? htmlspecialchars($msg['user_name']) : '<i>System</i>'; ?>
                        </div>
                        <div class="message-status <?php echo $msg['is_read'] ? 'status-read' : 'status-unread'; ?>">
                            <?php echo $msg['is_read'] ? 'Read' : 'Unread'; ?>
                        </div>
                    </div>
                    <div class="message-content">
                        <?php if ($msg['package_title']): ?>
                            <div class="message-package">
                                <i class="fas fa-box me-1"></i><?php echo htmlspecialchars($msg['package_title']); ?>
                            </div>
                        <?php endif; ?>
                        <div class="message-text">
                            <?php echo nl2br($msg['message']); ?>
                        </div>
                        <div class="message-meta">
                            <div class="message-date">
                                <i class="fas fa-calendar me-1"></i><?php echo date('M d, Y H:i', strtotime($msg['created_at'])); ?>
                            </div>
                            <div class="message-actions">
                                <?php if (!$msg['is_read']): ?>
                                    <a href="?read=<?php echo $msg['id']; ?>" class="btn-action btn-mark-read">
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
                <i class="fas fa-envelope-open"></i>
                <h4>No Messages Found</h4>
                <p class="mb-3">You haven't received any notifications yet.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    // Search and Filter Functionality
    document.getElementById('searchInput').addEventListener('input', filterMessages);
    document.getElementById('statusFilter').addEventListener('change', filterMessages);

    // Mark as Read Functionality
    document.addEventListener('DOMContentLoaded', function() {
        const markReadLinks = document.querySelectorAll('.btn-mark-read');
        markReadLinks.forEach(link => {
            link.addEventListener('click', async function(e) {
                e.preventDefault();
                const href = this.getAttribute('href');
                const card = this.closest('.message-card');
                const userId = parseInt(card.dataset.userId || 0);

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

                        // Update notification bell if system notification (user_id = 0)
                        if (userId === 0) {
                            const bellBadge = document.querySelector('.badge.bg-danger');
                            if (bellBadge) {
                                const currentCount = parseInt(bellBadge.textContent) || 0;
                                const newCount = currentCount - 1;
                                if (newCount > 0) {
                                    bellBadge.textContent = newCount;
                                } else {
                                    bellBadge.style.display = 'none';
                                }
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

    function filterMessages() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        const statusFilter = document.getElementById('statusFilter').value;
        const messages = document.querySelectorAll('.message-card');

        messages.forEach(msg => {
            const user = msg.dataset.user;
            const package = msg.dataset.package;
            const message = msg.dataset.message;
            const status = msg.dataset.status;

            let show = true;

            // Search filter
            if (searchTerm && !user.includes(searchTerm) && !package.includes(searchTerm) && !message.includes(searchTerm)) {
                show = false;
            }

            // Status filter
            if (statusFilter && status !== statusFilter) {
                show = false;
            }

            msg.style.display = show ? 'block' : 'none';
        });
    }

    function resetFilters() {
        document.getElementById('searchInput').value = '';
        document.getElementById('statusFilter').value = '';
        filterMessages();
    }
</script>
</body>
</html>
