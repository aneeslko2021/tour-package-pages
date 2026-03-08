<?php
require __DIR__ . '/../app/bootstrap.php';
header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['error'=>'Method not allowed']); exit; }
$controller = new App\Controllers\BookingController();
$controller->store();
