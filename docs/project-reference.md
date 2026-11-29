# Earlier project reference

Preserved from the README at `4ed20518e0f66a8d68f1f60e10d51f737f73a808`. This is historical reference material, not the current setup or verification record. Statements about live deployment, test counts, completed integrations and future features may be stale. Use the [current README](../README.md) and reviewed documents for current source-backed status. Credential examples and private addresses have been omitted.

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
4. (Optional, for demo) Import `database/seed_demo.sql` to create a demo user with 21 days of ready-made records.
5. Start Apache and MySQL.
6. Open:
   `http://localhost/sleep-mood-tracker-php/`

## Default Admin

- Email: `admin@sleepmood.local`
[Credential example omitted; use your private configuration.]

## Demo User (optional)

Run `database/seed_demo.sql` after `db.sql` to get a pre-filled account so the dashboard, history, and report pages aren't empty during a demo:

- Email: `demo@sleepmood.local`
[Credential example omitted; use your private configuration.]

## Database Name

`sleep_mood_tracker`

## System Flow

User registers or logs in, sets wellness goals, records daily sleep and mood data, and the system analyzes the records. The system outputs dashboard statistics, feedback, calendar status, history, and reports. The admin manages wellness content and categories used by the user side.
