<?php
require_once __DIR__ . '/../../database.php';
require_login();

header('Content-Type: application/json');

$user = current_user();
$isDoctor = has_role(ROLE_DOCTOR);
$doctorId = $isDoctor ? (int)($user['linked_doctor_id'] ?? 0) : null;

echo json_encode(dashboard_appointments_today_status_counts($doctorId));
