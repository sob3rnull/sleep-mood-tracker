<?php
require_once '../database/db_connect.php';
require_once '../includes/functions.php';
require_admin();

$message = '';

if (isset($_GET['delete'])) {
    $content_id = (int)$_GET['delete'];
    $stmt = $conn->prepare('DELETE FROM wellness_contents WHERE content_id = ?');
    $stmt->bind_param('i', $content_id);
    $stmt->execute();
    redirect('contents.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $content_id = (int)($_POST['content_id'] ?? 0);
    $category = $_POST['category'];
    $title = trim($_POST['title']);
    $body = trim($_POST['body']);
    $admin_id = $_SESSION['admin_id'];

    if ($content_id > 0) {
        $stmt = $conn->prepare('UPDATE wellness_contents SET category = ?, title = ?, body = ? WHERE content_id = ?');
        $stmt->bind_param('sssi', $category, $title, $body, $content_id);
    } else {
        $stmt = $conn->prepare('INSERT INTO wellness_contents (category, title, body, created_by) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('sssi', $category, $title, $body, $admin_id);
    }
    $stmt->execute();
    $message = 'Content saved.';
}

$edit = null;
if (isset($_GET['edit'])) {
    $content_id = (int)$_GET['edit'];
    $stmt = $conn->prepare('SELECT * FROM wellness_contents WHERE content_id = ?');
    $stmt->bind_param('i', $content_id);
    $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
}

$contents = $conn->query('SELECT * FROM wellness_contents ORDER BY created_at DESC')->fetch_all(MYSQLI_ASSOC);
$categories = ['Sleep Tip', 'Stress Management', 'Mood Improvement', 'Lifestyle Recommendation'];

$page_title = 'Manage Content';
require_once 'header.php';
?>
<section class="page-heading">
    <h1>Manage Wellness Content</h1>
    <p>Add, update, or delete educational content shown to users.</p>
</section>
<?php if ($message): ?><div class="alert good"><?php echo e($message); ?></div><?php endif; ?>
<section class="grid two">
    <article class="card">
        <h2><?php echo $edit ? 'Update Content' : 'Add Content'; ?></h2>
        <form method="post">
            <input type="hidden" name="content_id" value="<?php echo e($edit['content_id'] ?? 0); ?>">
            <label>Category
                <select name="category">
                    <?php foreach ($categories as $category): ?>
                        <option <?php echo ($edit['category'] ?? '') === $category ? 'selected' : ''; ?>><?php echo e($category); ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Title <input name="title" value="<?php echo e($edit['title'] ?? ''); ?>" required></label>
            <label>Body <textarea name="body" required><?php echo e($edit['body'] ?? ''); ?></textarea></label>
            <button type="submit">Save Content</button>
        </form>
    </article>
    <article class="card">
        <h2>Content List</h2>
        <?php foreach ($contents as $content): ?>
            <div class="list-item">
                <span class="badge"><?php echo e($content['category']); ?></span>
                <strong><?php echo e($content['title']); ?></strong>
                <p><?php echo e($content['body']); ?></p>
                <a href="?edit=<?php echo e($content['content_id']); ?>">Edit</a>
                <a class="danger-link" href="?delete=<?php echo e($content['content_id']); ?>" onclick="return confirm('Delete this content?')">Delete</a>
            </div>
        <?php endforeach; ?>
    </article>
</section>
<?php require_once 'footer.php'; ?>
