<?php
//require_once 'config/class.user.php'; // Adjust path if needed
$USER = new USER();

$errmsg = '';
$successmsg = '';

// Fetch all locations
$loc_stmt = $USER->runQuery("SELECT * FROM locations");
$loc_stmt->execute();
$locations = $loc_stmt->fetchAll(PDO::FETCH_ASSOC);

// Form submission
if (isset($_POST['btnsave'])) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $price = $_POST['price'];
    $duration = $_POST['duration'];
    $location_id = $_POST['location_id'];

    $imgfile = $_FILES['package_image']['name'];
    $tmp_dir = $_FILES['package_image']['tmp_name'];
    $imgsize = $_FILES['package_image']['size'];

    // Input validation
    if (empty($title) || empty($description) || empty($price) || empty($duration) || empty($imgfile)) {
        $errmsg = "All fields are required!";
    } elseif (!is_numeric($price) || $price <= 0) {
        $errmsg = "Price must be a positive number!";
    } elseif (!is_numeric($duration) || $duration <= 0) {
        $errmsg = "Duration must be a positive number!";
    } else {
        $upload_dir = "../../uploads/"; // Fixed path to match packages.php
        $imgext = strtolower(pathinfo($imgfile, PATHINFO_EXTENSION));
        $valid_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        $packagepic = uniqid("pkg_") . "." . $imgext;

        if (in_array($imgext, $valid_extensions) && $imgsize <= 5000000) {
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            if (move_uploaded_file($tmp_dir, $upload_dir . $packagepic)) {
                try {
                    // Insert new package
                    $stmt = $USER->runQuery("INSERT INTO packages (title, description, price, duration, image, location_id)
                                             VALUES (:title, :desc, :price, :dur, :image, :loc)");
                    $stmt->bindParam(':title', $title);
                    $stmt->bindParam(':desc', $description);
                    $stmt->bindParam(':price', $price);
                    $stmt->bindParam(':dur', $duration);
                    $stmt->bindParam(':image', $packagepic);
                    $stmt->bindParam(':loc', $location_id);

                    if ($stmt->execute()) {
                        $lastId = $USER->lastID();

                        // Get active users
                        $users_stmt = $USER->runQuery("SELECT id, user_email FROM users WHERE status = 'active'");
                        $users_stmt->execute();
                        $users = $users_stmt->fetchAll(PDO::FETCH_ASSOC);

                        foreach ($users as $user) {
                            $userId = $user['id'];
                            $email = $user['user_email'];

                            $subject = "New Travel Package: $title";
                            $message = "
                            <html>
                            <body>
                                <h3>New Package Available!</h3>
                                <p><strong>Title:</strong> $title</p>
                                <p><strong>Description:</strong> $description</p>
                                <p><strong>Price:</strong> BDT " . number_format($price, 2) . "</p>
                                <p><strong>Duration:</strong> $duration days</p>
                                <p>Visit our site to book now!</p>
                            </body>
                            </html>";

                            // Add notification
                            $notif_stmt = $USER->runQuery("INSERT INTO notifications (user_id, package_id, message, is_read, created_at)
                                                          VALUES (:uid, :pid, :msg, 0, NOW())");
                            $notif_stmt->execute([
                                ':uid' => $userId,
                                ':pid' => $lastId,
                                ':msg' => "New package: $title"
                            ]);

                            // Send email
                            $USER->sendMail($email, $message, $subject);
                        }

                        $successmsg = "Package added and notifications sent successfully!";
                        header("Location: index.php?page=packages&success=1");
                        exit();
                    } else {
                        $errmsg = "Failed to insert package into database.";
                    }
                } catch (Exception $e) {
                    $errmsg = "Error: " . $e->getMessage();
                }
            } else {
                $errmsg = "Failed to upload image.";
            }
        } else {
            $errmsg = "Invalid image file or file too large (max 5MB).";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Package - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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

        .packages-container {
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
            gap: 1rem;
        }

        .page-header h1 {
            margin: 0;
            font-size: 2rem;
            font-weight: 700;
        }

        .back-btn {
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .back-btn:hover {
            background: white;
            color: var(--primary-color);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .add-package-form {
            background: var(--light-bg);
            border-radius: 12px;
            padding: 1rem;
            border: 1px solid var(--border-color);
            max-width: 100%;
            overflow-x: auto;
            box-sizing: border-box;
        }

        .form-title {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 1rem;
            font-size: 1.25rem;
            text-align: center;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--border-color);
        }

        .form-group {
            margin-bottom: 1rem;
            position: relative;
        }

        .form-label {
            display: block;
            color: var(--secondary-color);
            font-size: 0.875rem;
            font-weight: 500;
            margin-bottom: 0.25rem;
        }

        .form-input-group {
            position: relative;
        }

        .form-input-group i {
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--secondary-color);
            z-index: 1;
            font-size: 1rem;
        }

        .form-input {
            border-radius: 12px;
            border: 2px solid var(--border-color);
            padding: 0.75rem 2.5rem 0.75rem 2.5rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
            min-height: 48px;
            width: 100%;
            box-sizing: border-box;
        }

        .form-input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(30, 58, 138, 0.15);
            transform: translateY(-1px);
            outline: none;
        }

        .form-textarea {
            border-radius: 12px;
            border: 2px solid var(--border-color);
            padding: 0.75rem 2.5rem 0.75rem 2.5rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
            width: 100%;
            box-sizing: border-box;
            resize: vertical;
        }

        .form-textarea:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(30, 58, 138, 0.15);
            transform: translateY(-1px);
            outline: none;
        }

        .form-select {
            border-radius: 12px;
            border: 2px solid var(--border-color);
            padding: 0.75rem 2.5rem 0.75rem 2.5rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
            min-height: 48px;
            width: 100%;
            box-sizing: border-box;
            appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 0.75rem center;
            background-repeat: no-repeat;
            background-size: 1.5em 1.5em;
        }

        .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(30, 58, 138, 0.15);
            transform: translateY(-1px);
            outline: none;
        }

        .form-file {
            border-radius: 12px;
            border: 2px solid var(--border-color);
            padding: 0.75rem 2.5rem 0.75rem 2.5rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
            min-height: 48px;
            width: 100%;
            box-sizing: border-box;
        }

        .form-file:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(30, 58, 138, 0.15);
            transform: translateY(-1px);
            outline: none;
        }

        .btn-submit {
            background: linear-gradient(135deg, var(--success-color), #059669);
            color: white;
            border: none;
            padding: 0.875rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            width: 100%;
            min-height: 48px;
            font-size: 1rem;
            cursor: pointer;
            box-shadow: var(--shadow);
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(6, 95, 70, 0.3);
            background: linear-gradient(135deg, #059669, #047857);
        }

        .alert-custom {
            border-radius: 12px;
            border: none;
            padding: 1rem 1.5rem;
            box-shadow: var(--shadow);
        }

        .image-preview {
            margin-top: 1rem;
            max-width: 200px;
            border-radius: 8px;
            box-shadow: var(--shadow);
        }

        @media (max-width: 768px) {
            .page-header {
                flex-direction: column;
                text-align: center;
            }

            .add-package-form {
                padding: 0.5rem;
            }

            .form-input, .form-textarea, .form-select, .form-file, .btn-submit {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>

<div class="packages-container">
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1>
                <i class="fas fa-plus me-3"></i>Add New Package
            </h1>
            <p class="mb-0 opacity-75">Create a new travel package</p>
        </div>
        <a href="index.php?page=packages" class="back-btn">
            <i class="fas fa-arrow-left me-2"></i>Back to Packages
        </a>
    </div>

    <!-- Alerts -->
    <?php if ($errmsg): ?>
        <div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i><?php echo $errmsg; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($successmsg): ?>
        <div class="alert alert-success alert-custom alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i><?php echo $successmsg; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Add Package Form -->
    <div class="add-package-form">
        <h5 class="form-title">
            <i class="fas fa-box me-2"></i>Package Details
        </h5>
        <form method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="title" class="form-label">Package Title</label>
                <div class="form-input-group">
                    <i class="fas fa-tag"></i>
                    <input type="text" id="title" name="title" class="form-input" placeholder="Enter package title" required>
                </div>
            </div>
            <div class="form-group">
                <label for="description" class="form-label">Description</label>
                <div class="form-input-group">
                    <i class="fas fa-align-left"></i>
                    <textarea id="description" name="description" class="form-textarea" rows="4" placeholder="Enter package description" required></textarea>
                </div>
            </div>
            <div class="form-group">
                <label for="price" class="form-label">Price (BDT)</label>
                <div class="form-input-group">
                    <i class="fas fa-bangladeshi-taka-sign"></i>
                    <input type="number" id="price" name="price" class="form-input" step="0.01" min="0" placeholder="Enter price" required>
                </div>
            </div>
            <div class="form-group">
                <label for="duration" class="form-label">Duration (Days)</label>
                <div class="form-input-group">
                    <i class="fas fa-clock"></i>
                    <input type="number" id="duration" name="duration" class="form-input" min="1" placeholder="Enter duration in days" required>
                </div>
            </div>
            <div class="form-group">
                <label for="location_id" class="form-label">Location</label>
                <div class="form-input-group">
                    <i class="fas fa-map-marker-alt"></i>
                    <select id="location_id" name="location_id" class="form-select" required>
                        <option value="">Select Location</option>
                        <?php foreach ($locations as $loc): ?>
                            <option value="<?php echo $loc['id']; ?>"><?php echo htmlspecialchars($loc['name']); ?>, <?php echo htmlspecialchars($loc['country']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label for="package_image" class="form-label">Package Image</label>
                <div class="form-input-group">
                    <i class="fas fa-image"></i>
                    <input type="file" id="package_image" name="package_image" class="form-file" accept="image/*" required onchange="previewImage(event)">
                </div>
                <img id="imagePreview" class="image-preview" style="display: none;" alt="Image Preview">
            </div>
            <div class="text-end">
                <button type="submit" name="btnsave" class="btn-submit">
                    <i class="fas fa-save me-2"></i>Save Package
                </button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function previewImage(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('imagePreview');
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else {
            preview.style.display = 'none';
        }
    }
</script>
</body>
</html>
