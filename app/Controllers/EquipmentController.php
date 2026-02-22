<?php

require_once "../app/Models/Equipment.php";
require_once "../app/Core/Controller.php";
require_once "../app/Core/Auth.php";

class EquipmentController extends Controller
{
    private Equipment $equipmentModel;

    public function __construct()
    {
        $this->equipmentModel = new Equipment();
    }

    public function create(): void
    {
        Auth::requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?url=laboratory-index");
            exit;
        }

        $name         = trim($_POST['name'] ?? '');
        $quantity     = (int) ($_POST['quantity'] ?? 0);
        $laboratoryId = (int) ($_POST['laboratory_id'] ?? 0);

        if (empty($name) || $quantity <= 0 || $laboratoryId <= 0) {
            $_SESSION['error'] = "All fields are required and quantity must be greater than 0.";
            header("Location: index.php?url=laboratory-index");
            exit;
        }

        try {
            $this->equipmentModel->begin();

            $this->equipmentModel->create([
                'name'          => $name,
                'quantity'      => $quantity,
                'laboratory_id' => $laboratoryId,
                'created_by'    => $_SESSION['user']['id']
            ]);

            $this->equipmentModel->commit();
            $_SESSION['success'] = "Equipment '{$name}' created successfully!";
        } catch (Exception $e) {
            $this->equipmentModel->rollback();
            $_SESSION['error'] = "Failed to create equipment.";
        }

        header("Location: index.php?url=laboratory-index");
        exit;
    }

    public function update(): void
    {
        Auth::requireAdmin();

        // Ensure POST request
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?url=laboratory-index");
            exit;
        }

        $equipmentId   = (int) ($_POST['equipment_id'] ?? 0);
        $name          = trim($_POST['name'] ?? '');
        $quantity      = (int) ($_POST['quantity'] ?? 0);
        $laboratoryId  = (int) ($_POST['laboratory_id'] ?? 0);
        $status        = $_POST['status'] ?? 'Available';

        // Validate inputs
        if ($equipmentId <= 0 || empty($name) || $quantity <= 0 || $laboratoryId <= 0) {
            $_SESSION['error'] = "All fields are required and quantity must be greater than 0.";
            header("Location: index.php?url=laboratory-index");
            exit;
        }

        try {
            $this->equipmentModel->begin();

            $this->equipmentModel->update($equipmentId, [
                'name'          => $name,
                'quantity'      => $quantity,
                'laboratory_id' => $laboratoryId,
                'status'        => $status
            ]);

            $this->equipmentModel->commit();
            $_SESSION['success'] = "Equipment '{$name}' updated successfully!";
        } catch (Exception $e) {
            $this->equipmentModel->rollback();
            $_SESSION['error'] = "Failed to update equipment.";
        }

        header("Location: index.php?url=laboratory-index");
        exit;
    }

    public function delete(): void
    {
        Auth::requireAdmin();

        $equipmentId = (int) ($_POST['equipment_id'] ?? 0);

        if ($equipmentId <= 0) {
            $_SESSION['error'] = "Invalid equipment selected.";
            header("Location: index.php?url=laboratory-index");
            exit;
        }

        try {
            $this->equipmentModel->delete($equipmentId);
            $_SESSION['success'] = "Equipment deleted successfully!";
        } catch (Exception $e) {
            $_SESSION['error'] = "Failed to delete equipment.";
        }

        header("Location: index.php?url=laboratory-index");
        exit;
    }
}
