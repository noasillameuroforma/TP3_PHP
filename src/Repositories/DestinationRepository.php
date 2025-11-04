<?php
namespace App\Repositories;

use PDO;

class DestinationRepository
{
    public function __construct(private PDO $pdo) {}

    public function create(array $data): int
    {
        $st = $this->pdo->prepare('INSERT INTO destinations(name, country, city, description) VALUES(?, ?, ?, ?)');
        $st->execute([
            $data['name'],
            $data['country'],
            $data['city'],
            $data['description'] ?? null,
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $fields = ['name','country','city','description'];
        $sets = []; $params = [];
        foreach ($fields as $f) {
            if (array_key_exists($f, $data)) { $sets[] = "$f = ?"; $params[] = $data[$f]; }
        }
        if (!$sets) return;
        $params[] = $id;
        $sql = 'UPDATE destinations SET '.implode(',', $sets).' WHERE id = ?';
        $st = $this->pdo->prepare($sql);
        $st->execute($params);
    }

    public function delete(int $id): void
    {
        $st = $this->pdo->prepare('DELETE FROM destinations WHERE id = ?');
        $st->execute([$id]);
    }

    public function find(int $id): ?array
    {
        $st = $this->pdo->prepare('SELECT id, name, country, city, description, created_at FROM destinations WHERE id = ?');
        $st->execute([$id]);
        $row = $st->fetch();
        return $row ?: null;
    }

    public function search(string $q = '', array $filters = [], int $limit = 20, int $offset = 0, string $sort = 'id', string $dir = 'DESC'): array
    {
        $allowedSort = ['id','name','country','city','created_at'];
        $sort = in_array($sort, $allowedSort, true) ? $sort : 'id';
        $dir  = strtoupper($dir) === 'ASC' ? 'ASC' : 'DESC';

        $sql = "SELECT id, name, country, city, description, created_at FROM destinations WHERE 1=1";
        $params = [];

        if ($q !== '') {
            $sql .= " AND (name LIKE ? OR country LIKE ? OR city LIKE ?)";
            $like = '%'.$q.'%';
            array_push($params, $like, $like, $like);
        }
        if (!empty($filters['country'])) {
            $sql .= " AND country = ?";
            $params[] = $filters['country'];
        }
        if (!empty($filters['city'])) {
            $sql .= " AND city = ?";
            $params[] = $filters['city'];
        }

        $sql .= " ORDER BY $sort $dir LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;

        $st = $this->pdo->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    public function countSearch(string $q = '', array $filters = []): int
    {
        $sql = "SELECT COUNT(*) FROM destinations WHERE 1=1";
        $params = [];

        if ($q !== '') {
            $sql .= " AND (name LIKE ? OR country LIKE ? OR city LIKE ?)";
            $like = '%'.$q.'%';
            array_push($params, $like, $like, $like);
        }
        if (!empty($filters['country'])) {
            $sql .= " AND country = ?";
            $params[] = $filters['country'];
        }
        if (!empty($filters['city'])) {
            $sql .= " AND city = ?";
            $params[] = $filters['city'];
        }

        $st = $this->pdo->prepare($sql);
        $st->execute($params);
        return (int)$st->fetchColumn();
    }
}
