<?php
// api/slots.php  → returns JSON of available time slots
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json');

$staff_id = (int)($_GET['staff_id'] ?? 0);
$date     = $_GET['date'] ?? date('Y-m-d');

// Validate date format
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid date']); exit;
}

// Build slots 09:00 → 17:00, excluding already-booked ones
$slots = [];
for ($h = 9; $h < 17; $h++) {
    $slot = sprintf('%s %02d:00:00', $date, $h);
    $stmt = $pdo->prepare(
        "SELECT COUNT(*) FROM appointments
         WHERE staff_id = ? AND appointment_time = ? AND status != 'cancelled'"
    );
    $stmt->execute([$staff_id, $slot]);
    if ((int)$stmt->fetchColumn() === 0) {
        $slots[] = sprintf('%02d:00', $h);
    }
}

echo json_encode(['slots' => $slots]);