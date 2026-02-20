<div class="flex-grow-1 ml-16 transition-all">
    <?php require_once __DIR__ . '/../../partials/sidebar.php'; ?>
    <?php require_once __DIR__ . '/../../partials/navbar.php'; ?>

    <main class="bg-gray-100 p-6">
        <div class="flex justify-between items-center ">
            <h1 class="text-3xl font-semibold text-gray-800"><?php echo $data['title']; ?></h1>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createLaboratoryModal">➕ Create</button>
        </div>
        <div class="overflow-x-auto bg-white shadow-xl rounded-lg border border-gray-200">
            <?php require_once __DIR__ . '/../../partials/notif.php'; ?>
            <table class="min-w-full table-auto border-collapse">
                <thead class="bg-blue-100 uppercase font-bold text-lg">
                    <tr>
                        <th class="px-4 py-2 text-left text-sm text-gray-600 font-medium">Name</th>
                        <th class="px-4 py-2 text-left text-sm text-gray-600 font-medium">Assigned</th>
                        <th class="px-4 py-2 text-left text-sm text-gray-600 font-medium">Location</th>
                        <th class="px-4 py-2 text-left text-sm text-gray-600 font-medium">Capacity</th>
                        <th class="px-4 py-2 text-left text-sm text-gray-600 font-medium">Status</th>
                        <th class="px-4 py-2 text-left text-sm text-gray-600 font-medium">Equipments</th>
                        <th class="px-4 py-2 text-left text-sm text-gray-600 font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white">
                    <?php foreach ($data['laboratories'] as $lab): ?>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-4 py-3 text-sm"><?php echo $lab['name']; ?></td>
                            <td><?php echo htmlspecialchars($lab['assigned_name'] ?? 'Not Assigned'); ?></td>
                            <td class="px-4 py-3 text-sm"><?php echo $lab['location']; ?></td>
                            <td class="px-4 py-3 text-sm"><?php echo $lab['capacity']; ?></td>
                            <td class="px-4 py-3 text-sm">
                                <span class="px-3 py-1 text-white <?php echo $lab['status'] == 'active' ? 'bg-green-500' : 'bg-red-500'; ?> rounded-full text-xs">
                                    <?php echo ucfirst($lab['status']); ?>
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm">
                                <ul class="space-y-1 text-xs">
                                    <?php foreach ($data['equipments'][$lab['id']] as $equipment): ?>
                                        <li class="text-gray-600"><?php echo $equipment['name']; ?> (<?php echo $equipment['quantity']; ?>)</li>
                                    <?php endforeach; ?>
                                </ul>
                            </td>
                            <td class="px-4 py-3 flex gap-2 text-sm">
                                <button class="btn btn-warning text-white bg-yellow-500 hover:bg-yellow-600 py-1.5 px-3 text-xs rounded-md shadow-md" data-bs-toggle="modal" data-bs-target="#editLaboratoryModal<?php echo $lab['id']; ?>">
                                    Edit
                                </button>

                                <form action="delete-laboratory.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this laboratory?');">
                                    <input type="hidden" name="lab_id" value="<?php echo $lab['id']; ?>">
                                    <button type="submit" class="btn btn-danger bg-red-500 hover:bg-red-600 text-white py-1.5 px-3 text-xs rounded-md shadow-md">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <?php require_once __DIR__ . '/edit-laboratory-modal.php'; ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php require_once __DIR__ . '/pagination.php'; ?>
    </main>
</div>

<?php require_once __DIR__ . '/create-laboratory-modal.php'; ?>