<?php
require_once '../database/db_connect.php';
require_once '../includes/functions.php';
require_admin();

if (isset($_GET['delete'])) {
    $factor_id = (int)$_GET['delete'];
    $stmt = $conn->prepare('DELETE FROM lifestyle_factors WHERE factor_id = ?');
    $stmt->bind_param('i', $factor_id);
    $stmt->execute();
    redirect('factors.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $factor = trim($_POST['factor_name'] ?? '');
    if ($factor !== '') {
        $stmt = $conn->prepare('INSERT IGNORE INTO lifestyle_factors (factor_name) VALUES (?)');
        $stmt->bind_param('s', $factor);
        $stmt->execute();
    }
}

$factors = get_factor_list($conn);
$page_title = 'Manage Factors';
require_once 'header.php';
?>
<section class="page-heading">
    <h1>Manage Feedback Categories</h1>
    <p>Admin can maintain lifestyle factors used in user check-ins and analysis.</p>
</section>
<section class="grid two">
    <article class="card">
        <h2>Add Factor</h2>
        <form method="post">
            <label>Factor name <input name="factor_name" required></label>
            <button type="submit">Add Factor</button>
        </form>
    </article>
    <article class="card">
        <h2>Factor List</h2>
        <?php foreach ($factors as $factor): ?>
            <div class="list-item compact">
                <strong><?php echo e($factor['factor_name']); ?></strong>
                <a class="danger-link" href="?delete=<?php echo e($factor['factor_id']); ?>" onclick="return confirm('Delete this factor?')">Delete</a>
            </div>
        <?php endforeach; ?>
    </article>
</section>
<?php require_once 'footer.php'; ?>
