<?php
require_once "../app/Core/Database.php";

class Laboratory
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll($limit, $offset)
    {
        $sql = "
        SELECT l.*, u.name AS assigned_name
        FROM laboratories l
        LEFT JOIN users u ON l.assigned_user_id = u.id
        LIMIT :limit OFFSET :offset
    ";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countAll()
    {
        $sql = "SELECT COUNT(*) FROM laboratories";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchColumn();
    }

    public function getByLaboratoryId($laboratoryId)
    {
        $sql = "SELECT * FROM equipments WHERE laboratory_id = :laboratory_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':laboratory_id', $laboratoryId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
