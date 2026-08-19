<?php
require_once '../database/db_connect.php';
require_once '../includes/functions.php';
require_user();

$user_id = current_user_id();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $target = (float)($_POST['target_sleep_hours'] ?? 7.5);
    $bedtime = $_POST['usual_bedtime'] ?? null;
    $wakeup = $_POST['usual_wakeup'] ?? null;
    $concern = trim($_POST['main_concern'] ?? '');

    $stmt = $conn->prepare(
        'INSERT INTO wellness_profiles (user_id, target_sleep_hours, usual_bedtime, usual_wakeup, main_concern)
         VALUES (?, ?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE target_sleep_hours = VALUES(target_sleep_hours),
         usual_bedtime = VALUES(usual_bedtime), usual_wakeup = VALUES(usual_wakeup),
         main_concern = VALUES(main_concern)'
    );
    $stmt->bind_param('idsss', $user_id, $target, $bedtime, $wakeup, $concern);
    $stmt->execute();
    $message = 'Profile goals saved.';
}

$profile = get_user_profile($conn, $user_id);
$page_title = 'Wellness Profile';
require_once '../includes/header.php';
?>
<section class="page-heading">
    <h1>Profile & Wellness Goals</h1>
    <p>Set a target so the system can compare your real sleep pattern with your personal goal.</p>
</section>
<?php if ($message): ?><div class="alert good"><?php echo e($message); ?></div><?php endif; ?>
<section class="card">
    <form method="post">
        <div class="form-grid">
            <label>Target sleep hours
                <input type="number" name="target_sleep_hours" min="4" max="12" step="0.5" value="<?php echo e($profile['target_sleep_hours']); ?>" required>
            </label>
            <label>Usual bedtime
                <input type="time" name="usual_bedtime" value="<?php echo e(substr($profile['usual_bedtime'], 0, 5)); ?>" required>
            </label>
            <label>Usual wake-up time
                <input type="time" name="usual_wakeup" value="<?php echo e(substr($profile['usual_wakeup'], 0, 5)); ?>" required>
            </label>
            <label>Main concern
                <select name="main_concern">
                    <?php foreach (['Stress', 'Tiredness', 'Poor sleep', 'Low mood', 'Study or work pressure'] as $concern): ?>
                        <option <?php echo $profile['main_concern'] === $concern ? 'selected' : ''; ?>><?php echo e($concern); ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </div>
        <button type="submit">Save Goals</button>
    </form>
</section>
<?php require_once '../includes/footer.php'; ?>
