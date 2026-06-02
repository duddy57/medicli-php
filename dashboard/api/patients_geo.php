<?php
require_once __DIR__ . '/../../database.php';
require_login();

header('Content-Type: application/json');

$patients = patients_with_coordinates(300);
echo json_encode($patients);
