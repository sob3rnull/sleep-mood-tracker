<?php
require_once '../database/db_connect.php';
require_once '../includes/functions.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT user_id, username, email, password FROM users WHERE email = ? AND role = 'user'");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        redirect('dashboard.php');
    }

    $message = 'Invalid email or password.';
}

$page_title = 'Login';
require_once '../includes/header.php';
?>
<section class="auth-card">
    <h1>User Login</h1>
    <p class="muted">Login to access your personal wellbeing dashboard.</p>
    <?php if ($message): ?><div class="alert danger"><?php echo e($message); ?></div><?php endif; ?>
    <form method="post">
        <label>Email <input type="email" name="email" required></label>
        <label>Password <input type="password" name="password" required></label>
        <button type="submit">Login</button>
    </form>
    <p class="muted">New user? <a href="register.php">Create an account</a></p>
    <p class="muted">Admin? <a href="../admin/login.php">Go to admin login</a></p>
</section>
<?php require_once '../includes/footer.php'; ?>
