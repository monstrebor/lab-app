<?php
require_once "../app/Core/Database.php";

class BorrowRequest
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Fetch all borrow requests with related equipment and laboratory info
     */
    public function getAll(int $limit, int $offset): array
    {
        $stmt = $this->db->prepare("
            SELECT br.*,
                   e.name AS equipment_name,
                   l.name AS laboratory_name,
                   u.name AS borrower_name
            FROM borrow_requests br
            LEFT JOIN equipments e ON br.equipment_id = e.id
            LEFT JOIN laboratories l ON e.laboratory_id = l.id
            LEFT JOIN users u ON br.borrower_id = u.id
            ORDER BY br.created_at DESC
            LIMIT :limit OFFSET :offset
        ");

        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Count all borrow requests
     */
    public function countAll(): int
    {
        return (int) $this->db
            ->query("SELECT COUNT(*) FROM borrow_requests")
            ->fetchColumn();
    }
}