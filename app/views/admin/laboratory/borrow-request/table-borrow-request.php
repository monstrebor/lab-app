<div class="overflow-x-auto bg-white shadow-xl rounded-lg border border-gray-100 p-2 mt-6">
    <?php require_once __DIR__ . '/../../../partials/notif.php'; ?>

    <div class="w-full flex justify-center items-center">
        <h1 class="text-3xl w-[280px] font-bold text-gray-800">Borrow Requests</h1>
    </div>

    <table class="min-w-full table-auto border-collapse text-sm mt-2">
        <thead class="bg-blue-100 uppercase font-bold text-xs">
            <tr>
                <th class="px-2 py-1 text-left">Equipment</th>
                <th class="px-2 py-1 text-left">Laboratory</th>
                <th class="px-2 py-1 text-left">Requested By</th>
                <th class="px-2 py-1 text-left">Quantity</th>
                <th class="px-2 py-1 text-left">Status</th>
                <th class="px-2 py-1 text-left">Requested At</th>
                <th class="px-2 py-1 text-left">Actions</th>
            </tr>
        </thead>

        <tbody class="bg-white">
            <?php if (!empty($borrowRequests)): ?>
                <?php foreach ($borrowRequests as $request): ?>
                    <tr class="border-b hover:bg-gray-50 text-xs">
                        <td class="px-2 py-1"><?= htmlspecialchars($request['equipment_name']) ?></td>
                        <td class="px-2 py-1"><?= htmlspecialchars($request['laboratory_name']) ?></td>
                        <td class="px-2 py-1"><?= htmlspecialchars($request['requested_by_name'] ?? 'N/A') ?></td>
                        <td class="px-2 py-1"></td>
                        <td class="px-2 py-1"><?= ucfirst(htmlspecialchars($request['status'])) ?></td>
                        <td class="px-2 py-1"><?= htmlspecialchars($request['created_at']) ?></td>
                        <td class="py-1 flex w-full justify-center gap-1">
                            <button class="btn btn-warning text-white bg-yellow-500 hover:bg-yellow-600 py-0.5 w-16 text-[10px] rounded-md shadow-sm">
                                Approve
                            </button>

                            <form action="index.php?url=admin-borrow-delete" method="POST" onsubmit="return confirm('Are you sure?');">
                                <input type="hidden" name="borrow_id" value="<?= $request['id'] ?>">
                                <button type="submit"
                                    class="btn btn-danger bg-red-500 hover:bg-red-600 text-white py-0.5 w-16 text-[10px] rounded-md shadow-sm">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center py-4 text-gray-500">No borrow requests found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>