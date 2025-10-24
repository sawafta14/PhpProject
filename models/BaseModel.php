<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

class BaseModel
{
    protected PDO $pdo;
    protected string $table;
    protected $pk = 'id';

    public function __construct(string $table, $pk = 'id')
    {
        $this->pdo   = DB::pdo();
        $this->table = $table;
        $this->pk    = $pk;
    }

    public function all(int $limit = 100, int $offset = 0, string $order = 'id DESC'): array
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY {$order} LIMIT :o, :l";
        $st  = $this->pdo->prepare($sql);
        $st->bindValue(':o', $offset, PDO::PARAM_INT);
        $st->bindValue(':l', $limit, PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    public function find($id): ?array
    {
        [$where, $params] = $this->buildWhere($id);
        $sql = "SELECT * FROM {$this->table} WHERE {$where} LIMIT 1";
        $st  = $this->pdo->prepare($sql);
        $st->execute($params);
        return $st->fetch() ?: null;
    }

    public function insert(array $data): int
    {
        if (empty($data)) {
            throw new \InvalidArgumentException('No data to insert.');
        }
        $cols   = array_keys($data);
        $place  = implode(',', array_fill(0, count($cols), '?'));
        $colSql = implode(',', $cols);
        $sql    = "INSERT INTO {$this->table} ({$colSql}) VALUES ({$place})";
        $st     = $this->pdo->prepare($sql);
        $st->execute(array_values($data));
        return (int)$this->pdo->lastInsertId();
    }

    public function update($id, array $data): bool
    {
        if (empty($data)) {
            return true;
        }
        $sets = implode(',', array_map(static fn($c) => "$c=?", array_keys($data)));
        [$where, $params] = $this->buildWhere($id);
        $sql = "UPDATE {$this->table} SET {$sets} WHERE {$where}";
        $st  = $this->pdo->prepare($sql);
        return $st->execute([...array_values($data), ...$params]);
    }

    public function delete($id): bool
    {
        [$where, $params] = $this->buildWhere($id);
        $sql = "DELETE FROM {$this->table} WHERE {$where}";
        $st  = $this->pdo->prepare($sql);
        return $st->execute($params);
    }

    protected function buildWhere($id): array
    {
        if (is_array($this->pk)) {
            if (!is_array($id)) {
                $id = array_map('trim', explode(',', (string)$id));
            }
            if (count($id) !== count($this->pk)) {
                throw new \InvalidArgumentException('Composite PK values count does not match.');
            }
            $parts  = [];
            $params = [];
            foreach (array_values($this->pk) as $i => $col) {
                $parts[]  = "{$col}=?";
                $params[] = $id[$i];
            }
            return [implode(' AND ', $parts), $params];
        }
        return ["{$this->pk}=?", [$id]];
    }
}
