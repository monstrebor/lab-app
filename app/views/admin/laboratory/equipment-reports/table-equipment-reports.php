<div class="overflow-x-auto bg-white shadow-xl rounded-lg border border-gray-100 p-2 mt-6">
    <?php require_once __DIR__ . '/../../../partials/notif.php'; ?>

    <div class="w-full flex justify-center items-center">
        <h1 class="text-3xl w-[280px] font-bold text-gray-800">Maintenance / Damage Reports</h1>
    </div>

    <div class="flex justify-end items-end mb-2">
        <button class="btn btn-primary text-xs py-1 px-1 w-24"
            data-bs-toggle="modal"
            data-bs-target="#createReportModal">
            ➕ Report
        </button>
    </div>

    <table class="min-w-full table-auto border-collapse text-sm">
        <thead class="bg-blue-100 uppercase font-bold text-xs">
            <tr>
                <th class="px-2 py-1 text-left">Equipment</th>
                <th class="px-2 py-1 text-left">Laboratory</th>
                <th class="px-2 py-1 text-left">Description</th>
                <th class="px-2 py-1 text-left">Reported By</th>
                <th class="px-2 py-1 text-left">Issue</th>
                <th class="px-2 py-1 text-left">Date Reported</th>
                <th class="px-2 py-1 text-left">Actions</th>
            </tr>
        </thead>

        <tbody class="bg-white">
            <?php if (!empty($reports)): ?>
                <?php foreach ($reports as $report): ?>
                    <tr class="border-b hover:bg-gray-50 text-xs">

                        <td class="px-2 py-1">
                            <?= htmlspecialchars($report['equipment_name']) ?>
                        </td>

                        <td class="px-2 py-1">
                            <?= htmlspecialchars($report['laboratory_name']) ?>
                        </td>

                        <td class="px-2 py-1">
                            <?= htmlspecialchars($report['description']) ?>
                        </td>

                        <td class="px-2 py-1">
                            <?= htmlspecialchars($report['reported_by_name'] ?? 'N/A') ?>
                        </td>

                        <td class="px-2 py-1">
                            <?= htmlspecialchars(ucfirst($report['report_type'])) ?>
                        </td>

                        <td class="px-2 py-1">
                            <?= htmlspecialchars($report['date_reported']) ?>
                        </td>

                        <td class="py-1 flex w-full justify-center gap-1">
                            <button class="btn btn-primary text-white bg-blue-500 hover:bg-blue-600 py-0.5 w-16 text-[10px] rounded-md shadow-sm">
                                View
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center py-4 text-gray-500">No reports found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>