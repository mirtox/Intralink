<?php
namespace src\Gateway;

use PDO;

class BasicTableGateway {
    protected PDO $connection;
    protected string $table;
    protected string $primary;

    public function __construct() {
        require_once __DIR__ . '/../config/db.php';
        $this->connection = getDBConnection(); // Holt die DB-Verbindung korrekt
    }

    public function all(): array {
        $stmt = $this->connection->prepare("SELECT * FROM {$this->table}");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findById(int $id) {
        $stmt = $this->connection->prepare("SELECT * FROM {$this->table} WHERE {$this->primary} = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function insert(array $data): int {
        $columns      = implode(", ", array_keys($data));
        $placeholders = implode(", ", array_fill(0, count($data), "?"));
        $stmt         = $this->connection->prepare("INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})");
        $stmt->execute(array_values($data));
        return (int)$this->connection->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        $set = "";
        $values = [];
        foreach ($data as $key => $value) {
            $set .= "{$key} = ?, ";
            $values[] = $value;
        }
        $set = rtrim($set, ", ");
        $values[] = $id;
        $stmt = $this->connection->prepare("UPDATE {$this->table} SET {$set} WHERE {$this->primary} = ?");
        return $stmt->execute($values);
    }

    public function delete(int $id): bool {
        $stmt = $this->connection->prepare("DELETE FROM {$this->table} WHERE {$this->primary} = ?");
        return $stmt->execute([$id]);
    }

    public function findByFields(array $fields): array {
        $conditions = [];
        $values     = [];
        foreach ($fields as $key => $value) {
            $conditions[] = "{$key} = ?";
            $values[]     = $value;
        }
        $where = implode(" AND ", $conditions);
        $stmt  = $this->connection->prepare("SELECT * FROM {$this->table} WHERE {$where}");
        $stmt->execute($values);
        return $stmt->fetchAll();
    }
}
?>
