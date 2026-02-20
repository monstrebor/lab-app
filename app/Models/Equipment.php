<?php
require_once "../app/Core/Database.php";

class Equipment
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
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
?>
