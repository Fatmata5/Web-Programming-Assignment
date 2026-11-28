<?php
require_once 'config.php';

if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$errors = [];
$email = '';
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid form submission. Please try again.';
    }

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $errors[] = 'Please enter both your email and password.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('SELECT id, full_name, email, password_hash FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['login_time'] = date('d M Y, H:i');
            header('Location: dashboard.php');
            exit;
        } else {
            $errors[] = 'Incorrect email or password.';
        }
    }
}

$pageTitle = 'Login';
include 'header.php';
?>
<section class="form-box">
    <h2>Login to Your Account</h2>

    <?php if ($flash): ?>
        <div class="alert alert-success">
            <p>
                <?php echo e($flash); ?>
            </p>
        </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $error): ?>
                <p>
                    <?php echo e($error); ?>
                </p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="login.php" novalidate>
        <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">

        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" value="<?php echo e($email); ?>" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <button type="submit" class="btn">Login</button>
    </form>

    <p class="form-note">New here? <a href="signup.php">Create an account</a></p>
</section>
<?php include 'footer.php'; ?>