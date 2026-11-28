<?php
$pageTitle = 'Home';
include 'header.php';
?>
<section class="hero">
    <h1>Welcome to Our Web Platform</h1>
    <p>A simple and secure place to create an account, log in and manage your personal dashboard.</p>
    <?php if (is_logged_in()): ?>
        <p>You are logged in as <strong><?php echo e($_SESSION['user_name']); ?></strong>.</p>
        <a class="btn" href="dashboard.php">Go to Dashboard</a>
    <?php else: ?>
        <a class="btn" href="signup.php">Create an Account</a>
        <a class="btn btn-secondary" href="login.php">Login</a>
    <?php endif; ?>
</section>
<?php include 'footer.php'; ?>