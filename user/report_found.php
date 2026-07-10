<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_login();

$categories = $conn->query("SELECT * FROM categories");

$page_title = "Report Found Item";
$page_css = "report";
$page_js = "report";
?>
<?php include '../includes/dashboard_no_header.php'; ?>

<div class="dashboard-layout">
    <?php include '../includes/user_sidebar.php'; ?>
    
    <main class="main-content">
        <h1>Report Found Item</h1>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        
        <div class="card">
			<form id="reportForm" method="POST" action="process/report_found_process.php" enctype="multipart/form-data" class="report-form">
                <input type="hidden" name="csrf_token" value="<?= csrf_token(); ?>">
				<div class="form-grid">
					<div class="form-group">
						<label for="item_name">Item Name *</label>
						<input type="text" id="item_name" name="item_name" placeholder="e.g. iPhone 13 Pro, Wallet..." required>
					</div>
					
					<div class="form-group">
						<label for="category_id">Category *</label>
						<select id="category_id" name="category_id" required>
							<option value="">Select Category</option>
							<?php while ($cat = $categories->fetch_assoc()): ?>
								<option value="<?= $cat['category_id'] ?>"><?= htmlspecialchars($cat['category_name']) ?></option>
							<?php endwhile; ?>
						</select>
					</div>
					
					<div class="form-group span-2">
						<label for="description">Description</label>
						<textarea id="description" name="description" rows="5" placeholder="Add clear details that help identify the item (brand, color, unique marks)..."></textarea>
					</div>
					
					<div class="form-group">
						<label for="location">Location Found *</label>
						<input type="text" id="location" name="location" placeholder="Where did you find it?" required>
					</div>
					
					<div class="form-group">
						<label for="date_reported">Date Found *</label>
						<input type="date" id="date_reported" name="date_reported" required>
					</div>
					
					<div class="form-group span-2">
						<label for="image">Item Image</label>
						<div class="file-drop" id="imageDrop">
							<input type="file" id="image" name="image" accept="image/*">
							<div class="file-drop-content">
								<span class="file-drop-icon" aria-hidden="true">
									<?= icon_svg('upload') ?>
								</span>
								<div class="file-drop-text">
									<strong>Click to upload</strong> or drag & drop
									<span class="hint">PNG or JPG up to 5MB</span>
								</div>
							</div>
						</div>
						<small class="field-hint" id="imageName"></small>
					</div>
				</div>

				<div class="form-actions">
					<button type="submit" class="btn btn-primary">Submit Report</button>
				</div>
			</form>
        </div>
    </main>
</div>

<?php include '../includes/footer.php'; ?>

