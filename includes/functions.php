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

function valid_record_date($date) {
    $parsed = DateTime::createFromFormat('Y-m-d', $date);
    return $parsed && $parsed->format('Y-m-d') === $date;
}

function valid_time_string($time) {
    $parsed = DateTime::createFromFormat('H:i', $time);
    if ($parsed && $parsed->format('H:i') === $time) {
        return true;
    }

    $parsed = DateTime::createFromFormat('H:i:s', $time);
    return $parsed && $parsed->format('H:i:s') === $time;
}

function valid_rating($value) {
    return filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 5]]) !== false;
}

function normalize_factor_ids($factor_ids) {
    if (!is_array($factor_ids)) {
        return [];
    }

    $clean = [];
    foreach ($factor_ids as $factor_id) {
        if (filter_var($factor_id, FILTER_VALIDATE_INT) === false) {
            return false;
        }
        $clean[] = (int)$factor_id;
    }

    return array_values(array_unique($clean));
}

function factor_ids_exist($conn, $factor_ids) {
    foreach ($factor_ids as $factor_id) {
        $stmt = $conn->prepare('SELECT factor_id FROM lifestyle_factors WHERE factor_id = ?');
        $stmt->bind_param('i', $factor_id);
        $stmt->execute();
        if (!$stmt->get_result()->fetch_assoc()) {
            return false;
        }
    }

    return true;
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

function get_records_for_days($conn, $user_id, $days) {
    $days = max(1, (int)$days);
    $interval_days = $days - 1;
    $stmt = $conn->prepare(
        "SELECT r.*
         FROM sleep_mood_records r
         WHERE r.user_id = ?
           AND r.record_date BETWEEN DATE_SUB(CURDATE(), INTERVAL $interval_days DAY) AND CURDATE()
         ORDER BY r.record_date DESC"
    );
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function get_record_by_id($conn, $user_id, $record_id) {
    $stmt = $conn->prepare('SELECT * FROM sleep_mood_records WHERE user_id = ? AND record_id = ?');
    $stmt->bind_param('ii', $user_id, $record_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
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

function get_record_factor_ids($conn, $record_id) {
    $stmt = $conn->prepare('SELECT factor_id FROM record_factors WHERE record_id = ? ORDER BY factor_id');
    $stmt->bind_param('i', $record_id);
    $stmt->execute();
    return array_map('intval', array_column($stmt->get_result()->fetch_all(MYSQLI_ASSOC), 'factor_id'));
}

function attach_record_factors($conn, $records) {
    foreach ($records as &$record) {
        $record['factors'] = get_record_factors($conn, $record['record_id']);
    }
    unset($record);

    return $records;
}

function get_factor_list($conn) {
    $result = $conn->query('SELECT * FROM lifestyle_factors ORDER BY factor_name');
    return $result->fetch_all(MYSQLI_ASSOC);
}

function validate_sleep_mood_record($conn, $data, $factor_ids) {
    $errors = [];
    $quality_options = ['Excellent', 'Good', 'Fair', 'Poor'];

    if (!valid_record_date($data['record_date'] ?? '')) {
        $errors[] = 'Date must be valid.';
    }
    if (!valid_time_string($data['bedtime'] ?? '')) {
        $errors[] = 'Bedtime must be valid.';
    }
    if (!valid_time_string($data['wakeup_time'] ?? '')) {
        $errors[] = 'Wake-up time must be valid.';
    }
    if (!in_array($data['sleep_quality'] ?? '', $quality_options, true)) {
        $errors[] = 'Sleep quality must be valid.';
    }
    foreach (['mood_level', 'stress_level', 'energy_level'] as $field) {
        if (!valid_rating($data[$field] ?? null)) {
            $errors[] = ucfirst(str_replace('_', ' ', $field)) . ' must be from 1 to 5.';
        }
    }
    if ($factor_ids === false || !factor_ids_exist($conn, $factor_ids)) {
        $errors[] = 'Selected factors must be valid.';
    }

    return $errors;
}

function save_sleep_mood_record($conn, $user_id, $data, $factor_ids) {
    $factor_ids = normalize_factor_ids($factor_ids);
    $errors = validate_sleep_mood_record($conn, $data, $factor_ids);
    if ($errors) {
        return ['success' => false, 'errors' => $errors, 'record_id' => null, 'hours' => 0];
    }

    $record_id = isset($data['record_id']) ? (int)$data['record_id'] : 0;
    $date = $data['record_date'];
    $bedtime = $data['bedtime'];
    $wakeup = $data['wakeup_time'];
    $hours = sleep_hours($bedtime, $wakeup);
    $quality = $data['sleep_quality'];
    $mood = (int)$data['mood_level'];
    $stress = (int)$data['stress_level'];
    $energy = (int)$data['energy_level'];
    $notes = trim($data['notes'] ?? '');

    if ($record_id > 0 && !get_record_by_id($conn, $user_id, $record_id)) {
        return ['success' => false, 'errors' => ['Record not found.'], 'record_id' => null, 'hours' => $hours];
    }

    $conn->begin_transaction();
    try {
        if ($record_id > 0) {
            $stmt = $conn->prepare(
                'UPDATE sleep_mood_records
                 SET record_date = ?, bedtime = ?, wakeup_time = ?, sleep_hours = ?, sleep_quality = ?,
                     mood_level = ?, stress_level = ?, energy_level = ?, notes = ?
                 WHERE user_id = ? AND record_id = ?'
            );
            $stmt->bind_param('sssdsiiisii', $date, $bedtime, $wakeup, $hours, $quality, $mood, $stress, $energy, $notes, $user_id, $record_id);
            if (!$stmt->execute()) {
                throw new Exception($stmt->error);
            }
        } else {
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
            if (!$stmt->execute()) {
                throw new Exception($stmt->error);
            }

            $record_id = (int)$conn->insert_id;
            if ($record_id === 0) {
                $lookup = $conn->prepare('SELECT record_id FROM sleep_mood_records WHERE user_id = ? AND record_date = ?');
                $lookup->bind_param('is', $user_id, $date);
                $lookup->execute();
                $record_id = (int)$lookup->get_result()->fetch_assoc()['record_id'];
            }
        }

        $delete = $conn->prepare('DELETE FROM record_factors WHERE record_id = ?');
        $delete->bind_param('i', $record_id);
        if (!$delete->execute()) {
            throw new Exception($delete->error);
        }

        foreach ($factor_ids as $factor_id) {
            $insert = $conn->prepare('INSERT INTO record_factors (record_id, factor_id) VALUES (?, ?)');
            $insert->bind_param('ii', $record_id, $factor_id);
            if (!$insert->execute()) {
                throw new Exception($insert->error);
            }
        }

        $conn->commit();
        return ['success' => true, 'errors' => [], 'record_id' => $record_id, 'hours' => $hours];
    } catch (Exception $exception) {
        $conn->rollback();
        $message = 'Record could not be saved.';
        if (stripos($exception->getMessage(), 'Duplicate') !== false) {
            $message = 'Another record already uses that date.';
        }
        return ['success' => false, 'errors' => [$message], 'record_id' => null, 'hours' => $hours];
    }
}

function delete_sleep_mood_record($conn, $user_id, $record_id) {
    $record_id = (int)$record_id;
    if ($record_id <= 0 || !get_record_by_id($conn, $user_id, $record_id)) {
        return false;
    }

    $stmt = $conn->prepare('DELETE FROM sleep_mood_records WHERE user_id = ? AND record_id = ?');
    $stmt->bind_param('ii', $user_id, $record_id);
    return $stmt->execute() && $stmt->affected_rows === 1;
}

function analyze_records($records, $profile) {
    $target = (float)$profile['target_sleep_hours'];
    $count = count($records);
    $summary = [
        'total_records' => $count,
        'avg_sleep' => 0,
        'avg_mood' => 0,
        'avg_stress' => 0,
        'avg_energy' => 0,
        'high_stress_days' => 0,
        'below_target_days' => 0,
        'sleep_goal_met_days' => 0,
        'sleep_goal_success_rate' => 0,
        'common_factor' => '-',
        'best_sleep_day' => '-',
        'worst_sleep_day' => '-',
        'pattern_counts' => [
            'low_mood_short_sleep_count' => 0,
            'screen_poor_sleep_count' => 0,
            'exercise_good_sleep_count' => 0,
            'stress_low_energy_count' => 0
        ],
        'recommendations' => []
    ];

    if ($count === 0) {
        $summary['recommendations'][] = ['type' => 'warning', 'title' => 'No records yet', 'text' => 'Add daily sleep and mood records so the system can analyze your wellbeing pattern.'];
        return $summary;
    }

    $total_sleep = 0;
    $total_mood = 0;
    $total_stress = 0;
    $total_energy = 0;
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
        $total_stress += $stress;
        $total_energy += $energy;

        if ($stress >= 4) {
            $summary['high_stress_days']++;
        }
        if ($hours < $target) {
            $summary['below_target_days']++;
        }
        if ($hours >= $target) {
            $summary['sleep_goal_met_days']++;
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
    $summary['avg_stress'] = round($total_stress / $count, 1);
    $summary['avg_energy'] = round($total_energy / $count, 1);
    $summary['sleep_goal_success_rate'] = round(($summary['sleep_goal_met_days'] / $count) * 100);
    $summary['common_factor'] = array_key_first($factor_counts) ?: '-';
    $summary['best_sleep_day'] = $best['record_date'] . ' (' . $best['sleep_hours'] . 'h)';
    $summary['worst_sleep_day'] = $worst['record_date'] . ' (' . $worst['sleep_hours'] . 'h)';
    $summary['pattern_counts'] = [
        'low_mood_short_sleep_count' => $low_mood_short_sleep,
        'screen_poor_sleep_count' => $screen_poor_sleep,
        'exercise_good_sleep_count' => $exercise_good_sleep,
        'stress_low_energy_count' => $stress_low_energy
    ];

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

function analyze_records_window($records, $profile) {
    return analyze_records($records, $profile);
}
?>
