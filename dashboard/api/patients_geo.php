<?php
require_once __DIR__ . '/../../database.php';
require_login();

header('Content-Type: application/json');

try {
	$patients = patients_with_coordinates(300);
	echo json_encode([
		'ok' => true,
		'patients' => $patients,
		'total_mapped' => count($patients),
		'total_without_location' => patients_without_coordinates_count(),
	], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
	http_response_code(500);
	echo json_encode([
		'ok' => false,
		'patients' => [],
		'message' => 'Erro ao carregar pacientes no mapa.',
	], JSON_UNESCAPED_UNICODE);
}
