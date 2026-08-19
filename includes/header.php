<?php
if (!isset($page_title)) {
    $page_title = 'Sleep & Mood Tracker';
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($page_title); ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<header class="site-header">
    <nav class="nav">
        <a class="brand" href="dashboard.php"><span>SM</span> Sleep & Mood</a>
        <div class="nav-links">
            <a href="dashboard.php">Dashboard</a>
            <a href="profile.php">Profile</a>
            <a href="checkin.php">Check-In</a>
            <a href="history.php">History</a>
            <a href="report.php">Report</a>
            <a href="content.php">Wellness Content</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
            <?php endif; ?>
        </div>
    </nav>
</header>
<main class="container">
