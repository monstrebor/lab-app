<div class="modal fade" id="editLaboratoryModal<?php echo $lab['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="editLaboratoryModalLabel<?php echo $lab['id']; ?>" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header flex justify-between items-center border-b border-gray-200 p-4">
                <h5 class="modal-title text-lg font-semibold text-gray-800">Edit Laboratory</h5>
                <button type="button"
                    class="btn btn-danger flex items-center justify-center w-10 h-10 rounded-md text-white text-2xl hover:bg-red-700"
                    data-bs-dismiss="modal"
                    aria-label="Close">
                    &times;
                </button>
            </div>
            <form action="index.php?url=admin-laboratory-update" method="POST">
                <input type="hidden" name="lab_id" value="<?= $lab['id']; ?>">

                <div class="modal-body space-y-3">
                    <div class="form-group">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($lab['name']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="assigned_user_id" class="form-label">Assigned User</label>
                        <select class="form-control" name="assigned_user_id">
                            <option value="">Not Assigned</option>
                            <?php foreach ($data['users'] as $user): ?>
                                <option value="<?= $user['id']; ?>" <?= ($lab['assigned_user_id'] ?? null) == $user['id'] ? 'selected' : ''; ?>>
                                    <?= htmlspecialchars($user['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="location" class="form-label">Location</label>
                        <input type="text" class="form-control" name="location" value="<?= htmlspecialchars($lab['location']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="capacity" class="form-label">Capacity</label>
                        <input type="number" class="form-control" name="capacity" value="<?= (int)$lab['capacity']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label d-block font-semibold mb-2">Status</label>
                        <div class="flex gap-4">
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" name="status" value="active"
                                    class="form-check-input h-5 w-5 mr-2"
                                    id="statusActive<?= $lab['id']; ?>"
                                    <?= $lab['status'] === 'active' ? 'checked' : ''; ?>>
                                <span class="text-gray-800 font-medium">Active</span>
                            </label>

                            <label class="flex items-center cursor-pointer">
                                <input type="radio" name="status" value="inactive"
                                    class="form-check-input h-5 w-5 mr-2"
                                    id="statusInactive<?= $lab['id']; ?>"
                                    <?= $lab['status'] === 'inactive' ? 'checked' : ''; ?>>
                                <span class="text-gray-800 font-medium">Inactive</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="modal-footer flex justify-end w-full">
                    <button type="button" class="btn btn-danger w-[100px]" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-primary w-[100px]">
                        Edit
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>