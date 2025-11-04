<?php
$config = require __DIR__ . '/../../../config.php';
require __DIR__ . '/../../../src/Database.php';
require __DIR__ . '/../../../src/Repositories/DestinationRepository.php';

use App\Database;
use App\Repositories\DestinationRepository;

$pdo = (new Database($config))->pdo();
$repo = new DestinationRepository($pdo);

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { http_response_code(400); header('Content-Type: application/json'); echo json_encode(['error'=>'invalid_id']); exit; }

$repo->delete($id);
http_response_code(204);
