<?php
$config = require __DIR__ . '/../config.php';
require __DIR__ . '/../src/Database.php';

use App\Database;

$pdo = (new Database($config))->pdo();

header('Content-Type: text/plain; charset=utf-8');

// Create only destinations table (others: TODO in comments)
$sql = "CREATE TABLE IF NOT EXISTS destinations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  country VARCHAR(100) NOT NULL,
  city VARCHAR(100) NOT NULL,
  description TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

$pdo->exec($sql);
echo "Table `destinations` OK\n";

/*
TODO (à compléter par les étudiants) :
-- packages
CREATE TABLE packages (...);

-- customers
CREATE TABLE customers (...);

-- bookings
CREATE TABLE bookings (...);

-- payments
CREATE TABLE payments (...);

-- reviews
CREATE TABLE reviews (...);
*/
