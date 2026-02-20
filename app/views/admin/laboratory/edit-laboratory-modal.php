<div class="modal fade" id="editLaboratoryModal<?php echo $lab['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="editLaboratoryModalLabel<?php echo $lab['id']; ?>" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editLaboratoryModalLabel<?php echo $lab['id']; ?>">Edit Laboratory: <?php echo $lab['name']; ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="index.php?action=laboratory-update" method="POST">
                <input type="hidden" name="lab_id" value="<?php echo $lab['id']; ?>">

                <div class="modal-body">
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" class="form-control" name="name" value="<?php echo $lab['name']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="assigned">Assigned</label>
                        <input type="text" class="form-control" name="assigned" value="<?php echo $lab['assigned_name']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="location">Location</label>
                        <input type="text" class="form-control" name="location" value="<?php echo $lab['location']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="capacity">Capacity</label>
                        <input type="number" class="form-control" name="capacity" value="<?php echo $lab['capacity']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select class="form-control" name="status" required>
                            <option value="active" <?php echo $lab['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo $lab['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>