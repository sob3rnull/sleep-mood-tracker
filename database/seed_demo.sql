-- Demo seed data: run AFTER database/db.sql
-- Creates a demo user with 21 days of realistic records so the
-- dashboard, history, and report pages have data to show immediately.
USE sleep_mood_tracker;

INSERT INTO users (username, email, password, role) VALUES
('Demo User', 'demo@sleepmood.local', '$2b$10$2ZsfZrNZmpYy.I4h7FyuK.dKK51ICEiDmsKq21zMC..d6Q7G9HMxm', 'user')
ON DUPLICATE KEY UPDATE email = email;

SET @demo_user_id = (SELECT user_id FROM users WHERE email = 'demo@sleepmood.local');

INSERT INTO wellness_profiles (user_id, target_sleep_hours, usual_bedtime, usual_wakeup, main_concern)
VALUES (@demo_user_id, 7.5, '23:00:00', '06:30:00', 'Stress')
ON DUPLICATE KEY UPDATE target_sleep_hours = VALUES(target_sleep_hours);

DELETE FROM sleep_mood_records WHERE user_id = @demo_user_id;

INSERT INTO sleep_mood_records (user_id, record_date, bedtime, wakeup_time, sleep_hours, sleep_quality, mood_level, stress_level, energy_level, notes) VALUES (@demo_user_id, DATE_SUB(CURDATE(), INTERVAL 0 DAY), '01:10:00', '07:22:00', 6.2, 'Fair', 3, 4, 2, 'Scrolled phone late, assignment due tomorrow.');
INSERT INTO record_factors (record_id, factor_id) SELECT LAST_INSERT_ID(), factor_id FROM lifestyle_factors WHERE factor_name IN ('Screen time', 'Stress');

INSERT INTO sleep_mood_records (user_id, record_date, bedtime, wakeup_time, sleep_hours, sleep_quality, mood_level, stress_level, energy_level, notes) VALUES (@demo_user_id, DATE_SUB(CURDATE(), INTERVAL 1 DAY), '22:30:00', '06:30:00', 8.0, 'Good', 5, 2, 5, 'Evening run, felt great and slept early.');
INSERT INTO record_factors (record_id, factor_id) SELECT LAST_INSERT_ID(), factor_id FROM lifestyle_factors WHERE factor_name IN ('Exercise');

INSERT INTO sleep_mood_records (user_id, record_date, bedtime, wakeup_time, sleep_hours, sleep_quality, mood_level, stress_level, energy_level, notes) VALUES (@demo_user_id, DATE_SUB(CURDATE(), INTERVAL 2 DAY), '01:45:00', '07:15:00', 5.5, 'Poor', 2, 5, 1, 'Group project deadline, barely slept.');
INSERT INTO record_factors (record_id, factor_id) SELECT LAST_INSERT_ID(), factor_id FROM lifestyle_factors WHERE factor_name IN ('Screen time', 'Workload');

INSERT INTO sleep_mood_records (user_id, record_date, bedtime, wakeup_time, sleep_hours, sleep_quality, mood_level, stress_level, energy_level, notes) VALUES (@demo_user_id, DATE_SUB(CURDATE(), INTERVAL 3 DAY), '22:45:00', '06:35:00', 7.8, 'Good', 4, 2, 4, 'Gym session after class, easy fall asleep.');
INSERT INTO record_factors (record_id, factor_id) SELECT LAST_INSERT_ID(), factor_id FROM lifestyle_factors WHERE factor_name IN ('Exercise');

INSERT INTO sleep_mood_records (user_id, record_date, bedtime, wakeup_time, sleep_hours, sleep_quality, mood_level, stress_level, energy_level, notes) VALUES (@demo_user_id, DATE_SUB(CURDATE(), INTERVAL 4 DAY), '00:40:00', '07:25:00', 6.8, 'Fair', 3, 3, 3, 'Watched videos before bed.');
INSERT INTO record_factors (record_id, factor_id) SELECT LAST_INSERT_ID(), factor_id FROM lifestyle_factors WHERE factor_name IN ('Screen time');

INSERT INTO sleep_mood_records (user_id, record_date, bedtime, wakeup_time, sleep_hours, sleep_quality, mood_level, stress_level, energy_level, notes) VALUES (@demo_user_id, DATE_SUB(CURDATE(), INTERVAL 5 DAY), '01:30:00', '07:15:00', 5.8, 'Poor', 2, 4, 2, 'Coffee too late, phone until 1am.');
INSERT INTO record_factors (record_id, factor_id) SELECT LAST_INSERT_ID(), factor_id FROM lifestyle_factors WHERE factor_name IN ('Screen time', 'Caffeine');

INSERT INTO sleep_mood_records (user_id, record_date, bedtime, wakeup_time, sleep_hours, sleep_quality, mood_level, stress_level, energy_level, notes) VALUES (@demo_user_id, DATE_SUB(CURDATE(), INTERVAL 6 DAY), '23:15:00', '06:25:00', 7.2, 'Good', 4, 2, 4, 'Slightly late dinner but slept okay.');
INSERT INTO record_factors (record_id, factor_id) SELECT LAST_INSERT_ID(), factor_id FROM lifestyle_factors WHERE factor_name IN ('Late meal');

INSERT INTO sleep_mood_records (user_id, record_date, bedtime, wakeup_time, sleep_hours, sleep_quality, mood_level, stress_level, energy_level, notes) VALUES (@demo_user_id, DATE_SUB(CURDATE(), INTERVAL 7 DAY), '22:20:00', '06:20:00', 8.0, 'Excellent', 5, 1, 5, 'Rest day, best sleep of the week.');
INSERT INTO record_factors (record_id, factor_id) SELECT LAST_INSERT_ID(), factor_id FROM lifestyle_factors WHERE factor_name IN ('Exercise');

INSERT INTO sleep_mood_records (user_id, record_date, bedtime, wakeup_time, sleep_hours, sleep_quality, mood_level, stress_level, energy_level, notes) VALUES (@demo_user_id, DATE_SUB(CURDATE(), INTERVAL 8 DAY), '23:50:00', '06:40:00', 6.8, 'Fair', 3, 3, 3, 'Chatting with friends before bed.');
INSERT INTO record_factors (record_id, factor_id) SELECT LAST_INSERT_ID(), factor_id FROM lifestyle_factors WHERE factor_name IN ('Screen time');

INSERT INTO sleep_mood_records (user_id, record_date, bedtime, wakeup_time, sleep_hours, sleep_quality, mood_level, stress_level, energy_level, notes) VALUES (@demo_user_id, DATE_SUB(CURDATE(), INTERVAL 9 DAY), '00:20:00', '06:30:00', 6.2, 'Fair', 3, 3, 3, 'Roommate noise, scrolled phone.');
INSERT INTO record_factors (record_id, factor_id) SELECT LAST_INSERT_ID(), factor_id FROM lifestyle_factors WHERE factor_name IN ('Screen time', 'Noise');

INSERT INTO sleep_mood_records (user_id, record_date, bedtime, wakeup_time, sleep_hours, sleep_quality, mood_level, stress_level, energy_level, notes) VALUES (@demo_user_id, DATE_SUB(CURDATE(), INTERVAL 10 DAY), '22:40:00', '06:30:00', 7.8, 'Good', 4, 2, 4, 'Normal day, no issues.');

INSERT INTO sleep_mood_records (user_id, record_date, bedtime, wakeup_time, sleep_hours, sleep_quality, mood_level, stress_level, energy_level, notes) VALUES (@demo_user_id, DATE_SUB(CURDATE(), INTERVAL 11 DAY), '01:15:00', '07:00:00', 5.8, 'Poor', 2, 4, 2, 'Exam prep stress kept me up.');
INSERT INTO record_factors (record_id, factor_id) SELECT LAST_INSERT_ID(), factor_id FROM lifestyle_factors WHERE factor_name IN ('Workload', 'Stress');

INSERT INTO sleep_mood_records (user_id, record_date, bedtime, wakeup_time, sleep_hours, sleep_quality, mood_level, stress_level, energy_level, notes) VALUES (@demo_user_id, DATE_SUB(CURDATE(), INTERVAL 12 DAY), '23:00:00', '06:30:00', 7.5, 'Good', 4, 2, 4, 'Light workout, steady sleep.');
INSERT INTO record_factors (record_id, factor_id) SELECT LAST_INSERT_ID(), factor_id FROM lifestyle_factors WHERE factor_name IN ('Exercise');

INSERT INTO sleep_mood_records (user_id, record_date, bedtime, wakeup_time, sleep_hours, sleep_quality, mood_level, stress_level, energy_level, notes) VALUES (@demo_user_id, DATE_SUB(CURDATE(), INTERVAL 13 DAY), '00:10:00', '06:45:00', 6.6, 'Fair', 3, 3, 3, 'Late night messaging.');
INSERT INTO record_factors (record_id, factor_id) SELECT LAST_INSERT_ID(), factor_id FROM lifestyle_factors WHERE factor_name IN ('Screen time');

INSERT INTO sleep_mood_records (user_id, record_date, bedtime, wakeup_time, sleep_hours, sleep_quality, mood_level, stress_level, energy_level, notes) VALUES (@demo_user_id, DATE_SUB(CURDATE(), INTERVAL 14 DAY), '22:30:00', '06:30:00', 8.0, 'Excellent', 5, 1, 5, 'Great rest, no screens before bed.');

INSERT INTO sleep_mood_records (user_id, record_date, bedtime, wakeup_time, sleep_hours, sleep_quality, mood_level, stress_level, energy_level, notes) VALUES (@demo_user_id, DATE_SUB(CURDATE(), INTERVAL 15 DAY), '23:40:00', '06:35:00', 6.9, 'Fair', 3, 3, 3, 'Afternoon coffee lingered.');
INSERT INTO record_factors (record_id, factor_id) SELECT LAST_INSERT_ID(), factor_id FROM lifestyle_factors WHERE factor_name IN ('Caffeine');

INSERT INTO sleep_mood_records (user_id, record_date, bedtime, wakeup_time, sleep_hours, sleep_quality, mood_level, stress_level, energy_level, notes) VALUES (@demo_user_id, DATE_SUB(CURDATE(), INTERVAL 16 DAY), '01:00:00', '07:10:00', 6.2, 'Poor', 2, 4, 2, 'Mild headache, restless night.');
INSERT INTO record_factors (record_id, factor_id) SELECT LAST_INSERT_ID(), factor_id FROM lifestyle_factors WHERE factor_name IN ('Screen time', 'Illness');

INSERT INTO sleep_mood_records (user_id, record_date, bedtime, wakeup_time, sleep_hours, sleep_quality, mood_level, stress_level, energy_level, notes) VALUES (@demo_user_id, DATE_SUB(CURDATE(), INTERVAL 17 DAY), '22:45:00', '06:30:00', 7.8, 'Good', 4, 2, 4, 'Evening walk helped wind down.');
INSERT INTO record_factors (record_id, factor_id) SELECT LAST_INSERT_ID(), factor_id FROM lifestyle_factors WHERE factor_name IN ('Exercise');

INSERT INTO sleep_mood_records (user_id, record_date, bedtime, wakeup_time, sleep_hours, sleep_quality, mood_level, stress_level, energy_level, notes) VALUES (@demo_user_id, DATE_SUB(CURDATE(), INTERVAL 18 DAY), '23:20:00', '06:20:00', 7.0, 'Good', 4, 3, 3, 'Dinner with family, slept fine.');
INSERT INTO record_factors (record_id, factor_id) SELECT LAST_INSERT_ID(), factor_id FROM lifestyle_factors WHERE factor_name IN ('Late meal');

INSERT INTO sleep_mood_records (user_id, record_date, bedtime, wakeup_time, sleep_hours, sleep_quality, mood_level, stress_level, energy_level, notes) VALUES (@demo_user_id, DATE_SUB(CURDATE(), INTERVAL 19 DAY), '00:30:00', '07:00:00', 6.5, 'Fair', 3, 3, 3, 'Series binge before bed.');
INSERT INTO record_factors (record_id, factor_id) SELECT LAST_INSERT_ID(), factor_id FROM lifestyle_factors WHERE factor_name IN ('Screen time');

INSERT INTO sleep_mood_records (user_id, record_date, bedtime, wakeup_time, sleep_hours, sleep_quality, mood_level, stress_level, energy_level, notes) VALUES (@demo_user_id, DATE_SUB(CURDATE(), INTERVAL 20 DAY), '22:30:00', '06:45:00', 8.2, 'Excellent', 5, 1, 5, 'Best day, exercised and unplugged early.');
INSERT INTO record_factors (record_id, factor_id) SELECT LAST_INSERT_ID(), factor_id FROM lifestyle_factors WHERE factor_name IN ('Exercise');

