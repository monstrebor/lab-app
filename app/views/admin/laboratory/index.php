<div class="flex-grow-1 ml-16 transition-all">

    <?php require_once __DIR__ . '/../../partials/sidebar.php'; ?>
    <?php require_once __DIR__ . '/../../partials/navbar.php'; ?>

    <main class="bg-gray-100 p-6 space-y-6">
        <div class="w-full bg-white shadow-xl rounded-lg border border-gray-200 p-4">
            <?php require_once __DIR__ . '/table-laboratory.php'; ?>
        </div>

        <div class="w-full grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="w-full bg-white shadow-xl rounded-lg border border-gray-200 p-4 overflow-x-auto">
                <?php require_once __DIR__ . '/equipment/table-equipment.php'; ?>
            </div>
            <div class="bg-white shadow-xl rounded-lg border border-gray-200 p-4 overflow-x-auto">
                <?php require_once __DIR__ . '/equipment-reports/table-equipment-reports.php'; ?>
            </div>
        </div>
        <div class="bg-white shadow-xl rounded-lg border border-gray-200 p-4 overflow-x-auto">
            <h2 class="text-xl font-semibold text-gray-700 mb-4">Borrow Requests</h2>
            <?php require_once __DIR__ . '/borrow-request/table-borrow-request.php'; ?>
        </div>
    </main>
</div>

<?php require_once __DIR__ . '/create-laboratory-modal.php'; ?>
<?php require_once __DIR__ . '/equipment/create-equipment-modal.php'; ?>