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

    if ($image && file_exists("../../uploads/$image")) {
        unlink("../../uploads/$image");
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

    .add-package-btn {
        background: rgba(255, 255, 255, 0.2);
        border: 2px solid rgba(255, 255, 255, 0.3);
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .add-package-btn:hover {
        background: white;
        color: var(--primary-color);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    .packages-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .package-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: var(--shadow);
        transition: all 0.3s ease;
        border: 1px solid var(--border-color);
    }

    .package-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
    }

    .package-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-bottom: 1px solid var(--border-color);
    }

    .package-content {
        padding: 1.5rem;
    }

    .package-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--primary-color);
        margin-bottom: 0.5rem;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .package-description {
        color: var(--secondary-color);
        font-size: 0.9rem;
        margin-bottom: 1rem;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .package-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .package-price {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--success-color);
    }

    .package-duration {
        background: linear-gradient(135deg, var(--info-color), #0891b2);
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 15px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .package-location {
        background: linear-gradient(135deg, var(--warning-color), #d97706);
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 15px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .package-created {
        font-size: 0.8rem;
        color: var(--secondary-color);
        margin-bottom: 1rem;
    }

    .package-actions {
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
        flex: 1;
        min-width: 80px;
    }

    .btn-view {
        background: linear-gradient(135deg, var(--info-color), #0891b2);
        color: white;
    }

    .btn-edit {
        background: linear-gradient(135deg, var(--warning-color), #d97706);
        color: white;
    }

    .btn-delete {
        background: linear-gradient(135deg, var(--danger-color), #dc2626);
        color: white;
    }

    .btn-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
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

    .stats-bar {
        background: linear-gradient(135deg, var(--success-color), #059669);
        color: white;
        padding: 1rem;
        border-radius: 10px;
        margin-bottom: 2rem;
        text-align: center;
    }

    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            text-align: center;
        }

        .packages-grid {
            grid-template-columns: 1fr;
        }

        .package-meta {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
        }

        .package-actions {
            justify-content: center;
        }
    }
</style>

<div class="packages-container">
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1>
                <i class="fas fa-box me-3"></i>All Travel Packages
            </h1>
            <p class="mb-0 opacity-75">Manage and organize your travel packages</p>
        </div>
        <a href="index.php?page=addnewpackage" class="add-package-btn">
            <i class="fas fa-plus me-2"></i>Add New Package
        </a>
    </div>

    <!-- Stats Bar -->
    <div class="stats-bar">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h5 class="mb-0">
                    <i class="fas fa-chart-line me-2"></i>Total Packages: <?php echo count($packages); ?>
                </h5>
            </div>
            <div class="col-md-6 text-md-end">
                <small>Last updated: <?php echo date('M d, Y H:i'); ?></small>
            </div>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="search-filters">
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-bold">
                    <i class="fas fa-search me-1"></i>Search Packages
                </label>
                <input type="text" class="form-control search-input" id="searchInput" placeholder="Search by title, description, or location...">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold">
                    <i class="fas fa-sort me-1"></i>Sort By
                </label>
                <select class="form-select filter-select" id="sortSelect">
                    <option value="newest">Newest First</option>
                    <option value="oldest">Oldest First</option>
                    <option value="price-low">Price: Low to High</option>
                    <option value="price-high">Price: High to Low</option>
                    <option value="title">Title A-Z</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold">
                    <i class="fas fa-filter me-1"></i>Duration Filter
                </label>
                <select class="form-select filter-select" id="durationFilter">
                    <option value="">All Durations</option>
                    <option value="1-3">1-3 Days</option>
                    <option value="4-7">4-7 Days</option>
                    <option value="8-14">1-2 Weeks</option>
                    <option value="15+">2+ Weeks</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-outline-secondary w-100" onclick="resetFilters()">
                    <i class="fas fa-undo me-1"></i>Reset
                </button>
            </div>
        </div>
    </div>

    <!-- Packages Grid -->
    <div class="packages-grid" id="packagesContainer">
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
                <div class="package-card" data-title="<?php echo htmlspecialchars(strtolower($row['title'])); ?>" data-description="<?php echo htmlspecialchars(strtolower($row['description'])); ?>" data-location="<?php echo htmlspecialchars(strtolower($locationName)); ?>" data-price="<?php echo $row['price']; ?>" data-duration="<?php echo $row['duration']; ?>" data-created="<?php echo strtotime($row['created_at']); ?>">
                    <img src="../../uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="Package Image" class="package-image" onerror="this.src='https://via.placeholder.com/350x200/cccccc/666666?text=No+Image'">
                    <div class="package-content">
                        <h5 class="package-title"><?php echo htmlspecialchars($row['title']); ?></h5>
                        <p class="package-description"><?php echo htmlspecialchars($row['description']); ?></p>

                        <div class="package-meta">
                            <span class="package-price">$<?php echo number_format((float)$row['price'], 2); ?></span>
                            <span class="package-duration">
                                <i class="fas fa-clock me-1"></i><?php echo (int)$row['duration']; ?> days
                            </span>
                        </div>

                        <div class="package-location mb-2">
                            <i class="fas fa-map-marker-alt me-1"></i><?php echo htmlspecialchars($locationName); ?>
                        </div>

                        <div class="package-created">
                            <i class="fas fa-calendar me-1"></i>Created: <?php echo date('M d, Y', strtotime($row['created_at'])); ?>
                        </div>

                        <div class="package-actions">
                            <a href="view_package.php?id=<?php echo $encrypted_id; ?>" class="btn-action btn-view" title="View Package">
                                <i class="fas fa-eye me-1"></i>View
                            </a>
                            <a href="index.php?page=edit_package&id=<?php echo $encrypted_id; ?>" class="btn-action btn-edit" title="Edit Package">
                                <i class="fas fa-edit me-1"></i>Edit
                            </a>
                            <a href="index.php?page=packages&delete_id=<?php echo $encrypted_id; ?>" class="btn-action btn-delete" title="Delete Package" onclick="return confirm('Are you sure you want to delete this package?')">
                                <i class="fas fa-trash me-1"></i>Delete
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-box-open"></i>
                <h4>No Packages Found</h4>
                <p class="mb-3">You haven't added any travel packages yet.</p>
                <a href="index.php?page=addnewpackage" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Add Your First Package
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    // Search and Filter Functionality
    document.getElementById('searchInput').addEventListener('input', filterPackages);
    document.getElementById('sortSelect').addEventListener('change', filterPackages);
    document.getElementById('durationFilter').addEventListener('change', filterPackages);

    function filterPackages() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        const sortBy = document.getElementById('sortSelect').value;
        const durationFilter = document.getElementById('durationFilter').value;
        const packages = document.querySelectorAll('.package-card');

        let visiblePackages = [];

        packages.forEach(pkg => {
            const title = pkg.dataset.title;
            const description = pkg.dataset.description;
            const location = pkg.dataset.location;
            const price = parseFloat(pkg.dataset.price);
            const duration = parseInt(pkg.dataset.duration);
            const created = parseInt(pkg.dataset.created);

            let show = true;

            // Search filter
            if (searchTerm && !title.includes(searchTerm) && !description.includes(searchTerm) && !location.includes(searchTerm)) {
                show = false;
            }

            // Duration filter
            if (durationFilter) {
                if (durationFilter === '1-3' && (duration < 1 || duration > 3)) show = false;
                if (durationFilter === '4-7' && (duration < 4 || duration > 7)) show = false;
                if (durationFilter === '8-14' && (duration < 8 || duration > 14)) show = false;
                if (durationFilter === '15+' && duration < 15) show = false;
            }

            if (show) {
                visiblePackages.push(pkg);
                pkg.style.display = 'block';
            } else {
                pkg.style.display = 'none';
            }
        });

        // Sorting
        if (sortBy !== 'newest') {
            visiblePackages.sort((a, b) => {
                switch (sortBy) {
                    case 'oldest':
                        return parseInt(a.dataset.created) - parseInt(b.dataset.created);
                    case 'price-low':
                        return parseFloat(a.dataset.price) - parseFloat(b.dataset.price);
                    case 'price-high':
                        return parseFloat(b.dataset.price) - parseFloat(a.dataset.price);
                    case 'title':
                        return a.dataset.title.localeCompare(b.dataset.title);
                    default:
                        return 0;
                }
            });

            const container = document.getElementById('packagesContainer');
            visiblePackages.forEach(pkg => container.appendChild(pkg));
        }
    }

    function resetFilters() {
        document.getElementById('searchInput').value = '';
        document.getElementById('sortSelect').value = 'newest';
        document.getElementById('durationFilter').value = '';
        filterPackages();
    }

    // No animation to avoid flickering
</script>
