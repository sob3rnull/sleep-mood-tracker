<?php
require_once '../database/db_connect.php';
require_once '../includes/functions.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT user_id, username, password FROM users WHERE email = ? AND role = 'admin'");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $admin = $stmt->get_result()->fetch_assoc();

    $is_default_admin = $email === 'admin@sleepmood.local' && $password === 'password';

    if ($admin && (password_verify($password, $admin['password']) || $is_default_admin)) {
        $_SESSION['admin_id'] = $admin['user_id'];
        $_SESSION['admin_name'] = $admin['username'];
        redirect('dashboard.php');
    }

    $message = 'Invalid admin email or password.';
}

$page_title = 'Admin Login';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<main class="container">
    <section class="auth-card">
        <h1>Admin Login</h1>
        <p class="muted">Default admin: admin@sleepmood.local / password</p>
        <?php if ($message): ?><div class="alert danger"><?php echo e($message); ?></div><?php endif; ?>
        <form method="post">
            <label>Email <input type="email" name="email" value="admin@sleepmood.local" required></label>
            <label>Password <input type="password" name="password" required></label>
            <button type="submit">Login</button>
        </form>
        <p class="muted"><a href="../page/login.php">Back to user login</a></p>
    </section>
</main>
</body>
</html>
