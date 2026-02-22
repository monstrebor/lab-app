<div class="modal fade" id="createEquipmentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header flex justify-between items-center border-b border-gray-200 p-4">
                <h5 class="modal-title text-lg font-semibold text-gray-800">Create New Equipment</h5>
                <button type="button"
                    class="btn btn-danger flex items-center justify-center w-10 h-10 rounded-md text-white text-2xl hover:bg-red-700"
                    data-bs-dismiss="modal"
                    aria-label="Close">
                    &times;
                </button>
            </div>

            <form action="index.php?url=admin-equipment-store" method="POST">
                <div class="modal-body">

                    <div class="form-group">
                        <label>Equipment Name</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>

                    <div class="form-group">
                        <label>Quantity</label>
                        <input type="number" class="form-control" name="quantity" min="1" required>
                    </div>

                    <div class="form-group">
                        <label>Laboratory</label>
                        <select class="form-control" name="laboratory_id" required>
                            <option value="">-- Select Laboratory --</option>
                            <?php foreach ($data['laboratories'] as $lab): ?>
                                <option value="<?= $lab['id']; ?>">
                                    <?= htmlspecialchars($lab['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select class="form-control" name="status" required>
                            <option value="Available">Available</option>
                            <option value="Borrowed">Borrowed</option>
                            <option value="Under Maintenance">Under Maintenance</option>
                            <option value="Damaged">Damaged</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer flex justify-end w-full">
                    <button type="button" class="btn btn-danger w-[100px]" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-primary w-[100px]">
                        Create
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>