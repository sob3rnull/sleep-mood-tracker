<?php
require_once '../database/db_connect.php';
require_once '../includes/functions.php';
require_user();

$user_id = current_user_id();
$message = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $record_id = (int)($_POST['record_id'] ?? 0);
    if (delete_sleep_mood_record($conn, $user_id, $record_id)) {
        $message = 'Record deleted.';
    } else {
        $errors[] = 'Record could not be deleted.';
    }
}

$records = get_recent_records($conn, $user_id, 60);
$records = attach_record_factors($conn, $records);
$profile = get_user_profile($conn, $user_id);
$target = (float)$profile['target_sleep_hours'];

$page_title = 'History';
require_once '../includes/header.php';
?>
<section class="page-heading">
    <h1>Calendar & History View</h1>
    <p>Days are marked based on sleep target, stress level, and mood level.</p>
</section>
<?php if ($message): ?><div class="alert good"><?php echo e($message); ?></div><?php endif; ?>
<?php foreach ($errors as $error): ?><div class="alert danger"><?php echo e($error); ?></div><?php endforeach; ?>

<section class="card">
    <h2>Recent Calendar Status</h2>
    <div class="calendar-grid">
        <?php foreach (array_reverse(array_slice($records, 0, 14)) as $record): ?>
            <div class="day-card">
                <strong><?php echo e(date('M d', strtotime($record['record_date']))); ?></strong>
                <span><?php echo e($record['sleep_hours']); ?>h sleep</span>
                <div class="badges">
                    <?php if ((float)$record['sleep_hours'] >= $target && (int)$record['mood_level'] >= 4 && (int)$record['stress_level'] <= 2): ?>
                        <span class="badge good">Good wellbeing</span>
                    <?php endif; ?>
                    <?php if ((float)$record['sleep_hours'] < $target): ?><span class="badge warn">Below target</span><?php endif; ?>
                    <?php if ((int)$record['stress_level'] >= 4): ?><span class="badge bad">High stress</span><?php endif; ?>
                    <?php if ((int)$record['mood_level'] <= 2): ?><span class="badge bad">Low mood</span><?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if (!$records): ?><p class="muted">No records yet.</p><?php endif; ?>
    </div>
</section>

<section class="card">
    <h2>Tracking History</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Sleep</th>
                    <th>Quality</th>
                    <th>Mood</th>
                    <th>Stress</th>
                    <th>Energy</th>
                    <th>Factors</th>
                    <th>Notes</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($records as $record): ?>
                    <tr>
                        <td><?php echo e($record['record_date']); ?></td>
                        <td><?php echo e($record['sleep_hours']); ?>h<br><span class="muted"><?php echo e(substr($record['bedtime'], 0, 5)); ?> - <?php echo e(substr($record['wakeup_time'], 0, 5)); ?></span></td>
                        <td><?php echo e($record['sleep_quality']); ?></td>
                        <td><?php echo e($record['mood_level']); ?>/5</td>
                        <td><?php echo e($record['stress_level']); ?>/5</td>
                        <td><?php echo e($record['energy_level']); ?>/5</td>
                        <td><?php echo e(implode(', ', $record['factors'])); ?></td>
                        <td><?php echo e($record['notes']); ?></td>
                        <td>
                            <div class="action-row">
                                <a class="button small" href="checkin.php?edit=<?php echo e($record['record_id']); ?>">Edit</a>
                                <form method="post" class="inline-form" onsubmit="return confirm('Delete this record?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="record_id" value="<?php echo e($record['record_id']); ?>">
                                    <button type="submit" class="button danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$records): ?>
                    <tr><td colspan="9" class="muted">No records yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once '../includes/footer.php'; ?>
