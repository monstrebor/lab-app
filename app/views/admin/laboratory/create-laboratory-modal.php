<div class="modal fade" id="createLaboratoryModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="modal-header flex justify-between items-center border-b border-gray-200 p-4">
                <h5 class="modal-title text-lg font-semibold text-gray-800">Create New Laboratory</h5>
                <button type="button"
                    class="btn btn-danger flex items-center justify-center w-10 h-10 rounded-md text-white text-2xl hover:bg-red-700"
                    data-bs-dismiss="modal"
                    aria-label="Close">
                    &times;
                </button>
            </div>

            <form action="index.php?url=admin-laboratory-store" method="POST">
                <div class="modal-body">

                    <div class="form-group mb-3">
                        <label>Laboratory Name</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>

                    <div class="form-group mb-3">
                        <label>Assigned Professor</label>
                        <select class="form-control" name="assigned_user_id" required>
                            <option value="" selected>-- Select User --</option>
                            <?php foreach ($users as $u): ?>
                                <option value="<?= $u['id'] ?>" <?= isset($lab['assigned_user_id']) && $lab['assigned_user_id'] == $u['id'] ? '' : '' ?>>
                                    <?= htmlspecialchars($u['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label>Location</label>
                        <input type="text" class="form-control" name="location" required>
                    </div>

                    <div class="form-group mb-3">
                        <label>Laboratory/Room Capacity</label>
                        <input type="number" class="form-control" name="capacity" required>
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
                        Create
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>