<?php
require_once __DIR__ . '/../../database.php';
require_any_role([ROLE_ADMIN, ROLE_STAFF]);

header('Content-Type: application/json');

$cep = trim((string)($_GET['cep'] ?? ''));
if (strlen(normalize_cep($cep)) !== 8) {
	http_response_code(400);
	echo json_encode(['ok' => false, 'message' => 'Informe um CEP válido.'], JSON_UNESCAPED_UNICODE);
	exit;
}

$result = lookup_patient_location_by_cep($cep);
if (!$result) {
	http_response_code(404);
	echo json_encode(['ok' => false, 'message' => 'Não foi possível encontrar o CEP informado.'], JSON_UNESCAPED_UNICODE);
	exit;
}

echo json_encode(['ok' => true] + $result, JSON_UNESCAPED_UNICODE);
