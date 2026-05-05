<div class="modal fade" id="editQtyModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" action="update_movement_quantity.php" class="modal-content">
      <div class="modal-header">
        <h4>Editar cantidad</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="movement_id" id="eq_id">
        <input type="number" name="quantity" id="eq_qty" class="form-control" min="1" required>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-success">Guardar</button>
        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
      </div>
    </form>
  </div>
</div>
