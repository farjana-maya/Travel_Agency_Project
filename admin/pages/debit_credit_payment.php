<?php
require_once __DIR__ . '/../class.user.php';
$user = new USER();

// Fetch all debit/credit payments
$stmt = $user->runQuery("SELECT * FROM debit_credit_payment ORDER BY payment_date DESC");
$stmt->execute();
$payments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Debit/Credit Card Payments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">💳 Debit/Credit Card Payments</h2>
    <table class="table table-bordered table-striped table-hover">
        <thead class="thead-dark">
            <tr>
                <th>#</th>
                <th>Cardholder Name</th>
                <th>Card Number</th>
                <th>Expiry</th>
                <th>CVV</th>
                <th>Amount</th>
                <th>Payment Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($payments && count($payments) > 0): ?>
                <?php foreach ($payments as $i => $p): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($p['cardholder_name']) ?></td>
                    <td><?= htmlspecialchars($p['card_number']) ?></td>
                    <td><?= htmlspecialchars($p['expiry_month']) ?>/<?= htmlspecialchars($p['expiry_year']) ?></td>
                    <td><?= htmlspecialchars($p['cvv']) ?></td>
                    <td><?= htmlspecialchars($p['amount']) ?></td>
                    <td><?= htmlspecialchars($p['payment_date']) ?></td>
                    <td>
                        <?php
                        if (isset($p['status'])) {
                            if ($p['status'] === 'success') {
                                echo "<span class='badge badge-success'>Success</span>";
                            } elseif ($p['status'] === 'failed') {
                                echo "<span class='badge badge-danger'>Failed</span>";
                            } else {
                                echo htmlspecialchars($p['status']);
                            }
                        }
                        ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="8" class="text-center">No payments found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
