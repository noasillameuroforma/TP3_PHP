<?php
namespace App;

use PDO;
use PDOException;

class Database
{
    private PDO $pdo;

    public function __construct(array $config)
    {
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
            $config['DB_HOST'],
            $config['DB_PORT'],
            $config['DB_NAME']
        );
        try {
            $this->pdo = new PDO($dsn, $config['DB_USER'], $config['DB_PASS'], $config['PDO_OPTIONS'] ?? []);
        } catch (PDOException $e) {
            http_response_code(500);
            exit('Database connection error: ' . $e->getMessage());
        }
    }

    public function pdo(): PDO
    {
        return $this->pdo;
    }
}
