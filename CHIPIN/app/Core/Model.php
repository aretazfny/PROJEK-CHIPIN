<?php

class Model
{
    protected PDO $db;
    protected string $table = '';

    public function __construct()
    {
        $this->db = $this->connect();
    }

    // ── Koneksi PDO MySQL ────────────────────────────────────
    private function connect(): PDO
    {
        require_once ROOT_PATH . '/config/database.php';

        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            DB_HOST, DB_PORT, DB_NAME, DB_CHARSET
        );

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
            return $pdo;
        } catch (PDOException $e) {
            if (APP_ENV === 'development') {
                die("Koneksi database gagal: " . $e->getMessage());
            }
            die("Koneksi database gagal. Hubungi administrator.");
        }
    }

    // ── Ambil semua data ─────────────────────────────────────
    protected function all(): array
    {
        $stmt = $this->db->query("SELECT * FROM {$this->table}");
        return $stmt->fetchAll();
    }

    // ── Ambil satu data by ID ────────────────────────────────
    protected function find(int $id): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table} WHERE id = :id LIMIT 1"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // ── Ambil satu data by kolom tertentu ────────────────────
    protected function findBy(string $column, mixed $value): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table} WHERE {$column} = :value LIMIT 1"
        );
        $stmt->execute([':value' => $value]);
        return $stmt->fetch();
    }

    // ── Ambil banyak data by kolom tertentu ──────────────────
    protected function where(string $column, mixed $value): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table} WHERE {$column} = :value"
        );
        $stmt->execute([':value' => $value]);
        return $stmt->fetchAll();
    }

    // ── Insert data ──────────────────────────────────────────
    protected function insert(array $data): int
    {
        $columns      = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_map(fn($k) => ":{$k}", array_keys($data)));

        $stmt = $this->db->prepare(
            "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})"
        );
        $stmt->execute($data);
        return (int) $this->db->lastInsertId();
    }

    // ── Update data by ID ────────────────────────────────────
    protected function update(int $id, array $data): bool
    {
        $set = implode(', ', array_map(fn($k) => "{$k} = :{$k}", array_keys($data)));

        $stmt = $this->db->prepare(
            "UPDATE {$this->table} SET {$set} WHERE id = :id"
        );
        $data[':id'] = $id;
        return $stmt->execute($data);
    }

    // ── Delete data by ID ────────────────────────────────────
    protected function delete(int $id): bool
    {
        $stmt = $this->db->prepare(
            "DELETE FROM {$this->table} WHERE id = :id"
        );
        return $stmt->execute([':id' => $id]);
    }

    // ── Query custom ─────────────────────────────────────────
    protected function query(string $sql, array $params = []): array
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // ── Execute custom (INSERT/UPDATE/DELETE manual) ──────────
    protected function execute(string $sql, array $params = []): bool
    {
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }
}