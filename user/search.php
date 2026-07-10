<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_login();

$search_term = isset($_GET['q']) ? sanitize_input($_GET['q']) : '';
$category_id = isset($_GET['category']) ? filter_input(INPUT_GET, 'category', FILTER_SANITIZE_NUMBER_INT) : '';
$report_type = isset($_GET['type']) ? $_GET['type'] : '';

$categories = $conn->query("SELECT * FROM categories");

$sql = "SELECT r.*, c.category_name, u.full_name FROM reports r 
        JOIN categories c ON r.category_id = c.category_id 
        JOIN users u ON r.user_id = u.user_id 
        WHERE 1=1";
$params = [];
$types = '';

if ($search_term) {
    $sql .= " AND (r.item_name LIKE ? OR r.description LIKE ?)";
    $search_param = "%$search_term%";
    $params[] = $search_param;
    $params[] = $search_param;
    $types .= 'ss';
}

if ($category_id) {
    $sql .= " AND r.category_id = ?";
    $params[] = $category_id;
    $types .= 'i';
}

if ($report_type && in_array($report_type, ['lost', 'found'])) {
    $sql .= " AND r.report_type = ?";
    $params[] = $report_type;
    $types .= 's';
}

$sql .= " ORDER BY r.created_at DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$results = $stmt->get_result();

$page_title = "Search Items";
$page_css = "search";
$page_js = "search";
?>
<?php include '../includes/dashboard_no_header.php'; ?>

<div class="dashboard-layout">
    <?php include '../includes/user_sidebar.php'; ?>
    
    <main class="main-content">
        <h1>Search Items</h1>
        
        <div class="card">
            <form method="GET" action="search.php" class="search-form">
                <div class="form-row">
                    <div class="form-group">
                        <input type="text" name="q" placeholder="Search by name or description..." value="<?= htmlspecialchars($search_term) ?>">
                    </div>
                    
                    <div class="form-group">
                        <select name="category">
                            <option value="">All Categories</option>
                            <?php while ($cat = $categories->fetch_assoc()): ?>
                                <option value="<?= $cat['category_id'] ?>" <?= $category_id == $cat['category_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['category_name']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <select name="type">
                            <option value="">All Types</option>
                            <option value="lost" <?= $report_type == 'lost' ? 'selected' : '' ?>>Lost</option>
                            <option value="found" <?= $report_type == 'found' ? 'selected' : '' ?>>Found</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Search</button>
                </div>
            </form>
        </div>
        
		<div class="results-grid">
			<?php while ($item = $results->fetch_assoc()): ?>
				<?php
					$imageSrc = null;
					if (!empty($item['image_path'])) {
                        $possiblePath = realpath(__DIR__ . '/../' . ltrim($item['image_path'], '/'));
                        if ($possiblePath && file_exists($possiblePath)) {
                            $imageSrc = asset(ltrim($item['image_path'], '/'));
						}
					}
				?>
				<div class="item-card">
					<div class="item-media">
						<?php if ($imageSrc): ?>
                            <img src="<?= htmlspecialchars($imageSrc) ?>" alt="<?= htmlspecialchars($item['item_name']) ?>">
						<?php else: ?>
							<div class="no-image" aria-hidden="true"></div>
						<?php endif; ?>
						<div class="item-badges">
							<span class="badge badge-<?= $item['report_type'] ?>"><?= ucfirst($item['report_type']) ?></span>
							<span class="badge badge-<?= $item['status'] ?>"><?= ucfirst($item['status']) ?></span>
						</div>
					</div>
					
                    <div class="item-info">
                        <h3 class="item-title"><?= htmlspecialchars($item['item_name']) ?></h3>
                        <p class="item-category"><?= htmlspecialchars($item['category_name']) ?></p>
                        <?php if ($item['description']): ?>
                            <p class="item-description"><?= htmlspecialchars(substr($item['description'], 0, 120)) ?>...</p>
                        <?php endif; ?>
                        <?php if ($item['location']): ?>
                            <p class="item-location">📍 <?= htmlspecialchars($item['location']) ?></p>
                        <?php endif; ?>
						<div class="item-footer">
							<p class="item-reporter"><?= htmlspecialchars($item['full_name']) ?></p>
                            <a href="view_report.php?id=<?= $item['report_id'] ?>" class="btn btn-primary btn-sm">View Details</a>
						</div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </main>
</div>

<?php include '../includes/footer.php'; ?>

