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

$dest = $repo->find($id);
if (!$dest) { http_response_code(404); echo json_encode(['error'=>'not_found']); exit; }

echo json_encode($dest, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
