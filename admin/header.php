<?php
if (!isset($page_title)) {
    $page_title = 'Admin Panel';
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
        <a class="brand" href="dashboard.php"><span>AD</span> Admin Panel</a>
        <div class="nav-links">
            <a href="dashboard.php">Dashboard</a>
            <a href="contents.php">Content</a>
            <a href="factors.php">Factors</a>
            <a href="logout.php">Logout</a>
        </div>
    </nav>
</header>
<main class="container">
