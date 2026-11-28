<?php
require_once 'config.php';

if (!is_logged_in()) {
    header('Location: login.php');
    exit;
}

$stmt = $pdo->prepare('SELECT full_name, email, created_at FROM users WHERE id = ?');
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user) {
    header('Location: logout.php');
    exit;
}

$memberSince = date('d M Y', strtotime($user['created_at']));
$hour = (int) date('H');
if ($hour < 12) {
    $greeting = 'Good morning';
} elseif ($hour < 17) {
    $greeting = 'Good afternoon';
} else {
    $greeting = 'Good evening';
}

$pageTitle = 'Dashboard';
include 'header.php';
?>
<section class="dashboard">
    <h2>
        <?php echo e($greeting . ', ' . $user['full_name']); ?>
    </h2>
    <p>Welcome to your personal dashboard.</p>

    <div class="card-grid">
        <div class="card">
            <h3>Full Name</h3>
            <p>
                <?php echo e($user['full_name']); ?>
            </p>
        </div>
        <div class="card">
            <h3>Email Address</h3>
            <p>
                <?php echo e($user['email']); ?>
            </p>
        </div>
        <div class="card">
            <h3>Member Since</h3>
            <p>
                <?php echo e($memberSince); ?>
            </p>
        </div>
        <div class="card">
            <h3>Current Session Started</h3>
            <p>
                <?php echo e($_SESSION['login_time']); ?>
            </p>
        </div>
    </div>

    <a class="btn btn-danger" href="logout.php">Logout</a>
</section>
<?php include 'footer.php'; ?>