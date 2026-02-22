<div class="overflow-x-auto bg-white shadow-xl rounded-lg border border-gray-100 p-2 mt-6">
    <?php require_once __DIR__ . '/../../../partials/notif.php'; ?>

    <div class="w-full flex justify-center items-center">
        <h1 class="text-3xl w-[150px] font-bold text-gray-800">Equipment</h1>
    </div>
    <div class="flex justify-end items-end mb-2">
        <button class="btn btn-primary text-xs py-1 px-1 w-20" data-bs-toggle="modal" data-bs-target="#createEquipmentModal">
            ➕ Create
        </button>
    </div>

    <table class="min-w-full table-auto border-collapse text-sm">
        <thead class="bg-blue-100 uppercase font-bold text-xs">
            <tr>
                <th class="px-2 py-1 text-left">Name</th>
                <th class="px-2 py-1 text-left">Quantity</th>
                <th class="px-2 py-1 text-left">Laboratory</th>
                <th class="px-2 py-1 text-left">Laboratory</th>
                <th class="px-2 py-1 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="bg-white">
            <?php foreach ($laboratories as $lab): ?>
                <?php if (!empty($lab['equipments'])): ?>
                    <?php foreach ($lab['equipments'] as $eq): ?>
                        <tr class="border-b hover:bg-gray-50 text-xs">
                            <td class="px-2 py-1"><?= htmlspecialchars($eq['name']) ?></td>
                            <td class="px-2 py-1"><?= (int)$eq['quantity'] ?></td>
                            <td class="px-2 py-1"><?= htmlspecialchars($lab['name']) ?></td>
                            <td class="px-2 py-1">
                                <span class="px-2 py-0.5 text-white rounded-full text-[10px]
                            <?php echo match ($eq['status']) {
                                'Available'         => 'bg-green-500',
                                'Borrowed'          => 'bg-blue-500',
                                'Under Maintenance' => 'bg-yellow-500',
                                'Damaged'           => 'bg-red-500',
                                default             => 'bg-gray-500'
                            }; ?>">
                                    <?= htmlspecialchars($eq['status']) ?>
                                </span>
                            </td>
                            <td class="py-1 flex w-full justify-center gap-1">
                                <button class="btn btn-warning text-white bg-yellow-500 hover:bg-yellow-600 py-0.5 w-16 text-[10px] rounded-md shadow-sm"
                                    data-bs-toggle="modal" data-bs-target="#editEquipmentModal<?= $eq['id']; ?>">
                                    Edit
                                </button>

                                <form action="index.php?url=admin-equipment-delete" method="POST" style="display:inline-block;">
                                    <input type="hidden" name="equipment_id" value="<?= $eq['id']; ?>">
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                <?php require_once __DIR__ . '/edit-equipment-modal.php'; ?>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/equipment-pagination.php'; ?>