<div class="overflow-x-auto bg-white shadow-xl rounded-lg border border-gray-100 p-2">
    <?php require_once __DIR__ . '/../../partials/notif.php'; ?>
    
    <div class="w-full flex justify-center items-center">
        <h1 class="text-3xl w-[150px] font-bold text-gray-800">Laboratories/Rooms</h1>
    </div>
    <div class="flex justify-end items-end">
        <button class="btn btn-primary text-xs py-1 px-1 w-20" data-bs-toggle="modal" data-bs-target="#createLaboratoryModal">
            ➕ Create
        </button>
    </div>

    <table class="min-w-full table-auto border-collapse text-sm">
        <thead class="bg-blue-100 uppercase font-bold text-xs">
            <tr>
                <th class="px-2 py-1 text-left">Name</th>
                <th class="px-2 py-1 text-left">Assigned</th>
                <th class="px-2 py-1 text-left">Location</th>
                <th class="px-2 py-1 text-left">Capacity</th>
                <th class="px-2 py-1 text-left">Status</th>
                <th class="px-2 py-1 text-left">Equipments</th>
                <th class="px-2 py-1 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="bg-white">
            <?php foreach ($data['laboratories'] as $lab): ?>
                <tr class="border-b hover:bg-gray-50 text-xs">
                    <td class="px-2 py-1"><?= htmlspecialchars($lab['name']) ?></td>
                    <td class="px-2 py-1"><?= htmlspecialchars($lab['assigned_name'] ?? 'Not Assigned') ?></td>
                    <td class="px-2 py-1"><?= htmlspecialchars($lab['location']) ?></td>
                    <td class="px-2 py-1"><?= (int)$lab['capacity'] ?></td>
                    <td class="px-2 py-1">
                        <span class="px-2 py-0.5 text-white <?= $lab['status'] === 'active' ? 'bg-green-500' : 'bg-red-500' ?> rounded-full text-[10px]">
                            <?= ucfirst($lab['status']) ?>
                        </span>
                    </td>
                    <td class="px-2 py-1">
                        <?php if (!empty($lab['equipments'])): ?>
                            <ul class="list-disc pl-4 space-y-0.5">
                                <?php foreach ($lab['equipments'] as $eq): ?>
                                    <li><?= htmlspecialchars($eq['name']) ?> (<?= (int)$eq['quantity'] ?>)</li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            None
                        <?php endif; ?>
                    </td>
                    <td class="py-1 flex w-full justify-center gap-1">
                        <button class="btn btn-warning text-white bg-yellow-500 hover:bg-yellow-600 py-0.5 w-16 text-[10px] rounded-md shadow-sm"
                            data-bs-toggle="modal" data-bs-target="#editLaboratoryModal<?= $lab['id']; ?>">
                            Edit
                        </button>

                        <form action="index.php?url=admin-laboratory-delete" method="POST" onsubmit="return confirm('Are you sure?');">
                            <input type="hidden" name="lab_id" value="<?= $lab['id'] ?>">
                            <button type="submit" class="btn btn-danger bg-red-500 hover:bg-red-600 text-white py-0.5 w-16 text-[10px] rounded-md shadow-sm">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>

                <?php require __DIR__ . '/edit-laboratory-modal.php'; ?>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/pagination.php'; ?>