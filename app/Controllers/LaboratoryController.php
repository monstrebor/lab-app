<?php

require_once "../app/Models/User.php";
require_once "../app/Models/Laboratory.php";
require_once "../app/Models/Equipment.php";
require_once "../app/Models/EquipmentReports.php";
require_once "../app/Models/BorrowRequest.php";
require_once "../app/Core/Controller.php";
require_once "../app/Core/Auth.php";

class LaboratoryController extends Controller
{
    private User $userModel;
    private Equipment $equipmentModel;
    private Laboratory $laboratoryModel;
    private EquipmentReports $reportsModel;
    private BorrowRequest $borrowRequestModel;
    public function __construct()
    {
        $this->userModel       = new User();
        $this->equipmentModel  = new Equipment();
        $this->laboratoryModel = new Laboratory();
        $this->reportsModel = new EquipmentReports();
        $this->borrowRequestModel = new BorrowRequest();
    }

    /**
     * Display list of laboratories with pagination and equipments
     */
    public function index(): void
    {
        Auth::requireLogin();

        $userId = $_SESSION['user']['id'] ?? null;
        if (!$userId) {
            header("Location: index.php?url=login");
            exit;
        }

        // Current pages from URL
        $labPage       = filter_input(INPUT_GET, 'lab_page', FILTER_VALIDATE_INT) ?: 1;
        $equipmentPage = filter_input(INPUT_GET, 'equipment_page', FILTER_VALIDATE_INT) ?: 1;

        $itemsPerPage = 5;

        // Offsets
        $labOffset       = ($labPage - 1) * $itemsPerPage;
        $equipmentOffset = ($equipmentPage - 1) * $itemsPerPage;

        /* ===============================
       LABORATORIES (Paginated)
    =============================== */

        $labs      = $this->laboratoryModel->getAll($itemsPerPage, $labOffset);
        $totalLabs = $this->laboratoryModel->countAll();
        $totalLabPages = max((int) ceil($totalLabs / $itemsPerPage), 1);

        /* ===============================
       EQUIPMENTS (Paginated)
    =============================== */

        $allEquipments = $this->equipmentModel->getAllWithLaboratory($itemsPerPage, $equipmentOffset);
        $totalEquipments = $this->equipmentModel->countAll();
        $totalEquipmentPages = max((int) ceil($totalEquipments / $itemsPerPage), 1);

        // Group equipments by lab
        $equipmentsGrouped = [];
        foreach ($allEquipments as $equipment) {
            $equipmentsGrouped[$equipment['laboratory_id']][] = $equipment;
        }

        foreach ($labs as &$lab) {
            $lab['equipments'] = $equipmentsGrouped[$lab['id']] ?? [];
        }
        unset($lab);

        // ===== REPORTS (NO PAGINATION) =====
        $reports = $this->reportsModel->getAll(1000, 0);

        // ===== BORROW REQUESTS (NO PAGINATION) =====
        $borrowRequests = $this->borrowRequestModel->getAll(1000, 0);

        /* ===============================
                    VIEW
        =============================== */

        $this->view('admin/laboratory/index', [
            'title'                => 'Laboratories | LAB-APP',
            'user'                 => $this->userModel->findById($userId),
            'users'                => $this->userModel->all(),
            'laboratories'         => $labs,

            // Lab pagination
            'currentLabPage'       => $labPage,
            'totalLabPages'        => $totalLabPages,

            // Equipment pagination
            'currentEquipmentPage' => $equipmentPage,
            'totalEquipmentPages'  => $totalEquipmentPages,

            // Just fetched
            'reports'              => $reports,
            'borrowRequests'       => $borrowRequests,
        ]);
    }
    /**
     * Create laboratory
     */
    public function create(): void
    {
        Auth::requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?url=laboratory-index");
            exit;
        }

        $name           = trim($_POST['name'] ?? '');
        $assignedUserId = $_POST['assigned_user_id'] ?: null;
        $location       = trim($_POST['location'] ?? '');
        $capacity       = (int) ($_POST['capacity'] ?? 0);
        $status         = $_POST['status'] ?? 'active';

        if (empty($name)) {
            $_SESSION['error'] = "Laboratory name is required.";
            header("Location: index.php?url=laboratory-index");
            exit;
        }

        try {
            $this->laboratoryModel->begin();

            $this->laboratoryModel->create([
                'name'             => $name,
                'assigned_user_id' => $assignedUserId,
                'location'         => $location,
                'capacity'         => $capacity,
                'status'           => $status,
                'availability'     => 1,
                'created_by'       => $_SESSION['user']['id']
            ]);

            $this->laboratoryModel->commit();
            $_SESSION['success'] = "Laboratory '{$name}' created successfully!";
        } catch (Exception $e) {
            $this->laboratoryModel->rollback();
            $_SESSION['error'] = "Failed to create laboratory.";
        }

        header("Location: index.php?url=laboratory-index");
        exit;
    }

    /**
     * Update laboratory
     */
    public function update(): void
    {
        Auth::requireAdmin();

        $labId          = (int) ($_POST['lab_id'] ?? 0);
        $name           = trim($_POST['name'] ?? '');
        $assignedUserId = $_POST['assigned_user_id'] ?: null;
        $location       = trim($_POST['location'] ?? '');
        $capacity       = (int) ($_POST['capacity'] ?? 0);
        $status         = $_POST['status'] ?? 'active';

        if (!$labId || empty($name)) {
            $_SESSION['error'] = "Invalid laboratory data.";
            header("Location: index.php?url=laboratory-index");
            exit;
        }

        try {
            $this->laboratoryModel->update($labId, [
                'name'             => $name,
                'assigned_user_id' => $assignedUserId,
                'location'         => $location,
                'capacity'         => $capacity,
                'status'           => $status
            ]);

            $_SESSION['success'] = "Laboratory updated successfully!";
        } catch (Exception $e) {
            $_SESSION['error'] = "Failed to update laboratory.";
        }

        header("Location: index.php?url=laboratory-index");
        exit;
    }

    /**
     * Delete laboratory
     */
    public function delete(): void
    {
        Auth::requireAdmin();

        $labId = (int) ($_POST['lab_id'] ?? 0);

        if (!$labId) {
            $_SESSION['error'] = "Invalid laboratory ID.";
            header("Location: index.php?url=laboratory-index");
            exit;
        }

        try {
            $this->laboratoryModel->begin();
            $this->laboratoryModel->delete($labId);
            $this->laboratoryModel->commit();

            $_SESSION['success'] = "Laboratory deleted successfully!";
        } catch (Exception $e) {
            $this->laboratoryModel->rollback();
            $_SESSION['error'] = "Failed to delete laboratory.";
        }

        header("Location: index.php?url=laboratory-index");
        exit;
    }
}
