<?php
require_once '../database/db_connect.php';
require_once '../includes/functions.php';
require_user();

$user_id = current_user_id();
$profile = get_user_profile($conn, $user_id);
$records = get_recent_records($conn, $user_id, 30);
foreach ($records as &$record) {
    $record['factors'] = get_record_factors($conn, $record['record_id']);
}
unset($record);
$summary = analyze_records($records, $profile);
$suggestion = 'Keep a consistent bedtime and wake-up routine.';
if ($summary['common_factor'] === 'Screen time') {
    $suggestion = 'Reduce screen time before bedtime.';
} elseif ($summary['common_factor'] === 'Caffeine') {
    $suggestion = 'Avoid caffeine late in the day.';
} elseif (in_array($summary['common_factor'], ['Stress', 'Workload'], true)) {
    $suggestion = 'Use a short relaxation routine before sleeping.';
}

$page_title = 'Report';
require_once '../includes/header.php';
?>
<section class="page-heading">
    <h1>Weekly / Monthly Report</h1>
    <p>The report summarizes sleep, mood, stress, and the most common lifestyle factor.</p>
</section>
<section class="stats-grid">
    <article class="stat"><span>Average sleep</span><strong><?php echo e($summary['avg_sleep']); ?>h</strong></article>
    <article class="stat"><span>Average mood</span><strong><?php echo e($summary['avg_mood']); ?>/5</strong></article>
    <article class="stat"><span>Best sleep day</span><strong><?php echo e($summary['best_sleep_day']); ?></strong></article>
    <article class="stat"><span>Worst sleep day</span><strong><?php echo e($summary['worst_sleep_day']); ?></strong></article>
</section>
<section class="card">
    <h2>System Finding</h2>
    <p><strong>Most common affecting factor:</strong> <?php echo e($summary['common_factor']); ?></p>
    <p><strong>Suggested improvement area:</strong> <?php echo e($suggestion); ?></p>
    <p><strong>Business information value:</strong> The system changes raw daily records into useful wellbeing information for better personal decision-making.</p>
</section>
<?php require_once '../includes/footer.php'; ?>
