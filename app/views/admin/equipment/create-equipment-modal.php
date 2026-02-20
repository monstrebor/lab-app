<div class="modal fade" id="createModal" tabindex="-1" role="dialog" aria-labelledby="createModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createModalLabel">Create New Equipment</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="create_equipment.php" method="POST">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="equipmentName">Equipment Name</label>
                        <input type="text" class="form-control" id="equipmentName" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="equipmentQuantity">Quantity</label>
                        <input type="number" class="form-control" id="equipmentQuantity" name="quantity" required>
                    </div>
                    <div class="form-group">
                        <label for="laboratoryId">Laboratory</label>
                        <select class="form-control" id="laboratoryId" name="laboratory_id" required>
                            <?php foreach ($data['laboratories'] as $lab): ?>
                                <option value="<?php echo $lab['id']; ?>"><?php echo $lab['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Create</button>
                </div>
            </form>
        </div>
    </div>
</div>