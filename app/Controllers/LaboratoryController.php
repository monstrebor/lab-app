<?php

require_once "../app/Models/User.php";
require_once "../app/Models/Laboratory.php";
require_once "../app/Models/Equipment.php";

require_once "../app/Core/Controller.php";
require_once "../app/Core/Auth.php";


class LaboratoryController extends Controller
{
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

        $this->view('admin/laboratory/index', [
            'title' => 'Laboratories | LAB-APP',
            'user' => $user,
            'laboratories' => $laboratories,
            'equipments' => $equipments,
            'currentPage' => $page,
            'totalPages' => $totalPages
        ]);
    }
}
