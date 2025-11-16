<?php
// filepath: c:\xampp\htdocs\WDV-64\Travel_Agency_Project\admin\pages\edit_package_enhanced.php

//session_start();
if (!isset($_SESSION['user_session']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../../sign_in.php");
    exit();
}

// Database connection
$conn = new mysqli("localhost", "root", "", "travel_agency");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get package ID from URL - handle base64 encoded ID from packages.php
$package_id = null;
if (isset($_GET['id'])) {
    $id_param = $_GET['id'];
    // Check if it's base64 encoded (from packages.php)
    if (preg_match('/^[A-Za-z0-9+\/=]+$/', $id_param)) {
        $package_id = intval(base64_decode(urldecode($id_param)));
    } else {
        $package_id = intval($id_param);
    }
}

if (!$package_id || !is_numeric($package_id)) {
    die("Invalid package ID.");
}

// Fetch package data
$sql = "SELECT * FROM packages WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $package_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows !== 1) {
    die("Package not found.");
}
$package = $result->fetch_assoc();

// Fetch locations for dropdown
$locations = [];
$loc_sql = "SELECT id, name FROM locations";
$loc_result = $conn->query($loc_sql);
while ($row = $loc_result->fetch_assoc()) {
    $locations[] = $row;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = floatval($_POST['price']);
    $duration = $_POST['duration'];
    $package_type = $_POST['package_type'];
    $location_id = intval($_POST['location_id']);

    // Handle image upload
    $image = $package['image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $img_name = "pkg_" . uniqid() . "." . pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $img_path = "../../assets/images/" . $img_name;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $img_path)) {
            $image = $img_name;
        }
    }

    $update_sql = "UPDATE packages SET title=?, description=?, price=?, duration=?, package_type=?, image=?, location_id=? WHERE id=?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("ssdsssii", $title, $description, $price, $duration, $package_type, $image, $location_id, $package_id);

    if ($update_stmt->execute()) {
        header("Location: index.php?page=packages&msg=updated");
        exit();
    } else {
        $error = "Failed to update package.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Package</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2563eb;
            --secondary-color: #64748b;
            --success-color: #10b981;
            --danger-color: #ef4444;
            --warning-color: #f59e0b;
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

        .form-container {
            max-width: 900px;
            margin: 2rem auto;
            padding: 2rem;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: var(--shadow-lg);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .form-header {
            text-align: center;
            margin-bottom: 2rem;
            padding: 1.5rem;
            background: linear-gradient(135deg, var(--primary-color), #1d4ed8);
            border-radius: 15px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .form-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="50" cy="10" r="0.5" fill="rgba(255,255,255,0.05)"/><circle cx="10" cy="60" r="0.5" fill="rgba(255,255,255,0.05)"/><circle cx="90" cy="40" r="0.5" fill="rgba(255,255,255,0.05)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }

        .form-header h2 {
            margin: 0;
            font-size: 2rem;
            font-weight: 700;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 1;
        }

        .form-section {
            background: var(--light-bg);
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            border: 2px solid var(--border-color);
            transition: all 0.3s ease;
        }

        .form-section:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .form-section h4 {
            color: var(--primary-color);
            margin-bottom: 1rem;
            font-weight: 600;
            border-bottom: 2px solid var(--primary-color);
            padding-bottom: 0.5rem;
        }

        .form-label {
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-control {
            border: 2px solid var(--border-color);
            border-radius: 8px;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
            background: white;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
            transform: scale(1.02);
        }

        .current-image-container {
            background: white;
            border: 3px dashed var(--border-color);
            border-radius: 12px;
            padding: 1rem;
            text-align: center;
            transition: all 0.3s ease;
            position: relative;
        }

        .current-image-container:hover {
            border-color: var(--primary-color);
            background: rgba(37, 99, 235, 0.05);
        }

        .current-image {
            max-width: 100%;
            max-height: 250px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: var(--shadow);
            transition: transform 0.3s ease;
        }

        .current-image:hover {
            transform: scale(1.05);
        }

        .image-upload-area {
            border: 3px dashed var(--border-color);
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
            background: rgba(37, 99, 235, 0.02);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .image-upload-area:hover {
            border-color: var(--primary-color);
            background: rgba(37, 99, 235, 0.05);
        }

        .image-upload-area.dragover {
            border-color: var(--success-color);
            background: rgba(16, 185, 129, 0.1);
        }

        .btn-custom {
            padding: 0.75rem 2rem;
            border-radius: 25px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            border: none;
            position: relative;
            overflow: hidden;
        }

        .btn-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-custom:hover::before {
            left: 100%;
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary-color), #1d4ed8);
            color: white;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(37, 99, 235, 0.4);
        }

        .btn-secondary-custom {
            background: linear-gradient(135deg, var(--secondary-color), #475569);
            color: white;
        }

        .btn-secondary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(100, 116, 139, 0.4);
        }

        .alert-custom {
            border-radius: 10px;
            border: none;
            padding: 1rem 1.5rem;
            margin-bottom: 1rem;
        }

        .alert-danger-custom {
            background: linear-gradient(135deg, #fef2f2, #fee2e2);
            color: #991b1b;
            border-left: 4px solid var(--danger-color);
        }

        .loading-spinner {
            display: none;
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
            margin-right: 0.5rem;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .package-info-card {
            background: white;
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 1rem;
            box-shadow: var(--shadow);
            border-left: 4px solid var(--primary-color);
        }

        .info-item {
            display: flex;
            align-items: center;
            margin-bottom: 0.5rem;
        }

        .info-label {
            font-weight: 600;
            color: var(--secondary-color);
            min-width: 120px;
        }

        .info-value {
            color: #374151;
        }

        @media (max-width: 768px) {
            .form-container {
                margin: 1rem;
                padding: 1rem;
            }

            .form-header h2 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-container fade-in">
            <div class="form-header">
                <h2><i class="fas fa-edit me-2"></i>Edit Travel Package</h2>
                <p class="mb-0 mt-2">Update package information and media</p>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger-custom">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Error:</strong> <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <!-- Package Info Display -->
            <div class="package-info-card">
                <h5><i class="fas fa-info-circle me-2"></i>Current Package Information</h5>
                <div class="row">
                    <div class="col-md-6">
                        <div class="info-item">
                            <span class="info-label">Package ID:</span>
                            <span class="info-value">#<?= htmlspecialchars($package['id']) ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Title:</span>
                            <span class="info-value"><?= htmlspecialchars($package['title']) ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Price:</span>
                            <span class="info-value">$<?= number_format($package['price'], 2) ?></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-item">
                            <span class="info-label">Duration:</span>
                            <span class="info-value"><?= htmlspecialchars($package['duration']) ?> days</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Type:</span>
                            <span class="info-value"><?= htmlspecialchars($package['package_type']) ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Location ID:</span>
                            <span class="info-value">#<?= htmlspecialchars($package['location_id']) ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <form method="post" enctype="multipart/form-data" id="packageForm">
                <div class="form-section">
                    <h4><i class="fas fa-box me-2"></i>Package Information</h4>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="title" class="form-label">
                                <i class="fas fa-tag me-1"></i>Package Title *
                            </label>
                            <input type="text" name="title" id="title" class="form-control"
                                   value="<?= htmlspecialchars($package['title']) ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="package_type" class="form-label">
                                <i class="fas fa-cube me-1"></i>Package Type *
                            </label>
                            <input type="text" name="package_type" id="package_type" class="form-control"
                                   value="<?= htmlspecialchars($package['package_type']) ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">
                            <i class="fas fa-align-left me-1"></i>Description *
                        </label>
                        <textarea name="description" id="description" class="form-control" rows="4" required><?= htmlspecialchars($package['description']) ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="price" class="form-label">
                                <i class="fas fa-dollar-sign me-1"></i>Price ($) *
                            </label>
                            <input type="number" name="price" id="price" class="form-control"
                                   value="<?= htmlspecialchars($package['price']) ?>" step="0.01" min="0" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="duration" class="form-label">
                                <i class="fas fa-calendar me-1"></i>Duration (days) *
                            </label>
                            <input type="number" name="duration" id="duration" class="form-control"
                                   value="<?= htmlspecialchars($package['duration']) ?>" min="1" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="location_id" class="form-label">
                                <i class="fas fa-map-marker-alt me-1"></i>Location *
                            </label>
                            <select name="location_id" id="location_id" class="form-control" required>
                                <option value="">Select Location</option>
                                <?php foreach ($locations as $loc): ?>
                                    <option value="<?= $loc['id'] ?>" <?= $loc['id'] == $package['location_id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($loc['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h4><i class="fas fa-images me-2"></i>Package Images</h4>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="current-image-container">
                                <h6><i class="fas fa-eye me-1"></i>Current Image</h6>
                                <?php if ($package['image']): ?>
                                    <img src="uploads/<?= htmlspecialchars($package['image']) ?>"
                                         alt="Current Package Image" class="current-image">
                                    <p class="mt-2 mb-0">
                                        <small class="text-muted">
                                            <i class="fas fa-file me-1"></i>
                                            <?= htmlspecialchars($package['image']) ?>
                                        </small>
                                    </p>
                                <?php else: ?>
                                    <div class="text-center text-muted">
                                        <i class="fas fa-image fa-3x mb-2"></i>
                                        <p>No image uploaded</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="image-upload-area" onclick="document.getElementById('image').click()">
                                <h6><i class="fas fa-cloud-upload-alt me-1"></i>Upload New Image</h6>
                                <p class="mb-2">Click to browse or drag and drop</p>
                                <input type="file" name="image" id="image" class="form-control"
                                       accept="image/*" style="display: none;">
                                <small class="text-muted">Leave empty to keep current image</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-custom btn-primary-custom me-3">
                        <span class="loading-spinner" id="submitSpinner"></span>
                        <i class="fas fa-save me-2"></i>Update Package
                    </button>
                    <a href="index.php?page=packages" class="btn btn-custom btn-secondary-custom">
                        <i class="fas fa-times me-2"></i>Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Form submission with loading state
        document.getElementById('packageForm').addEventListener('submit', function() {
            const spinner = document.getElementById('submitSpinner');
            const button = this.querySelector('button[type="submit"]');
            spinner.style.display = 'inline-block';
            button.disabled = true;
        });

        // Image upload preview
        document.getElementById('image').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const uploadArea = document.querySelector('.image-upload-area');
                    uploadArea.innerHTML = `
                        <h6><i class="fas fa-check-circle me-1 text-success"></i>Image Selected</h6>
                        <img src="${e.target.result}" alt="Preview" style="max-width: 100%; max-height: 150px; border-radius: 8px; margin: 10px 0;">
                        <p class="mb-0">${file.name} (${(file.size / 1024).toFixed(1)} KB)</p>
                    `;
                };
                reader.readAsDataURL(file);
            }
        });

        // Drag and drop functionality
        const uploadArea = document.querySelector('.image-upload-area');
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            uploadArea.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            uploadArea.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            uploadArea.addEventListener(eventName, unhighlight, false);
        });

        function highlight(e) {
            uploadArea.classList.add('dragover');
        }

        function unhighlight(e) {
            uploadArea.classList.remove('dragover');
        }

        uploadArea.addEventListener('drop', handleDrop, false);

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            document.getElementById('image').files = files;
            document.getElementById('image').dispatchEvent(new Event('change'));
        }

        // Auto-hide alerts after 5 seconds
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
                });
        }, 5000);
    </script>
</body>
</html>
