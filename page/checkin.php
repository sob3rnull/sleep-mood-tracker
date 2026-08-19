<?php
require_once '../database/db_connect.php';
require_once '../includes/functions.php';
require_user();

$user_id = current_user_id();
$factors = get_factor_list($conn);
$message = '';
$errors = [];
$edit_record_id = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$editing_record = null;
$selected_factor_ids = [];

if ($edit_record_id > 0) {
    $editing_record = get_record_by_id($conn, $user_id, $edit_record_id);
    if ($editing_record) {
        $selected_factor_ids = get_record_factor_ids($conn, $edit_record_id);
    } else {
        $errors[] = 'Record not found.';
        $edit_record_id = 0;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selected_factors = $_POST['factors'] ?? [];
    $data = [
        'record_id' => (int)($_POST['record_id'] ?? 0),
        'record_date' => $_POST['record_date'] ?? '',
        'bedtime' => $_POST['bedtime'] ?? '',
        'wakeup_time' => $_POST['wakeup_time'] ?? '',
        'sleep_quality' => $_POST['sleep_quality'] ?? '',
        'mood_level' => $_POST['mood_level'] ?? '',
        'stress_level' => $_POST['stress_level'] ?? '',
        'energy_level' => $_POST['energy_level'] ?? '',
        'notes' => trim($_POST['notes'] ?? '')
    ];

    $result = save_sleep_mood_record($conn, $user_id, $data, $selected_factors);
    $selected_factor_ids = normalize_factor_ids($selected_factors);
    if ($selected_factor_ids === false) {
        $selected_factor_ids = [];
    }

    if ($result['success']) {
        $message = "Daily record saved. Sleep duration calculated as {$result['hours']} hours.";
        $edit_record_id = $data['record_id'] > 0 ? $data['record_id'] : 0;
        if ($edit_record_id > 0) {
            $editing_record = get_record_by_id($conn, $user_id, $edit_record_id);
            $selected_factor_ids = get_record_factor_ids($conn, $edit_record_id);
        } else {
            $editing_record = null;
            $selected_factor_ids = [];
        }
    } else {
        $errors = array_merge($errors, $result['errors']);
        $editing_record = $data;
        $edit_record_id = (int)$data['record_id'];
    }
}

$form_record_id = $edit_record_id;
$form_date = $editing_record['record_date'] ?? date('Y-m-d');
$form_bedtime = isset($editing_record['bedtime']) ? substr($editing_record['bedtime'], 0, 5) : '23:00';
$form_wakeup = isset($editing_record['wakeup_time']) ? substr($editing_record['wakeup_time'], 0, 5) : '06:30';
$form_quality = $editing_record['sleep_quality'] ?? 'Good';
$form_mood = $editing_record['mood_level'] ?? 5;
$form_stress = $editing_record['stress_level'] ?? 1;
$form_energy = $editing_record['energy_level'] ?? 5;
$form_notes = $editing_record['notes'] ?? '';
$heading = $form_record_id > 0 ? 'Edit Sleep & Mood Record' : 'Daily Sleep & Mood Check-In';
$submit_label = $form_record_id > 0 ? 'Update Record' : 'Save Record';

$page_title = $form_record_id > 0 ? 'Edit Record' : 'Daily Check-In';
require_once '../includes/header.php';
?>
<section class="page-heading">
    <h1><?php echo e($heading); ?></h1>
    <p>Record the user's sleep, mood, stress, energy, lifestyle factors, and notes.</p>
</section>
<?php if ($message): ?><div class="alert good"><?php echo e($message); ?></div><?php endif; ?>
<?php foreach ($errors as $error): ?><div class="alert danger"><?php echo e($error); ?></div><?php endforeach; ?>
<section class="card">
    <form method="post">
        <input type="hidden" name="record_id" value="<?php echo e($form_record_id); ?>">
        <div class="form-grid">
            <label>Date <input type="date" name="record_date" value="<?php echo e($form_date); ?>" required></label>
            <label>Bedtime <input type="time" name="bedtime" value="<?php echo e($form_bedtime); ?>" required></label>
            <label>Wake-up time <input type="time" name="wakeup_time" value="<?php echo e($form_wakeup); ?>" required></label>
            <label>Sleep quality
                <select name="sleep_quality">
                    <?php foreach (['Excellent', 'Good', 'Fair', 'Poor'] as $quality): ?>
                        <option value="<?php echo e($quality); ?>" <?php if ($form_quality === $quality): ?>selected<?php endif; ?>><?php echo e($quality); ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Mood level
                <select name="mood_level">
                    <?php for ($i = 5; $i >= 1; $i--): ?><option value="<?php echo e($i); ?>" <?php if ((int)$form_mood === $i): ?>selected<?php endif; ?>><?php echo e($i); ?>/5</option><?php endfor; ?>
                </select>
            </label>
            <label>Stress level
                <select name="stress_level">
                    <?php for ($i = 1; $i <= 5; $i++): ?><option value="<?php echo e($i); ?>" <?php if ((int)$form_stress === $i): ?>selected<?php endif; ?>><?php echo e($i); ?>/5</option><?php endfor; ?>
                </select>
            </label>
            <label>Energy level
                <select name="energy_level">
                    <?php for ($i = 5; $i >= 1; $i--): ?><option value="<?php echo e($i); ?>" <?php if ((int)$form_energy === $i): ?>selected<?php endif; ?>><?php echo e($i); ?>/5</option><?php endfor; ?>
                </select>
            </label>
        </div>
        <fieldset>
            <legend>Affecting factors</legend>
            <div class="choice-grid">
                <?php foreach ($factors as $factor): ?>
                    <label><input type="checkbox" name="factors[]" value="<?php echo e($factor['factor_id']); ?>" <?php if (in_array((int)$factor['factor_id'], $selected_factor_ids, true)): ?>checked<?php endif; ?>> <?php echo e($factor['factor_name']); ?></label>
                <?php endforeach; ?>
            </div>
        </fieldset>
        <label>Notes <textarea name="notes" placeholder="Example: Used phone late, assignment stress, woke up tired."><?php echo e($form_notes); ?></textarea></label>
        <button type="submit"><?php echo e($submit_label); ?></button>
    </form>
</section>
<?php require_once '../includes/footer.php'; ?>
