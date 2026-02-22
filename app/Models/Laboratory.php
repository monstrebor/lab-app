<?php
require_once "../app/Core/Database.php";

class Laboratory
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function begin(): void
    {
        $this->db->beginTransaction();
    }

    public function commit(): void
    {
        $this->db->commit();
    }

    public function rollback(): void
    {
        $this->db->rollBack();
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare("
            INSERT INTO laboratories
            (name, assigned_user_id, location, capacity, description, status, availability, created_by)
            VALUES (:name, :assigned_user_id, :location, :capacity, :description, :status, :availability, :created_by)
        ");

        return $stmt->execute([
            ':name'             => $data['name'],
            ':assigned_user_id' => $data['assigned_user_id'],
            ':location'         => $data['location'],
            ':capacity'         => $data['capacity'],
            ':description'      => $data['description'] ?? null,
            ':status'           => $data['status'],
            ':availability'     => $data['availability'],
            ':created_by'       => $data['created_by'],
        ]);
    }

    public function getAll(int $limit, int $offset): array
    {
        $stmt = $this->db->prepare("
            SELECT l.*, u.name AS assigned_name
            FROM laboratories l
            LEFT JOIN users u ON l.assigned_user_id = u.id
            ORDER BY l.created_at DESC
            LIMIT :limit OFFSET :offset
        ");

        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countAll(): int
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM laboratories")->fetchColumn();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM laboratories WHERE id = :id");
        $stmt->execute([':id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare("
            UPDATE laboratories
            SET name = :name,
                assigned_user_id = :assigned_user_id,
                location = :location,
                capacity = :capacity,
                status = :status,
                updated_at = NOW()
            WHERE id = :id
        ");

        return $stmt->execute([
            ':name'             => $data['name'],
            ':assigned_user_id' => $data['assigned_user_id'],
            ':location'         => $data['location'],
            ':capacity'         => $data['capacity'],
            ':status'           => $data['status'],
            ':id'               => $id
        ]);
    }

    public function delete(int $labId): bool
    {
        $stmt = $this->db->prepare("DELETE FROM laboratories WHERE id = :id");
        return $stmt->execute([':id' => $labId]);
    }
}