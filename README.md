# Sleep & Mood Tracker System

This is a PHP and MySQL project for **Business Information System Analysis and Design**. It is similar in structure to the Eggie period tracker project, but the domain is sleep, mood, stress, energy, and lifestyle wellbeing.

## Main Modules

- User registration and login
- Wellness profile and goal setup
- Daily sleep and mood check-in
- Sleep-hour calculation from bedtime and wake-up time
- Pattern analysis and personalized feedback
- Dashboard, history/calendar view, and report
- Admin login
- Admin wellness content management
- Admin lifestyle factor/category management
- Admin system statistics

## Setup

1. Copy `sleep-mood-tracker-php` into your XAMPP `htdocs` folder.
2. Open phpMyAdmin.
3. Import `database/db.sql`.
4. Start Apache and MySQL.
5. Open:
   `http://localhost/sleep-mood-tracker-php/`

## Default Admin

- Email: `admin@sleepmood.local`
- Password: `password`

## Database Name

`sleep_mood_tracker`

## System Flow

User registers or logs in, sets wellness goals, records daily sleep and mood data, and the system analyzes the records. The system outputs dashboard statistics, feedback, calendar status, history, and reports. The admin manages wellness content and categories used by the user side.
