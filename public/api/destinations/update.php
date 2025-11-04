<?php
$config = require __DIR__ . '/../../../config.php';
require __DIR__ . '/../../../src/Database.php';
require __DIR__ . '/../../../src/Repositories/DestinationRepository.php';

use App\Database;
use App\Repositories\DestinationRepository;

header('Content-Type: application/json; charset=utf-8');

$pdo = (new Database($config))->pdo();
$repo = new DestinationRepository($pdo);

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { http_response_code(400); echo json_encode(['error'=>'invalid_id']); exit; }

$input = json_decode(file_get_contents('php://input'), true) ?: [];
$data = [];

if (array_key_exists('name', $input)) {
    $t = trim((string)$input['name']);
    if ($t === '' || mb_strlen($t) < 2) { http_response_code(422); echo json_encode(['error'=>'invalid_name']); exit; }
    $data['name'] = $t;
}
if (array_key_exists('country', $input)) {
    $t = trim((string)$input['country']);
    if ($t === '' || mb_strlen($t) < 2) { http_response_code(422); echo json_encode(['error'=>'invalid_country']); exit; }
    $data['country'] = $t;
}
if (array_key_exists('city', $input)) {
    $t = trim((string)$input['city']);
    if ($t === '' || mb_strlen($t) < 1) { http_response_code(422); echo json_encode(['error'=>'invalid_city']); exit; }
    $data['city'] = $t;
}
if (array_key_exists('description', $input)) {
    $data['description'] = $input['description'] !== null ? trim((string)$input['description']) : null;
}

$repo->update($id, $data);
echo json_encode(['updated'=>true], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
