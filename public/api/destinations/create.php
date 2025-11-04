<?php
$config = require __DIR__ . '/../../../config.php';
require __DIR__ . '/../../../src/Database.php';
require __DIR__ . '/../../../src/Repositories/DestinationRepository.php';

use App\Database;
use App\Repositories\DestinationRepository;

header('Content-Type: application/json; charset=utf-8');

$pdo = (new Database($config))->pdo();
$repo = new DestinationRepository($pdo);

$input = json_decode(file_get_contents('php://input'), true) ?: [];

$name = trim((string)($input['name'] ?? ''));
$country = trim((string)($input['country'] ?? ''));
$city = trim((string)($input['city'] ?? ''));
$description = isset($input['description']) ? trim((string)$input['description']) : null;

if ($name === '' || mb_strlen($name) < 2)      { http_response_code(422); echo json_encode(['error'=>'invalid_name']); exit; }
if ($country === '' || mb_strlen($country) < 2){ http_response_code(422); echo json_encode(['error'=>'invalid_country']); exit; }
if ($city === '' || mb_strlen($city) < 1)      { http_response_code(422); echo json_encode(['error'=>'invalid_city']); exit; }

$id = $repo->create([
  'name' => $name,
  'country' => $country,
  'city' => $city,
  'description' => $description,
]);

http_response_code(201);
echo json_encode(['id'=>$id], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
