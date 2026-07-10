<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_login();

$categories = $conn->query("SELECT * FROM categories");

$page_title = "Report Lost Item";
$page_css = "report";
$page_js = "report";
?>
<?php include '../includes/dashboard_no_header.php'; ?>

<div class="dashboard-layout">
    <?php include '../includes/user_sidebar.php'; ?>
    
    <main class="main-content">
        <h1>Report Lost Item</h1>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        
		<div class="card">
			<div class="form-header">
				<div class="form-header-title">
					<span class="form-header-icon" aria-hidden="true">
						<?= icon_svg('info') ?>
					</span>
					<div>
						<h2>Report Lost Item</h2>
						<p>Please fill in the details of your lost item.</p>
					</div>
				</div>
			</div>
			
			<form id="reportForm" method="POST" action="process/report_lost_process.php" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= csrf_token(); ?>">
				<div class="form-grid">
					<div class="form-group">
						<label>Item Name *</label>
						<input type="text" name="item_name" placeholder="e.g., Black Wallet" required>
					</div>
					
					<div class="form-group">
						<label>Category *</label>
						<select name="category_id" required>
							<option value="">Select Category</option>
							<?php while ($cat = $categories->fetch_assoc()): ?>
								<option value="<?= $cat['category_id'] ?>"><?= htmlspecialchars($cat['category_name']) ?></option>
							<?php endwhile; ?>
						</select>
					</div>
					
					<div class="form-group full">
						<label>Description</label>
						<textarea name="description" rows="4" placeholder="Describe identifying details, color, brand, etc."></textarea>
					</div>
					
					<div class="form-group">
						<label>Location</label>
						<input type="text" name="location" placeholder="Where you think it was lost">
					</div>
					
					<div class="form-group">
						<label>Date Lost *</label>
						<input type="date" name="date_reported" required>
					</div>
					
					<div class="form-group full">
						<label>Item Image</label>
						<input type="file" name="image" accept="image/*">
						<small class="field-hint">Optional: Add a clear photo to help identify the item.</small>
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

