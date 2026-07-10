<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$page_title = "Home";
$page_css = "index";
?>
<?php include 'includes/header.php'; ?>

<main class="hero-section">
    <div class="hero-container">
        <div class="hero-content">
            <h1>FindBack</h1>
            <p>Your trusted platform for lost and found items</p>
            <div class="hero-buttons">
                <a href="<?= asset('auth/login.php') ?>" class="btn btn-primary">Get Started</a>
                <a href="<?= asset('user/search.php') ?>" class="btn btn-secondary">Search Items</a>
            </div>
        </div>
        <div class="hero-image">
            <img src="<?= asset('assets/images/Dark.png') ?>" alt="FindBack illustration">
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>

