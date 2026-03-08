<?php
require __DIR__ . '/../app/bootstrap.php';
header('Content-Type: application/json');
$db = App\Core\Database::connection();
$stmt = $db->query('SELECT id,name,country,hero_image FROM destinations WHERE status="active" ORDER BY popularity_score DESC');
echo json_encode(['data' => $stmt->fetchAll()]);
