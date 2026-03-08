<?php
require __DIR__ . '/../app/bootstrap.php';
header('Content-Type: application/json');
$model = new App\Models\PackageModel();
echo json_encode(['data' => $model->allWithFilters($_GET)]);
