<div class="modal fade" id="createLaboratoryModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Create New Laboratory</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <form action="index.php?action=laboratory-store" method="POST">
                <div class="modal-body">

                    <div class="form-group mb-3">
                        <label>Name</label>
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
                        <label>Capacity</label>
                        <input type="number" class="form-control" name="capacity" required>
                    </div>

                    <div class="form-group mb-3">
                        <label>Status</label>
                        <div>
                            <label class="me-3">
                                <input type="radio" name="status" value="active" checked>
                                Active
                            </label>

                            <label>
                                <input type="radio" name="status" value="inactive">
                                Inactive
                            </label>
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                    <button type="submit" class="btn btn-primary">
                        Create Laboratory
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>