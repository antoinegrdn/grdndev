<?php
// config.php
// Central configuration for the whole website (public + admin).
return [

  'base_url' => '/sophro_site/public',

  // --- Site ---
  'site_name' => 'Cabinet de Sophrologie',
  'site_tagline' => 'Retrouver calme, confiance et équilibre.',
  'timezone' => 'Europe/Paris',

  // Change this in production (random, long)
  'app_key' => 'CHANGE_ME_TO_A_LONG_RANDOM_STRING',

  // --- Admin ---
  'admin' => [
    'session_name' => 'SOPHRO_ADMIN',
  ],

  // --- Database ---
  'db' => [
    'host' => 'localhost',
    'name' => 'sophro_db',
    'user' => 'root',
    'pass' => '',
    'charset' => 'utf8mb4',
  ],

  // --- Contact email (optional) ---
  'contact' => [
    'to_email' => 'contact@example.com',
  ],

  // --- Appointment rules (Option B: slot system) ---
  'appointments' => [
    // Slot duration in minutes
    'slot_duration' => 60,

    // Lead time before booking (minutes). Example: 240 = 4 hours.
    'min_notice_minutes' => 240,

    // How many days ahead to show in the calendar
    'days_ahead' => 30,

    // Open days (1=Mon ... 7=Sun)
    'open_days' => [1, 2, 3, 4, 5],

    // Time ranges per day (you can set multiple ranges: morning + afternoon)
    // Format: 'HH:MM' to 'HH:MM' (end excluded)
    'time_ranges' => [
      1 => [['09:00','12:00'], ['14:00','18:00']], // Monday
      2 => [['09:00','12:00'], ['14:00','18:00']], // Tuesday
      3 => [['09:00','12:00'], ['14:00','18:00']], // Wednesday
      4 => [['09:00','12:00'], ['14:00','18:00']], // Thursday
      5 => [['09:00','12:00'], ['14:00','17:00']], // Friday
      // 6 => [['10:00','13:00']], // Saturday (optional)
    ],

    // Closed dates (format YYYY-MM-DD)
    'closed_dates' => [
      // '2026-08-15',
    ],
  ],
];
