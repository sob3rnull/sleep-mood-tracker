<?php
require_once '../database/db_connect.php';
require_once '../includes/functions.php';
require_user();

$user_id = current_user_id();
$profile = get_user_profile($conn, $user_id);
$windows = [7, 30, 90];
$window_data = [];

foreach ($windows as $days) {
    $window_records = attach_record_factors($conn, get_records_for_days($conn, $user_id, $days));
    $window_data[$days] = [
        'records' => $window_records,
        'summary' => analyze_records_window($window_records, $profile)
    ];
}

$records = $window_data[30]['records'];
$summary = $window_data[30]['summary'];
$chronological_records = array_reverse($records);
$target = (float)$profile['target_sleep_hours'];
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
    <h1>Sleep & Mood Analytics Report</h1>
    <p>The report compares recent 7, 30, and 90-day windows using recorded days only.</p>
</section>
<section class="stats-grid">
    <article class="stat"><span>Average sleep</span><strong><?php echo e($summary['avg_sleep']); ?>h</strong></article>
    <article class="stat"><span>Average mood</span><strong><?php echo e($summary['avg_mood']); ?>/5</strong></article>
    <article class="stat"><span>Sleep goal success</span><strong><?php echo e($summary['sleep_goal_success_rate']); ?>%</strong></article>
    <article class="stat"><span>Records analyzed</span><strong><?php echo e($summary['total_records']); ?></strong></article>
</section>

<section class="card">
    <h2>7 / 30 / 90-Day Analytics</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Window</th>
                    <th>Records</th>
                    <th>Avg sleep</th>
                    <th>Avg mood</th>
                    <th>Avg stress</th>
                    <th>Avg energy</th>
                    <th>High-stress days</th>
                    <th>Below-target days</th>
                    <th>Goal success</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($window_data as $days => $data): ?>
                    <?php $item = $data['summary']; ?>
                    <tr>
                        <td><?php echo e($days); ?> days</td>
                        <td><?php echo e($item['total_records']); ?></td>
                        <?php if ($item['total_records'] > 0): ?>
                            <td><?php echo e($item['avg_sleep']); ?>h</td>
                            <td><?php echo e($item['avg_mood']); ?>/5</td>
                            <td><?php echo e($item['avg_stress']); ?>/5</td>
                            <td><?php echo e($item['avg_energy']); ?>/5</td>
                            <td><?php echo e($item['high_stress_days']); ?></td>
                            <td><?php echo e($item['below_target_days']); ?></td>
                            <td><?php echo e($item['sleep_goal_success_rate']); ?>%</td>
                        <?php else: ?>
                            <td colspan="7" class="muted">No records</td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="grid two">
    <article class="card">
        <h2>30-Day Sleep Goal Progress</h2>
        <p class="muted">Target: <?php echo e($target); ?> hours. <?php echo e($summary['sleep_goal_met_days']); ?> of <?php echo e($summary['total_records']); ?> recorded days met the target.</p>
        <div class="progress-track"><div class="progress-bar" style="width: <?php echo e($summary['sleep_goal_success_rate']); ?>%"></div></div>
    </article>

    <article class="card">
        <h2>Best & Worst Sleep Days</h2>
        <p><strong>Best:</strong> <?php echo e($summary['best_sleep_day']); ?></p>
        <p><strong>Worst:</strong> <?php echo e($summary['worst_sleep_day']); ?></p>
    </article>
</section>

<section class="card">
    <h2>30-Day Mood, Stress & Energy Trends</h2>
    <div class="legend">
        <span><i class="mood-key"></i>Mood</span>
        <span><i class="stress-key"></i>Stress</span>
        <span><i class="energy-key"></i>Energy</span>
    </div>
    <div class="metric-bars">
        <?php foreach ($chronological_records as $record): ?>
            <div class="metric-day">
                <span><?php echo e(date('M d', strtotime($record['record_date']))); ?></span>
                <div class="metric-track"><div class="metric mood" style="width: <?php echo e(((int)$record['mood_level'] / 5) * 100); ?>%"></div></div>
                <div class="metric-track"><div class="metric stress" style="width: <?php echo e(((int)$record['stress_level'] / 5) * 100); ?>%"></div></div>
                <div class="metric-track"><div class="metric energy" style="width: <?php echo e(((int)$record['energy_level'] / 5) * 100); ?>%"></div></div>
            </div>
        <?php endforeach; ?>
        <?php if (!$records): ?><p class="muted">No mood, stress, or energy records in this window.</p><?php endif; ?>
    </div>
</section>

<section class="card">
    <h2>Pattern Statistics</h2>
    <div class="content-grid">
        <div class="list-item">
            <strong>Short sleep + low mood</strong>
            <p><?php echo e($summary['pattern_counts']['low_mood_short_sleep_count']); ?> of <?php echo e($summary['total_records']); ?> records.</p>
        </div>
        <div class="list-item">
            <strong>Screen time + poor/fair sleep</strong>
            <p><?php echo e($summary['pattern_counts']['screen_poor_sleep_count']); ?> of <?php echo e($summary['total_records']); ?> records.</p>
        </div>
        <div class="list-item">
            <strong>Exercise + good/excellent sleep</strong>
            <p><?php echo e($summary['pattern_counts']['exercise_good_sleep_count']); ?> of <?php echo e($summary['total_records']); ?> records.</p>
        </div>
        <div class="list-item">
            <strong>High stress + low energy</strong>
            <p><?php echo e($summary['pattern_counts']['stress_low_energy_count']); ?> of <?php echo e($summary['total_records']); ?> records.</p>
        </div>
    </div>
    <p class="muted">These patterns appear in your records. They are useful signals, not proof that one habit causes another outcome.</p>
</section>

<section class="card">
    <h2>System Finding</h2>
    <p><strong>Most common affecting factor:</strong> <?php echo e($summary['common_factor']); ?></p>
    <p><strong>Suggested improvement area:</strong> <?php echo e($suggestion); ?></p>
    <p><strong>Business information value:</strong> The system changes raw daily records into useful wellbeing information for better personal decision-making.</p>
</section>
<?php require_once '../includes/footer.php'; ?>
