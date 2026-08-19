<?php
require_once '../database/db_connect.php';
require_once '../includes/functions.php';
require_user();

$user_id = current_user_id();
$profile = get_user_profile($conn, $user_id);
$records = get_recent_records($conn, $user_id, 7);
foreach ($records as &$record) {
    $record['factors'] = get_record_factors($conn, $record['record_id']);
}
unset($record);
$summary = analyze_records($records, $profile);

$page_title = 'Dashboard';
require_once '../includes/header.php';
?>
<section class="hero">
    <div>
        <p class="eyebrow">Personal Wellbeing Monitoring System</p>
        <h1>Welcome, <?php echo e($_SESSION['username']); ?></h1>
        <p>The system analyzes your sleep, mood, stress, energy, and lifestyle factors to show useful wellbeing patterns.</p>
        <a class="button" href="checkin.php">Add Daily Check-In</a>
    </div>
</section>

<section class="stats-grid">
    <article class="stat"><span>Average sleep</span><strong><?php echo e($summary['avg_sleep']); ?>h</strong></article>
    <article class="stat"><span>Average mood</span><strong><?php echo e($summary['avg_mood']); ?>/5</strong></article>
    <article class="stat"><span>High stress days</span><strong><?php echo e($summary['high_stress_days']); ?></strong></article>
    <article class="stat"><span>Common factor</span><strong><?php echo e($summary['common_factor']); ?></strong></article>
</section>

<section class="grid two">
    <article class="card">
        <h2>Personalized Feedback</h2>
        <?php foreach ($summary['recommendations'] as $item): ?>
            <div class="alert <?php echo e($item['type']); ?>">
                <strong><?php echo e($item['title']); ?></strong>
                <p><?php echo e($item['text']); ?></p>
            </div>
        <?php endforeach; ?>
    </article>

    <article class="card">
        <h2>Sleep Trend</h2>
        <div class="bar-list">
            <?php foreach (array_reverse($records) as $record): ?>
                <?php $width = min(100, ((float)$record['sleep_hours'] / 10) * 100); ?>
                <div class="bar-row">
                    <span><?php echo e(date('M d', strtotime($record['record_date']))); ?></span>
                    <div class="bar-track"><div class="bar" style="width: <?php echo e($width); ?>%"></div></div>
                    <strong><?php echo e($record['sleep_hours']); ?>h</strong>
                </div>
            <?php endforeach; ?>
            <?php if (!$records): ?><p class="muted">No sleep records yet.</p><?php endif; ?>
        </div>
    </article>
</section>

<section class="card">
    <h2>Today’s System Flow</h2>
    <div class="flow-grid">
        <div><span>1</span><strong>Input</strong><p>User enters daily sleep and mood data.</p></div>
        <div><span>2</span><strong>Processing</strong><p>System compares data with goals and detects patterns.</p></div>
        <div><span>3</span><strong>Output</strong><p>Dashboard, calendar, report, and recommendations are shown.</p></div>
        <div><span>4</span><strong>Admin</strong><p>Admin manages wellness content and general categories.</p></div>
    </div>
</section>
<?php require_once '../includes/footer.php'; ?>
