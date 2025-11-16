<?php
session_start();
require_once 'class.user.php';

$user = new USER();

if(!$user->is_logged_in() || !in_array($_SESSION['user_type'],['admin','manager','moderator']))
{
    header('location: login.php');
    exit;
}

// Status update handler for bookings (moved here to avoid headers already sent)
if (isset($_GET['page']) && $_GET['page'] == 'bookings' && isset($_GET['update_id'], $_GET['status'])) {
    $id = intval($_GET['update_id']);
    $status = $_GET['status'];

    $allowed_statuses = ['pending', 'confirmed', 'cancelled'];
    if (in_array($status, $allowed_statuses)) {
        if ($user->updateBookingStatus($id, $status)) {
            $_SESSION['flash'] = "Booking status updated to <strong>$status</strong>.";
        } else {
            $_SESSION['flash'] = "Failed to update booking status.";
        }
    }

    header("Location: index.php?page=bookings");
    exit;
}
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<div class="col-lg-10 col-md-9 content-area">
    <?php
    if (isset($_GET['page'])) {
        $page = $_GET['page'];
        $file = "pages/{$page}.php";
        echo "<!-- Looking for file: $file -->"; // Debug line

        if (file_exists($file)) {
            include $file;
        } else {
            echo "<h4>Page Not Found!</h4>";
        }
    } else {
        include 'pages/dashboard.php'; // ✅ Make sure this file exists at that location
    }
    ?>
</div>

<?php include 'includes/footer.php'; ?>
