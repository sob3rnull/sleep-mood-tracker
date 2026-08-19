CREATE DATABASE IF NOT EXISTS sleep_mood_tracker;
USE sleep_mood_tracker;

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(80) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE wellness_profiles (
    profile_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    target_sleep_hours DECIMAL(3,1) NOT NULL DEFAULT 7.5,
    usual_bedtime TIME DEFAULT NULL,
    usual_wakeup TIME DEFAULT NULL,
    main_concern VARCHAR(80) DEFAULT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE sleep_mood_records (
    record_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    record_date DATE NOT NULL,
    bedtime TIME NOT NULL,
    wakeup_time TIME NOT NULL,
    sleep_hours DECIMAL(4,1) NOT NULL,
    sleep_quality ENUM('Excellent', 'Good', 'Fair', 'Poor') NOT NULL,
    mood_level TINYINT NOT NULL,
    stress_level TINYINT NOT NULL,
    energy_level TINYINT NOT NULL,
    notes TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_user_record_date (user_id, record_date),
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE lifestyle_factors (
    factor_id INT AUTO_INCREMENT PRIMARY KEY,
    factor_name VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE record_factors (
    record_id INT NOT NULL,
    factor_id INT NOT NULL,
    PRIMARY KEY (record_id, factor_id),
    FOREIGN KEY (record_id) REFERENCES sleep_mood_records(record_id) ON DELETE CASCADE,
    FOREIGN KEY (factor_id) REFERENCES lifestyle_factors(factor_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE wellness_contents (
    content_id INT AUTO_INCREMENT PRIMARY KEY,
    category ENUM('Sleep Tip', 'Stress Management', 'Mood Improvement', 'Lifestyle Recommendation') NOT NULL,
    title VARCHAR(180) NOT NULL,
    body TEXT NOT NULL,
    created_by INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(user_id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO lifestyle_factors (factor_name) VALUES
('Screen time'),
('Caffeine'),
('Exercise'),
('Stress'),
('Workload'),
('Illness'),
('Noise'),
('Late meal')
ON DUPLICATE KEY UPDATE factor_name = VALUES(factor_name);

INSERT INTO users (username, email, password, role) VALUES
('Admin', 'admin@sleepmood.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi', 'admin')
ON DUPLICATE KEY UPDATE email = email;

INSERT INTO wellness_contents (category, title, body) VALUES
('Sleep Tip', 'Keep a consistent bedtime', 'Sleeping and waking at similar times helps the body maintain a healthy sleep rhythm.'),
('Stress Management', 'Use a short breathing break', 'A five-minute breathing exercise before bed can reduce stress and support better sleep.'),
('Mood Improvement', 'Get morning light', 'Morning daylight can support energy, attention, and mood during the day.');
