<?php

require_once "../app/Models/User.php";
require_once "../app/Models/Laboratory.php";
require_once "../app/Models/Equipment.php";

require_once "../app/Core/Controller.php";
require_once "../app/Core/Auth.php";


class LaboratoryController extends Controller
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }
    public function index()
    {
        Auth::requireLogin();

        $userId = $_SESSION['user']['id'] ?? null;
        if (!$userId) {
            header("Location: index.php?url=login");
            exit;
        }

        $userModel = new User();
        $user = $userModel->findById($userId);

        $page = $_GET['page'] ?? 1;
        $itemsPerPage = 10;
        $offset = ($page - 1) * $itemsPerPage;

        $laboratoryModel = new Laboratory();
        $equipmentsModel = new Equipment();

        $laboratories = $laboratoryModel->getAll($itemsPerPage, $offset);
        $equipments = [];
        foreach ($laboratories as $lab) {
            $equipments[$lab['id']] = $equipmentsModel->getByLaboratoryId($lab['id']);
        }

        $totalLaboratories = $laboratoryModel->countAll();
        $totalPages = ceil($totalLaboratories / $itemsPerPage);

        $users = $userModel->all($userId); 
        $this->view('admin/laboratory/index', [
            'title' => 'Laboratories | LAB-APP',
            'user' => $user,
            'laboratories' => $laboratories,
            'equipments' => $equipments,
            'users' => $users,
            'currentPage' => $page,
            'totalPages' => $totalPages
        ]);
    }


    public function store()
    {
        $name = $_POST['name'] ?? '';
        $assigned_user_id = $_POST['assigned_user_id'] ?? null;
        $location = $_POST['location'] ?? '';
        $capacity = $_POST['capacity'] ?? 0;
        $status = $_POST['status'] ?? 'active';

        try {
            $stmt = $this->db->prepare("
            INSERT INTO laboratories
            (name, assigned_user_id, location, capacity, status, created_by)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

            $stmt->execute([
                $name,
                $assigned_user_id,
                $location,
                $capacity,
                $status,
                $_SESSION['user_id'] ?? 1
            ]);

            $_SESSION['success_message'] = "Laboratory '$name' created successfully!";

            header("Location: index.php?action=laboratory-index");
            exit;
        } catch (PDOException $e) {
            $_SESSION['error_message'] = "Error creating laboratory: " . $e->getMessage();
            header("Location: index.php?action=laboratory-index");
            exit;
        }
    }


    public function update()
    {
        $labId = $_POST['lab_id'] ?? null;
        $name = $_POST['name'] ?? '';
        $assigned_user_id = $_POST['assigned_user_id'] ?? null;
        $location = $_POST['location'] ?? '';
        $capacity = $_POST['capacity'] ?? 0;
        $status = $_POST['status'] ?? 'active';

        if (!$labId) {
            $_SESSION['error_message'] = "Invalid laboratory ID.";
            header("Location: index.php?action=laboratories");
            exit;
        }

        try {
            $stmt = $this->db->prepare("
            UPDATE laboratories
            SET name = ?, assigned_user_id = ?, location = ?, capacity = ?, status = ?, updated_at = NOW()
            WHERE id = ?
        ");

            $stmt->execute([
                $name,
                $assigned_user_id,
                $location,
                $capacity,
                $status,
                $labId
            ]);

            $_SESSION['success_message'] = "Laboratory '$name' updated successfully!";

            header("Location: index.php?action=laboratory-index");
            exit;
        } catch (PDOException $e) {
            $_SESSION['error_message'] = "Error updating laboratory: " . $e->getMessage();
            header("Location: index.php?action=laboratory-index");
            exit;
        }
    }
}
