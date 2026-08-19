<?php
require_once '../database/db_connect.php';
require_once '../includes/functions.php';
require_user();

$user_id = current_user_id();
$factors = get_factor_list($conn);
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = $_POST['record_date'];
    $bedtime = $_POST['bedtime'];
    $wakeup = $_POST['wakeup_time'];
    $hours = sleep_hours($bedtime, $wakeup);
    $quality = $_POST['sleep_quality'];
    $mood = (int)$_POST['mood_level'];
    $stress = (int)$_POST['stress_level'];
    $energy = (int)$_POST['energy_level'];
    $notes = trim($_POST['notes'] ?? '');
    $selected_factors = $_POST['factors'] ?? [];

    $stmt = $conn->prepare(
        'INSERT INTO sleep_mood_records
         (user_id, record_date, bedtime, wakeup_time, sleep_hours, sleep_quality, mood_level, stress_level, energy_level, notes)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE bedtime = VALUES(bedtime), wakeup_time = VALUES(wakeup_time),
         sleep_hours = VALUES(sleep_hours), sleep_quality = VALUES(sleep_quality),
         mood_level = VALUES(mood_level), stress_level = VALUES(stress_level),
         energy_level = VALUES(energy_level), notes = VALUES(notes)'
    );
    $stmt->bind_param('isssdsiiis', $user_id, $date, $bedtime, $wakeup, $hours, $quality, $mood, $stress, $energy, $notes);
    $stmt->execute();

    $record_id = $conn->insert_id;
    if ($record_id === 0) {
        $lookup = $conn->prepare('SELECT record_id FROM sleep_mood_records WHERE user_id = ? AND record_date = ?');
        $lookup->bind_param('is', $user_id, $date);
        $lookup->execute();
        $record_id = (int)$lookup->get_result()->fetch_assoc()['record_id'];
    }

    $delete = $conn->prepare('DELETE FROM record_factors WHERE record_id = ?');
    $delete->bind_param('i', $record_id);
    $delete->execute();

    foreach ($selected_factors as $factor_id) {
        $factor_id = (int)$factor_id;
        $insert = $conn->prepare('INSERT INTO record_factors (record_id, factor_id) VALUES (?, ?)');
        $insert->bind_param('ii', $record_id, $factor_id);
        $insert->execute();
    }

    $message = "Daily record saved. Sleep duration calculated as {$hours} hours.";
}

$page_title = 'Daily Check-In';
require_once '../includes/header.php';
?>
<section class="page-heading">
    <h1>Daily Sleep & Mood Check-In</h1>
    <p>Record the user’s sleep, mood, stress, energy, lifestyle factors, and notes.</p>
</section>
<?php if ($message): ?><div class="alert good"><?php echo e($message); ?></div><?php endif; ?>
<section class="card">
    <form method="post">
        <div class="form-grid">
            <label>Date <input type="date" name="record_date" value="<?php echo date('Y-m-d'); ?>" required></label>
            <label>Bedtime <input type="time" name="bedtime" value="23:00" required></label>
            <label>Wake-up time <input type="time" name="wakeup_time" value="06:30" required></label>
            <label>Sleep quality
                <select name="sleep_quality">
                    <option>Excellent</option>
                    <option>Good</option>
                    <option>Fair</option>
                    <option>Poor</option>
                </select>
            </label>
            <label>Mood level
                <select name="mood_level">
                    <?php for ($i = 5; $i >= 1; $i--): ?><option value="<?php echo $i; ?>"><?php echo $i; ?>/5</option><?php endfor; ?>
                </select>
            </label>
            <label>Stress level
                <select name="stress_level">
                    <?php for ($i = 1; $i <= 5; $i++): ?><option value="<?php echo $i; ?>"><?php echo $i; ?>/5</option><?php endfor; ?>
                </select>
            </label>
            <label>Energy level
                <select name="energy_level">
                    <?php for ($i = 5; $i >= 1; $i--): ?><option value="<?php echo $i; ?>"><?php echo $i; ?>/5</option><?php endfor; ?>
                </select>
            </label>
        </div>
        <fieldset>
            <legend>Affecting factors</legend>
            <div class="choice-grid">
                <?php foreach ($factors as $factor): ?>
                    <label><input type="checkbox" name="factors[]" value="<?php echo e($factor['factor_id']); ?>"> <?php echo e($factor['factor_name']); ?></label>
                <?php endforeach; ?>
            </div>
        </fieldset>
        <label>Notes <textarea name="notes" placeholder="Example: Used phone late, assignment stress, woke up tired."></textarea></label>
        <button type="submit">Save Record</button>
    </form>
</section>
<?php require_once '../includes/footer.php'; ?>
