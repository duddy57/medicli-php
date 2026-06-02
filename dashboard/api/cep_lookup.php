<?php
require_once __DIR__ . '/../../database.php';
require_any_role([ROLE_ADMIN, ROLE_STAFF]);

header('Content-Type: application/json');

$cep = trim((string)($_GET['cep'] ?? ''));
if ($cep === '') {
	http_response_code(400);
	echo json_encode(['error' => 'missing_cep']);
	exit;
}

$result = lookup_patient_location_by_cep($cep);
if (!$result) {
	http_response_code(404);
	echo json_encode(['error' => 'not_found']);
	exit;
}

echo json_encode($result);
