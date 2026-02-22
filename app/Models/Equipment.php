<?php
require_once "../app/Core/Database.php";

class Equipment
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /* ===============================
       TRANSACTIONS
    =============================== */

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

    /* ===============================
       FETCH METHODS
    =============================== */

    public function getByLaboratoryId(int $laboratoryId): array
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM equipments
            WHERE laboratory_id = :laboratory_id
            ORDER BY name ASC
        ");

        $stmt->execute([':laboratory_id' => $laboratoryId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllWithLaboratory(int $limit, int $offset): array
    {
        $stmt = $this->db->prepare("
            SELECT e.*, l.name AS laboratory_name
            FROM equipments e
            JOIN laboratories l ON e.laboratory_id = l.id
            ORDER BY e.created_at DESC
            LIMIT :limit OFFSET :offset
        ");

        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countAll(): int
    {
        return (int) $this->db
            ->query("SELECT COUNT(*) FROM equipments")
            ->fetchColumn();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM equipments
            WHERE id = :id
        ");

        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    /* ===============================
       CREATE
    =============================== */

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare("
            INSERT INTO equipments
            (name, quantity, laboratory_id, status, created_at)
            VALUES (:name, :quantity, :laboratory_id, :status, NOW())
        ");

        return $stmt->execute([
            ':name'          => $data['name'],
            ':quantity'      => $data['quantity'],
            ':laboratory_id' => $data['laboratory_id'],
            ':status'        => $data['status'] ?? 'available'
        ]);
    }

    /* ===============================
       UPDATE
    =============================== */

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare("
            UPDATE equipments
            SET name = :name,
                quantity = :quantity,
                laboratory_id = :laboratory_id,
                status = :status,
                updated_at = NOW()
            WHERE id = :id
        ");

        return $stmt->execute([
            ':name'          => $data['name'],
            ':quantity'      => $data['quantity'],
            ':laboratory_id' => $data['laboratory_id'],
            ':status'        => $data['status'],
            ':id'            => $id
        ]);
    }

    /* ===============================
       DELETE
    =============================== */

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("
            DELETE FROM equipments
            WHERE id = :id
        ");

        return $stmt->execute([':id' => $id]);
    }
}