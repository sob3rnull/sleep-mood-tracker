<?php
require_once '../database/db_connect.php';
require_once '../includes/functions.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $email === '' || $password === '') {
        $message = 'Please fill all fields.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare('INSERT INTO users (username, email, password) VALUES (?, ?, ?)');
        $stmt->bind_param('sss', $username, $email, $hash);

        if ($stmt->execute()) {
            $_SESSION['user_id'] = $stmt->insert_id;
            $_SESSION['username'] = $username;
            redirect('profile.php');
        } else {
            $message = 'Email is already registered.';
        }
    }
}

$page_title = 'Register';
require_once '../includes/header.php';
?>
<section class="auth-card">
    <h1>Create Account</h1>
    <p class="muted">Register to keep your sleep and mood records private.</p>
    <?php if ($message): ?><div class="alert danger"><?php echo e($message); ?></div><?php endif; ?>
    <form method="post">
        <label>User name <input name="username" required></label>
        <label>Email <input type="email" name="email" required></label>
        <label>Password <input type="password" name="password" required></label>
        <button type="submit">Create Account</button>
    </form>
    <p class="muted">Already have an account? <a href="login.php">Login</a></p>
</section>
<?php require_once '../includes/footer.php'; ?>
