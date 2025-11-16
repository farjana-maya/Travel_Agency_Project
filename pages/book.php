<?php
require_once '../config/class.user.php';
$user = new USER();

$message = '';
$error = '';

// Only signed-in users can access
if (!isset($_SESSION['user_session'])) {
    echo "<script>
        alert('You have to sign up/sign in first.');
        window.location.href = '../sign_in.php';
    </script>";
    exit;
}

// Get package ID
if (!isset($_GET['pid'])) {
    header("Location: /Travel_Agency_Project/pages/package.php");
    exit;
}
$package_id = intval($_GET['pid']);

// Fetch package data
$stmt = $user->runQuery("SELECT * FROM packages WHERE id = :pid");
$stmt->execute([':pid' => $package_id]);
$package = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$package) {
    header("Location: /Travel_Agency_Project/pages/package.php");
    exit;
}

// Booking logic
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $travel_date = $_POST['travel_date'] ?? '';
    $travelers = intval($_POST['travelers'] ?? 1);
    $special_requests = trim($_POST['special_requests'] ?? '');
    $payment_method = $_POST['payment_method'] ?? '';

    if (!$travel_date || $travelers < 1 || !$payment_method) {
        $error = "Please fill all required fields.";
    } else {
        $stmt = $user->runQuery("INSERT INTO bookings 
            (user_id, package_id, package_name, price, duration, travel_date, travelers, special_requests, booking_date, status) 
            VALUES 
            (:uid, :pid, :pname, :price, :duration, :tdate, :travelers, :sreq, NOW(), 'pending')");

        $result = $stmt->execute([
            ':uid' => $_SESSION['user_session'],
            ':pid' => $package['id'],
            ':pname' => $package['title'],
            ':price' => $package['price'],
            ':duration' => $package['duration'] ?? '3 Days',
            ':tdate' => $travel_date,
            ':travelers' => $travelers,
            ':sreq' => $special_requests
        ]);

        if ($result) {
            // Admin notification
            $stmtUser = $user->runQuery("SELECT user_name FROM users WHERE id = :uid");
            $stmtUser->execute([':uid' => $_SESSION['user_session']]);
            $userRow = $stmtUser->fetch(PDO::FETCH_ASSOC);

            $notifMsg = "New booking by <b>{$userRow['user_name']}</b> for package <b>{$package['title']}</b>.<br>"
                      . "Price: ৳{$package['price']}<br>"
                      . "Duration: {$package['duration']}<br>"
                      . "Type: {$package['package_type']}<br>"
                      . "Payment Method: {$payment_method}";

            $stmtNotif = $user->runQuery("INSERT INTO notifications (user_id, package_id, message, is_read, created_at) 
                                          VALUES (0, :pid, :msg, 0, NOW())");
            $stmtNotif->execute([
                ':pid' => $package['id'],
                ':msg' => $notifMsg
            ]);

            // Redirect with success message
            header("Location: /Travel_Agency_Project/pages/package.php?pid={$package['id']}&booked=1");
            exit;
        } else {
            $error = "❌ Booking failed. Please try again.";
        }
    }
}

require_once '../includes/header.php';
?>

<style>
    :root {
        --primary-color: #1a1a2e;
        --secondary-color: #16213e;
        --accent-color: #0f3460;
        --dark-color: #80220E;
        --light-color: #f8f9fa;
        --success-color: #4bb543;
        --warning-color: #ffcc00;
        --danger-color: #ff3333;
        --glass-bg: rgba(255, 255, 255, 0.1);
        --glass-border: rgba(255, 255, 255, 0.2);
        --text-glow: 0 0 5px rgba(0, 0, 0, 0.1);
    }

    .booking-section {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        padding: 60px 0;
        min-height: 100vh;
        color: white;
    }

    .booking-card {
        background: var(--glass-bg);
        backdrop-filter: blur(20px);
        border: 1px solid var(--glass-border);
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
        max-width: 600px;
        margin: 0 auto;
        transition: all 0.3s ease;
    }

    .booking-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.4);
    }

    .booking-title {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 30px;
        text-align: center;
        background: linear-gradient(135deg, white, rgba(255,255,255,0.8));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-label {
        font-weight: 600;
        margin-bottom: 8px;
        color: rgba(255,255,255,0.9);
        display: flex;
        align-items: center;
    }

    .form-label i {
        margin-right: 8px;
        color: var(--dark-color);
    }

    .form-control {
        background: rgba(255,255,255,0.1);
        border: 1px solid var(--glass-border);
        border-radius: 12px;
        padding: 15px;
        color: white;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .form-control::placeholder {
        color: rgba(255,255,255,0.6);
    }

    .form-control:focus {
        background: rgba(255,255,255,0.15);
        border-color: var(--dark-color);
        box-shadow: 0 0 0 0.2rem rgba(128, 34, 14, 0.25);
        color: white;
    }

    .payment-methods {
        display: grid;
        gap: 15px;
    }

    .payment-option {
        background: rgba(255,255,255,0.05);
        border: 2px solid transparent;
        border-radius: 12px;
        padding: 20px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        color: rgba(255,255,255,0.9);
    }

    .payment-option:hover,
    .payment-option input:checked + .payment-option {
        background: rgba(128, 34, 14, 0.2);
        border-color: var(--dark-color);
        transform: translateX(5px);
    }

    .payment-icon {
        font-size: 1.5rem;
        margin-right: 15px;
        color: var(--dark-color);
    }

    .payment-text {
        font-weight: 500;
    }

    .btn-book-now {
        background: linear-gradient(135deg, var(--dark-color), #a83232);
        border: none;
        border-radius: 50px;
        padding: 15px 40px;
        font-weight: 600;
        font-size: 1.1rem;
        color: white;
        width: 100%;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(128, 34, 14, 0.3);
    }

    .btn-book-now:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(128, 34, 14, 0.4);
        color: white;
    }

    .package-info {
        background: rgba(255,255,255,0.05);
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 30px;
        border: 1px solid var(--glass-border);
    }

    .package-info h3 {
        color: var(--dark-color);
        margin-bottom: 10px;
    }

    .package-info p {
        margin-bottom: 5px;
        color: rgba(255,255,255,0.8);
    }

    @media (max-width: 768px) {
        .booking-card {
            margin: 20px;
            padding: 30px 20px;
        }

        .booking-title {
            font-size: 2rem;
        }
    }
</style>

<!-- Optional: show error if something failed -->
<div class="container mt-4">
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
</div>

<!-- Booking Form Section -->
<section class="booking-section">
    <div class="container">
        <div class="booking-card">
            <h2 class="booking-title"><i class="fas fa-calendar-check"></i> Book Your Adventure</h2>
            
            <!-- Package Info -->
            <div class="package-info">
                <h3><i class="fas fa-info-circle"></i> Package Details</h3>
                <p><strong>Title:</strong> <?= htmlspecialchars($package['title']) ?></p>
                <p><strong>Price:</strong> ৳ <?= number_format($package['price'] * 117) ?> (USD <?= $package['price'] ?>)</p>
                <p><strong>Duration:</strong> <?= $package['duration'] ?> Days</p>
                <p><strong>Type:</strong> <?= htmlspecialchars($package['package_type']) ?></p>
            </div>

            <form method="POST">
                <div class="form-group">
                    <label class="form-label"><i class="fas fa-calendar-alt"></i> Travel Date</label>
                    <input type="date" name="travel_date" class="form-control" required min="<?= date('Y-m-d') ?>">
                </div>

                <div class="form-group">
                    <label class="form-label"><i class="fas fa-users"></i> Number of Travelers</label>
                    <input type="number" name="travelers" class="form-control" min="1" max="<?= $package['max_people'] ?? 20 ?>" value="1" required>
                </div>

                <div class="form-group">
                    <label class="form-label"><i class="fas fa-comment-dots"></i> Special Requests (Optional)</label>
                    <textarea name="special_requests" class="form-control" rows="4" placeholder="Any dietary needs, accessibility requirements, or special arrangements?"></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label"><i class="fas fa-credit-card"></i> Select Payment Method</label>
                    <div class="payment-methods">
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="cash" required style="margin-right: 10px;">
                            <i class="fas fa-money-bill-wave payment-icon"></i>
                            <span class="payment-text">Cash on Delivery</span>
                        </label>
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="card" required style="margin-right: 10px;">
                            <i class="fas fa-credit-card payment-icon"></i>
                            <span class="payment-text">Credit/Debit Card</span>
                        </label>
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="bank" required style="margin-right: 10px;">
                            <i class="fas fa-university payment-icon"></i>
                            <span class="payment-text">Bank Transfer</span>
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn-book-now">
                    <i class="fas fa-paper-plane"></i> Confirm Booking & Proceed to Payment
                </button>
            </form>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
