<?php
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirect($path) {
    header("Location: $path");
    exit;
}

function current_user_id() {
    return $_SESSION['user_id'] ?? null;
}

function require_user() {
    if (!isset($_SESSION['user_id'])) {
        redirect('login.php');
    }
}

function require_admin() {
    if (!isset($_SESSION['admin_id'])) {
        redirect('login.php');
    }
}

function sleep_hours($bedtime, $wakeup) {
    $bed = strtotime("2000-01-01 $bedtime");
    $wake = strtotime("2000-01-01 $wakeup");
    if ($wake <= $bed) {
        $wake = strtotime("2000-01-02 $wakeup");
    }
    return round(($wake - $bed) / 3600, 1);
}

function get_user_profile($conn, $user_id) {
    $stmt = $conn->prepare('SELECT * FROM wellness_profiles WHERE user_id = ?');
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $profile = $stmt->get_result()->fetch_assoc();

    if (!$profile) {
        return [
            'target_sleep_hours' => 7.5,
            'usual_bedtime' => '23:00:00',
            'usual_wakeup' => '06:30:00',
            'main_concern' => 'Stress'
        ];
    }

    return $profile;
}

function get_recent_records($conn, $user_id, $limit = 30) {
    $stmt = $conn->prepare(
        'SELECT r.*
         FROM sleep_mood_records r
         WHERE r.user_id = ?
         ORDER BY r.record_date DESC
         LIMIT ?'
    );
    $stmt->bind_param('ii', $user_id, $limit);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function get_record_factors($conn, $record_id) {
    $stmt = $conn->prepare(
        'SELECT f.factor_name
         FROM record_factors rf
         JOIN lifestyle_factors f ON rf.factor_id = f.factor_id
         WHERE rf.record_id = ?
         ORDER BY f.factor_name'
    );
    $stmt->bind_param('i', $record_id);
    $stmt->execute();
    return array_column($stmt->get_result()->fetch_all(MYSQLI_ASSOC), 'factor_name');
}

function get_factor_list($conn) {
    $result = $conn->query('SELECT * FROM lifestyle_factors ORDER BY factor_name');
    return $result->fetch_all(MYSQLI_ASSOC);
}

function analyze_records($records, $profile) {
    $target = (float)$profile['target_sleep_hours'];
    $count = count($records);
    $summary = [
        'avg_sleep' => 0,
        'avg_mood' => 0,
        'high_stress_days' => 0,
        'below_target_days' => 0,
        'common_factor' => '-',
        'best_sleep_day' => '-',
        'worst_sleep_day' => '-',
        'recommendations' => []
    ];

    if ($count === 0) {
        $summary['recommendations'][] = ['type' => 'warning', 'title' => 'No records yet', 'text' => 'Add daily sleep and mood records so the system can analyze your wellbeing pattern.'];
        return $summary;
    }

    $total_sleep = 0;
    $total_mood = 0;
    $factor_counts = [];
    $low_mood_short_sleep = 0;
    $screen_poor_sleep = 0;
    $exercise_good_sleep = 0;
    $stress_low_energy = 0;
    $best = $records[0];
    $worst = $records[0];

    foreach ($records as $record) {
        $hours = (float)$record['sleep_hours'];
        $mood = (int)$record['mood_level'];
        $stress = (int)$record['stress_level'];
        $energy = (int)$record['energy_level'];
        $factors = $record['factors'] ?? [];

        $total_sleep += $hours;
        $total_mood += $mood;

        if ($stress >= 4) {
            $summary['high_stress_days']++;
        }
        if ($hours < $target) {
            $summary['below_target_days']++;
        }
        if ($hours < 6 && $mood <= 3) {
            $low_mood_short_sleep++;
        }
        if (in_array('Screen time', $factors, true) && in_array($record['sleep_quality'], ['Poor', 'Fair'], true)) {
            $screen_poor_sleep++;
        }
        if (in_array('Exercise', $factors, true) && in_array($record['sleep_quality'], ['Good', 'Excellent'], true)) {
            $exercise_good_sleep++;
        }
        if ($stress >= 4 && $energy <= 2) {
            $stress_low_energy++;
        }

        foreach ($factors as $factor) {
            $factor_counts[$factor] = ($factor_counts[$factor] ?? 0) + 1;
        }

        if ($hours > (float)$best['sleep_hours']) {
            $best = $record;
        }
        if ($hours < (float)$worst['sleep_hours']) {
            $worst = $record;
        }
    }

    arsort($factor_counts);
    $summary['avg_sleep'] = round($total_sleep / $count, 1);
    $summary['avg_mood'] = round($total_mood / $count, 1);
    $summary['common_factor'] = array_key_first($factor_counts) ?: '-';
    $summary['best_sleep_day'] = $best['record_date'] . ' (' . $best['sleep_hours'] . 'h)';
    $summary['worst_sleep_day'] = $worst['record_date'] . ' (' . $worst['sleep_hours'] . 'h)';

    if ($summary['below_target_days'] >= 3) {
        $summary['recommendations'][] = ['type' => 'warning', 'title' => 'Sleep target alert', 'text' => 'You slept below your target for several recent days. Try keeping a consistent bedtime.'];
    }
    if ($low_mood_short_sleep >= 2) {
        $summary['recommendations'][] = ['type' => 'danger', 'title' => 'Sleep and mood pattern', 'text' => 'Low mood appears on days with less than 6 hours of sleep. Prioritize longer rest.'];
    }
    if ($screen_poor_sleep >= 2) {
        $summary['recommendations'][] = ['type' => 'warning', 'title' => 'Screen time pattern', 'text' => 'Screen time appears often on poor sleep days. Reduce phone use before bed.'];
    }
    if ($exercise_good_sleep >= 2) {
        $summary['recommendations'][] = ['type' => 'good', 'title' => 'Positive habit', 'text' => 'Exercise is linked with better sleep quality in your recent records.'];
    }
    if ($stress_low_energy >= 2) {
        $summary['recommendations'][] = ['type' => 'danger', 'title' => 'Stress and energy pattern', 'text' => 'High stress is linked with low energy. Try a short relaxation routine before sleep.'];
    }
    if (!$summary['recommendations']) {
        $summary['recommendations'][] = ['type' => 'good', 'title' => 'Stable wellbeing', 'text' => 'Your recent sleep, mood, and stress records look balanced.'];
    }

    return $summary;
}
?>
