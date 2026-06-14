<?php
// lib/slots.php
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/db.php';

function generate_slots_for_range(DateTimeImmutable $startDT, DateTimeImmutable $endDT, int $slotDuration): array {
  $slots = [];
  for ($t = $startDT; $t < $endDT; $t = $t->modify("+{$slotDuration} minutes")) {
    $slotEnd = $t->modify("+{$slotDuration} minutes");
    if ($slotEnd > $endDT) break;
    $slots[] = $t->format('H:i');
  }
  return $slots;
}

// Returns all potential slots keyed by date (YYYY-MM-DD => [HH:MM, ...])
function generate_slots_calendar(): array {
  $cfg = config();
  $rules = $cfg['appointments'];

  $slotDuration = (int)$rules['slot_duration'];
  $daysAhead = (int)$rules['days_ahead'];
  $openDays = $rules['open_days'];
  $timeRanges = $rules['time_ranges'];
  $closedDates = array_flip($rules['closed_dates'] ?? []);
  $minNotice = (int)$rules['min_notice_minutes'];

  $now = new DateTimeImmutable('now');
  $minAllowed = $now->modify("+{$minNotice} minutes");

  $calendar = [];

  for ($i = 0; $i <= $daysAhead; $i++) {
    $day = $now->modify("+{$i} days");
    $dateStr = $day->format('Y-m-d');
    $dow = (int)$day->format('N'); // 1..7

    if (!in_array($dow, $openDays, true)) continue;
    if (isset($closedDates[$dateStr])) continue;

    $ranges = $timeRanges[$dow] ?? [];
    if (!$ranges) continue;

    $slots = [];
    foreach ($ranges as $range) {
      [$start, $end] = $range;

      $startDT = new DateTimeImmutable($dateStr . ' ' . $start);
      $endDT   = new DateTimeImmutable($dateStr . ' ' . $end);

      foreach (generate_slots_for_range($startDT, $endDT, $slotDuration) as $hm) {
        $slotDT = new DateTimeImmutable($dateStr . ' ' . $hm);
        if ($slotDT < $minAllowed) continue;
        $slots[] = $hm;
      }
    }

    $slots = array_values(array_unique($slots));
    sort($slots);

    if ($slots) {
      $calendar[$dateStr] = $slots;
    }
  }

  return $calendar;
}

function fetch_booked_slots(string $date): array {
  $pdo = db();
  $stmt = $pdo->prepare("SELECT TIME_FORMAT(time, '%H:%i') AS t
                         FROM appointments
                         WHERE date = ? AND status != 'cancelled'");
  $stmt->execute([$date]);
  return array_column($stmt->fetchAll(), 't');
}

function get_available_slots(string $date): array {
  if (!is_valid_date($date)) return [];

  $calendar = generate_slots_calendar();
  $daySlots = $calendar[$date] ?? [];
  if (!$daySlots) return [];

  $booked = fetch_booked_slots($date);
  if (!$booked) return $daySlots;

  $bookedMap = array_flip($booked);
  return array_values(array_filter($daySlots, fn($t) => !isset($bookedMap[$t])));
}
