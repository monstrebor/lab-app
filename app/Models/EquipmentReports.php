<?php
require_once "../app/Core/Database.php";

class EquipmentReports
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Fetch maintenance & damage reports with equipment, lab, and reporter info
     */
    public function getAll(int $limit, int $offset): array
    {
        $sql = "
            SELECT r.*,
                   e.name AS equipment_name,
                   l.name AS laboratory_name,
                   u.name AS reported_by_name
            FROM equipment_reports r
            JOIN equipments e ON r.equipment_id = e.id
            JOIN laboratories l ON e.laboratory_id = l.id
            LEFT JOIN users u ON r.reported_by = u.id
            ORDER BY r.created_at DESC
            LIMIT :limit OFFSET :offset
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get total number of reports
     */
    public function countAll(): int
    {
        return (int) $this->db
            ->query("SELECT COUNT(*) FROM equipment_reports")
            ->fetchColumn();
    }

    /**
     * Optionally: fetch reports by a specific laboratory ID
     */
    public function getByLaboratoryId(int $labId): array
    {
        $sql = "
            SELECT r.*,
                   e.name AS equipment_name,
                   l.name AS laboratory_name,
                   u.name AS reported_by_name
            FROM equipment_reports r
            JOIN equipments e ON r.equipment_id = e.id
            JOIN laboratories l ON e.laboratory_id = l.id
            LEFT JOIN users u ON r.reported_by = u.id
            WHERE l.id = :labId
            ORDER BY r.created_at DESC
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':labId', $labId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>