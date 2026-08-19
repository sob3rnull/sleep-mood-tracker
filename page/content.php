<?php
require_once '../database/db_connect.php';
require_once '../includes/functions.php';
require_user();

$result = $conn->query('SELECT category, title, body, created_at FROM wellness_contents ORDER BY created_at DESC');
$contents = $result->fetch_all(MYSQLI_ASSOC);

$page_title = 'Wellness Content';
require_once '../includes/header.php';
?>
<section class="page-heading">
    <h1>Wellness Content</h1>
    <p>Educational sleep, stress, mood, and lifestyle content managed by the admin.</p>
</section>
<section class="content-grid">
    <?php foreach ($contents as $content): ?>
        <article class="card">
            <span class="badge"><?php echo e($content['category']); ?></span>
            <h2><?php echo e($content['title']); ?></h2>
            <p><?php echo e($content['body']); ?></p>
        </article>
    <?php endforeach; ?>
</section>
<?php require_once '../includes/footer.php'; ?>
