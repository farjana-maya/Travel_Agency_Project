<?php

//session_start();
require_once __DIR__ . '/../class.user.php';
$user = new USER();

// Fetch Rocket payment report: group by package_name
$stmt = $user->runQuery("
    SELECT 
        package_name,
        COUNT(*) AS total_bookings,
        SUM(price) AS total_amount
    FROM bookings
    WHERE status = 'confirmed'
    GROUP BY package_name
    ORDER BY total_amount DESC
");
$stmt->execute();
$report = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Rocket Payment Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">🚀 Rocket Payment Report (Confirmed Bookings)</h2>
    <table class="table table-bordered table-striped table-hover">
        <thead class="thead-dark">
        <tr>
            <th>#</th>
            <th>Package Name</th>
            <th>Total Bookings</th>
            <th>Total Amount (৳)</th>
        </tr>
        </thead>
        <tbody>
        <?php if (count($report) > 0): ?>
            <?php foreach ($report as $i => $row): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($row['package_name']) ?></td>
                    <td><?= (int)$row['total_bookings'] ?></td>
                    <td>৳<?= number_format($row['total_amount'], 2) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="4" class="text-center">No confirmed Rocket payments found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>