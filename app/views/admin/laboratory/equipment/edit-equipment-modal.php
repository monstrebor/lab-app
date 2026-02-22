<div class="modal fade" id="editEquipmentModal<?= $eq['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="editEquipmentModalLabel<?= $eq['id']; ?>" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header flex justify-between items-center border-b border-gray-200 p-4">
                <h5 class="modal-title text-lg font-semibold text-gray-800">Edit Equipment</h5>
                <button type="button"
                    class="btn btn-danger flex items-center justify-center w-10 h-10 rounded-md text-white text-2xl hover:bg-red-700"
                    data-bs-dismiss="modal"
                    aria-label="Close">
                    &times;
                </button>
            </div>

            <!-- Modal Form -->
            <form action="index.php?url=admin-equipment-update" method="POST">
                <input type="hidden" name="equipment_id" value="<?= $eq['id']; ?>">

                <div class="modal-body space-y-3">

                    <div class="form-group">
                        <label class="form-label">Equipment Name</label>
                        <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($eq['name']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Quantity</label>
                        <input type="number" class="form-control" name="quantity" min="1" value="<?= (int)$eq['quantity']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Laboratory</label>
                        <select class="form-control" name="laboratory_id" required>
                            <option value="">-- Select Laboratory --</option>
                            <?php foreach ($data['laboratories'] as $lab): ?>
                                <option value="<?= $lab['id']; ?>" <?= $eq['laboratory_id'] == $lab['id'] ? 'selected' : ''; ?>>
                                    <?= htmlspecialchars($lab['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group text-sm">
                        <label class="form-label d-block font-semibold mb-2">Status</label>
                        <div class="flex gap-4">
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" name="status" value="Available"
                                    class="form-check-input h-5 w-5 mr-2"
                                    <?= $eq['status'] === 'Available' ? 'checked' : ''; ?>>
                                <span class="text-gray-800 font-medium">Available</span>
                            </label>
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" name="status" value="Borrowed"
                                    class="form-check-input h-5 w-5 mr-2"
                                    <?= $eq['status'] === 'Borrowed' ? 'checked' : ''; ?>>
                                <span class="text-gray-800 font-medium">Borrowed</span>
                            </label>
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" name="status" value="Under Maintenance"
                                    class="form-check-input h-5 w-5 mr-2"
                                    <?= $eq['status'] === 'Under Maintenance' ? 'checked' : ''; ?>>
                                <span class="text-gray-800 font-medium">Maintenance</span>
                            </label>
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" name="status" value="Damaged"
                                    class="form-check-input h-5 w-5 mr-2"
                                    <?= $eq['status'] === 'Damaged' ? 'checked' : ''; ?>>
                                <span class="text-gray-800 font-medium">Damaged</span>
                            </label>
                        </div>
                    </div>

                </div>

                <!-- Modal Footer -->
                <div class="modal-footer flex justify-end w-full">
                    <button type="button" class="btn btn-danger w-[100px]" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-primary w-[100px]">
                        Save
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>