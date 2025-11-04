<?php
$config = require __DIR__ . '/../../../config.php';
require __DIR__ . '/../../../src/Database.php';
require __DIR__ . '/../../../src/Repositories/DestinationRepository.php';

use App\Database;
use App\Repositories\DestinationRepository;

header('Content-Type: application/json; charset=utf-8');

$pdo = (new Database($config))->pdo();
$repo = new DestinationRepository($pdo);

$q       = isset($_GET['search']) ? trim((string)$_GET['search']) : '';
$sort    = isset($_GET['sort']) ? (string)$_GET['sort'] : 'id';
$dir     = isset($_GET['dir']) ? (string)$_GET['dir'] : 'DESC';
$country = isset($_GET['country']) ? trim((string)$_GET['country']) : '';
$city    = isset($_GET['city']) ? trim((string)$_GET['city']) : '';
$page    = max(1, (int)($_GET['page'] ?? 1));
$perPage = max(1, min(100, (int)($_GET['per_page'] ?? 20)));
$offset  = ($page - 1) * $perPage;

$filters = [];
if ($country !== '') $filters['country'] = $country;
if ($city !== '')    $filters['city']    = $city;

$data  = $repo->search($q, $filters, $perPage, $offset, $sort, $dir);
$total = $repo->countSearch($q, $filters);

echo json_encode([
  'data' => $data,
  'pagination' => ['page' => $page, 'per_page' => $perPage, 'total' => $total],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
