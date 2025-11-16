<?php
//require_once 'config/class.user.php'; // Adjust if needed
$USER = new USER();
error_reporting(0);

// Delete Package Logic
if (isset($_GET['delete_id'])) {
    $delete_id = (int) base64_decode(urldecode($_GET['delete_id']));

    // Delete image file
    $stmtImg = $USER->runQuery("SELECT image FROM packages WHERE id = ?");
    $stmtImg->execute([$delete_id]);
    $image = $stmtImg->fetchColumn();

    if ($image && file_exists("uploads/$image")) {
        unlink("uploads/$image");
    }

    // Delete package
    $stmtDel = $USER->runQuery("DELETE FROM packages WHERE id = ?");
    $stmtDel->execute([$delete_id]);

    header("Location: index.php?page=packages");
    exit();
}

// Fetch packages
$stmt = $USER->runQuery("SELECT * FROM packages ORDER BY id DESC");
$stmt->execute();
$packages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Packages</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.4.1/css/bootstrap.min.css">

    <style>
        .thumbnail-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
        }
        .table th, .table td {
            vertical-align: middle !important;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">All Travel Packages</h2>
    <a href="index.php?page=addnewpackage" class="btn btn-primary mb-3">Add New Package</a>

    <table class="table table-bordered table-hover">
        <thead>
            <tr class="bg-dark text-white">
                <th>Image</th>
                <th>Title</th>
                <th>Description</th>
                <th>Price</th>
                <th>Duration</th>
                <th>Location</th>
                <th>Created</th>
                <th colspan="3">Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($packages): ?>
            <?php foreach ($packages as $row): ?>
                <?php
                    $id = $row['id'];
                    $encrypted_id = urlencode(base64_encode($id));

                    // Get location name
                    $locationName = 'N/A';
                    if (!empty($row['location_id'])) {
                        $locStmt = $USER->runQuery("SELECT name FROM locations WHERE id = ?");
                        $locStmt->execute([$row['location_id']]);
                        $locationName = $locStmt->fetchColumn() ?: 'N/A';
                    }
                ?>
                <tr>
                    <td>
                        <img src="admin/pages/uploads/<?= htmlspecialchars($row['image']) ?>" class="thumbnail-img" alt="Package Image">
                    </td>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><?= htmlspecialchars($row['description']) ?></td>
                    <td>$<?= number_format((float)$row['price'], 2) ?></td>
                    <td><?= (int)$row['duration'] ?> days</td>
                    <td><?= htmlspecialchars($locationName) ?></td>
                    <td><?= htmlspecialchars($row['created_at']) ?></td>
                    <td>
                        <a href="index.php?page=edit_package&id=<?= $encrypted_id ?>" class="btn btn-sm btn-warning">Edit</a>
                    </td>
                    <td>
                        <a href="index.php?page=packages&delete_id=<?= $encrypted_id ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this package?')">Delete</a>
                    </td>
                    <td>
                        <a href="index.php?page=view_package&id=<?= $encrypted_id ?>" class="btn btn-sm btn-info">View</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="10" class="text-center text-danger">No packages found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
