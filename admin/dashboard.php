<?php
require_once '../database/db_connect.php';
require_once '../includes/functions.php';
require_admin();

$total_users = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role = 'user'")->fetch_assoc()['total'];
$total_records = $conn->query('SELECT COUNT(*) AS total FROM sleep_mood_records')->fetch_assoc()['total'];
$total_contents = $conn->query('SELECT COUNT(*) AS total FROM wellness_contents')->fetch_assoc()['total'];
$common_problem = $conn->query(
    'SELECT f.factor_name, COUNT(*) AS total
     FROM record_factors rf
     JOIN lifestyle_factors f ON rf.factor_id = f.factor_id
     GROUP BY f.factor_id
     ORDER BY total DESC
     LIMIT 1'
)->fetch_assoc();

$page_title = 'Admin Dashboard';
require_once 'header.php';
?>
<section class="page-heading">
    <h1>Admin Dashboard</h1>
    <p>Monitor general system usage and manage educational wellbeing resources.</p>
</section>
<section class="stats-grid">
    <article class="stat"><span>Total users</span><strong><?php echo e($total_users); ?></strong></article>
    <article class="stat"><span>Total records</span><strong><?php echo e($total_records); ?></strong></article>
    <article class="stat"><span>Content posts</span><strong><?php echo e($total_contents); ?></strong></article>
    <article class="stat"><span>Common factor</span><strong><?php echo e($common_problem['factor_name'] ?? '-'); ?></strong></article>
</section>
<section class="card">
    <h2>Admin Function</h2>
    <p>The admin side supports the business information system by maintaining wellness content, managing factor categories, and viewing general system statistics.</p>
</section>
<?php require_once 'footer.php'; ?>
