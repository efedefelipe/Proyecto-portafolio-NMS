<?php
  $page_title = 'Historial de Movimientos';
  require_once('includes/load.php');
  page_require_level(2);

  if (session_status() === PHP_SESSION_NONE) { session_start(); }
  if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
  }

  $msg = $session->msg();

  $sql = "SELECT 
            m.id,
            m.product_id,
            m.quantity,
            m.type,
            m.date,
            m.memo,
            m.lot_number,
            m.expiry_date,
            m.location,
            p.name AS product,
            p.product_code AS product_code,
            u.name AS user
          FROM stock_movements m
          LEFT JOIN products p ON m.product_id = p.id
          LEFT JOIN users u ON m.user_id = u.id
          ORDER BY m.date DESC";

  $movements = find_by_sql($sql);
  if(!is_array($movements)) { $movements = array(); }
?>

<?php include_once('layouts/header.php'); ?>

<style>
body { background-color:#f0f2f5; font-family:'Poppins',sans-serif; }

.card-modern{
  background:#fff;
  border-radius:12px;
  box-shadow:0 4px 12px rgba(0,0,0,.05);
  margin-top:20px;
  overflow:hidden;
}

.header-modern{
  padding:18px 20px;
  border-bottom:1px solid #eee;
  display:flex;
  justify-content:space-between;
  align-items:center;
}

.table-modern{ width:100%; margin-bottom:0; }

.table-modern thead th{
  background:#fdfdfd;
  color:#888;
  text-transform:uppercase;
  font-size:11px;
  padding:4px 8px!important;
  border:none!important;
  white-space:nowrap;
}

.table-modern tbody td{
  vertical-align:middle!important;
  padding:4px 4px!important;
  font-size:13px;
  border-bottom:1px solid #f6f6f6;
  white-space:nowrap;
}

.badge-mov{
  padding:4px 8px;
  border-radius:4px;
  font-size:10px;
  font-weight:700;
  text-transform:uppercase;
  display:inline-block;
}

.badge-entrada{ background:#e8f5e9; color:#2e7d32; }
.badge-salida{ background:#ffebee; color:#c62828; }
.badge-demo{ background:#e3f2fd; color:#1565c0; }

.badge-click{
  border:0;
  background:transparent;
  cursor:pointer;
  padding:0;
}
.badge-click:focus{ outline:none; }

.code-pill{
  padding:2px 8px;
  border-radius:999px;
  background:#eef2ff;
  color:#3730a3;
  font-size:11px;
  font-weight:700;
  border:1px solid #e0e7ff;
}

.memo-wrap{
  display:flex;
  align-items:center;
  gap:6px;
}

.memo-text{
  max-width:260px;
  overflow:hidden;
  text-overflow:ellipsis;
  white-space:nowrap;
}

.memo-edit{
  border:0;
  background:transparent;
  padding:2px 4px;
  cursor:pointer;
  color:#999;
  font-size:12px;
  opacity:.55;
  border-radius:6px;
}

.memo-edit:hover{
  color:#222;
  opacity:1;
  background:#f3f4f6;
}
</style>

<div class="row">
  <div class="col-md-12"><?php echo display_msg($msg); ?></div>
</div>

<div class="card-modern">
  <div class="header-modern">
    <h3 style="margin:0;font-weight:600;">Historial</h3>
    <div>
      <a href="export_movements.php" class="btn btn-success btn-sm">
        <i class="glyphicon glyphicon-download-alt"></i> Excel
      </a>
      <a href="add_movement.php" class="btn btn-primary btn-sm">
        <i class="glyphicon glyphicon-plus"></i> Nuevo Movimiento
      </a>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table table-modern">
      <thead>
        <tr>
          <th>#</th>
          <th>Fecha</th>
          <th>Usuario</th>
          <th>Código</th>
          <th>Producto</th>
          <th>Lote</th>
          <th>Venc.</th>
          <th class="text-center">Tipo</th>
          <th class="text-center">Cant.</th>
          <th>Comentario</th>
          <th class="text-center">Acción</th>
        </tr>
      </thead>
      <tbody>

<?php foreach($movements as $mov):
  $memo_attr = htmlspecialchars($mov['memo'] ?? '', ENT_QUOTES, 'UTF-8');

  $vence = '—';
  if (!empty($mov['expiry_date']) && $mov['expiry_date'] !== '0000-00-00') {
    $vence = date('d/m/Y', strtotime($mov['expiry_date']));
  }

  $type = $mov['type'];
  $type_class = 'badge-salida';
  if ($type === 'entrada') $type_class = 'badge-entrada';
  else if ($type === 'demo') $type_class = 'badge-demo';

  $lot_attr = htmlspecialchars($mov['lot_number'] ?? '', ENT_QUOTES, 'UTF-8');
  $expiry_attr = htmlspecialchars($mov['expiry_date'] ?? '', ENT_QUOTES, 'UTF-8');
?>
<tr>
  <td><?php echo count_id(); ?></td>

  <td>
    <span style="font-weight:600;color:#555;">
      <?php echo date('d/m/Y', strtotime($mov['date'])); ?>
    </span>
    <span style="color:#999;font-size:11px;margin-left:4px;">
      <?php echo date('H:i', strtotime($mov['date'])); ?>
    </span>
  </td>

  <td><?php echo remove_junk($mov['user']); ?></td>

  <td>
    <?php if(!empty($mov['product_code'])): ?>
      <span class="code-pill"><?php echo remove_junk($mov['product_code']); ?></span>
    <?php else: ?>
      —
    <?php endif; ?>
  </td>

  <td><strong><?php echo remove_junk($mov['product']); ?></strong></td>

  <td>
    <button
      type="button"
      class="btn btn-xs btn-default edit-lot-exp"
      data-toggle="modal"
      data-target="#editLotExpModal"
      data-id="<?php echo (int)$mov['id']; ?>"
      data-lot="<?php echo $lot_attr; ?>"
      data-expiry="<?php echo $expiry_attr; ?>"
    >
      <?php echo !empty($mov['lot_number']) ? remove_junk($mov['lot_number']) : '—'; ?>
    </button>
  </td>

  <td>
    <button
      type="button"
      class="btn btn-xs btn-default edit-lot-exp"
      data-toggle="modal"
      data-target="#editLotExpModal"
      data-id="<?php echo (int)$mov['id']; ?>"
      data-lot="<?php echo $lot_attr; ?>"
      data-expiry="<?php echo $expiry_attr; ?>"
    >
      <?php echo $vence; ?>
    </button>
  </td>

  <td class="text-center">
    <?php if ($type === 'demo'): ?>
      <button
        type="button"
        class="badge-mov <?php echo $type_class; ?> badge-click"
        data-toggle="modal"
        data-target="#returnModal"
        data-movement-id="<?php echo (int)$mov['id']; ?>"
        data-product-id="<?php echo (int)$mov['product_id']; ?>"
        data-max="<?php echo (int)$mov['quantity']; ?>"
        data-product="<?php echo htmlspecialchars($mov['product'], ENT_QUOTES, 'UTF-8'); ?>"
        data-lot="<?php echo htmlspecialchars($mov['lot_number'], ENT_QUOTES, 'UTF-8'); ?>"
        data-expiry="<?php echo htmlspecialchars($mov['expiry_date'], ENT_QUOTES, 'UTF-8'); ?>"
        data-location="<?php echo htmlspecialchars($mov['location'], ENT_QUOTES, 'UTF-8'); ?>"
      >
        <?php echo strtoupper($type); ?>
      </button>
    <?php else: ?>
      <span class="badge-mov <?php echo $type_class; ?>"><?php echo strtoupper($type); ?></span>
    <?php endif; ?>
  </td>

  <td class="text-center">
    <button
      type="button"
      class="btn btn-xs btn-default edit-qty"
      data-toggle="modal"
      data-target="#editQtyModal"
      data-id="<?php echo (int)$mov['id']; ?>"
      data-qty="<?php echo (int)$mov['quantity']; ?>"
    >
      <?php echo (int)$mov['quantity']; ?>
    </button>
  </td>

  <td>
    <div class="memo-wrap">
      <span class="memo-text" title="<?php echo $memo_attr; ?>">
        <?php echo ($mov['memo'] !== null && $mov['memo'] !== '') ? remove_junk($mov['memo']) : '—'; ?>
      </span>

      <button
        type="button"
        class="memo-edit"
        data-toggle="modal"
        data-target="#editMemoModal"
        data-id="<?php echo (int)$mov['id']; ?>"
        data-memo="<?php echo $memo_attr; ?>"
        title="Editar comentario">
        <i class="glyphicon glyphicon-pencil"></i>
      </button>
    </div>
  </td>

  <td class="text-center">
    <form method="post" action="delete_movements.php" style="display:inline;" onsubmit="return confirm('¿Eliminar este movimiento?');">
      <input type="hidden" name="id" value="<?php echo (int)$mov['id']; ?>">
      <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
      <button type="submit" class="btn btn-xs btn-danger">
        <i class="glyphicon glyphicon-trash"></i>
      </button>
    </form>
  </td>
</tr>
<?php endforeach; ?>

<?php if(count($movements) === 0): ?>
<tr>
  <td colspan="11" class="text-center" style="padding:20px;color:#999;">No hay movimientos registrados.</td>
</tr>
<?php endif; ?>

      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="returnModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form method="post" action="return_stock.php" class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" style="font-weight:700;">Entrada rápida / Devolución</h4>
        <button type="button" class="close" data-dismiss="modal" style="font-size:26px;">&times;</button>
      </div>

      <div class="modal-body">
        <input type="hidden" name="movement_id" id="rm_movement_id">
        <input type="hidden" name="product_id" id="rm_product_id">

        <div class="form-group">
          <label>Producto</label>
          <input type="text" class="form-control" id="rm_product_name" readonly>
        </div>

        <div class="form-group">
          <label>Cantidad</label>
          <input type="number" min="1" class="form-control" name="qty" id="rm_qty" required>
          <small class="text-muted">Sugerido: <span id="rm_max"></span></small>
        </div>

        <div class="form-group">
          <label>Lote</label>
          <input type="text" class="form-control" name="lot_number" id="rm_lot">
        </div>

        <div class="form-group">
          <label>Vencimiento</label>
          <input type="date" class="form-control" name="expiry_date" id="rm_expiry">
        </div>

        <div class="form-group">
          <label>Ubicación</label>
          <input type="text" class="form-control" name="location" id="rm_location">
        </div>

        <div class="form-group">
          <label>Comentario</label>
          <textarea class="form-control" name="memo" rows="3" required></textarea>
        </div>
      </div>

      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Guardar entrada</button>
        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
      </div>
    </form>
  </div>
</div>

<div class="modal fade" id="editMemoModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form method="post" action="/nms/update_movement_memo.php" class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Editar comentario</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
      </div>

      <div class="modal-body">
        <input type="hidden" name="movement_id" id="em_movement_id">
        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
        <textarea name="memo" id="em_memo" class="form-control" rows="4" required></textarea>
      </div>

      <div class="modal-footer">
        <button type="submit" class="btn btn-success">Guardar</button>
        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
      </div>
    </form>
  </div>
</div>

<div class="modal fade" id="editQtyModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form method="post" action="update_movement_quantity.php" class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Editar cantidad</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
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

<div class="modal fade" id="editLotExpModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form method="post" action="update_movement_lot_expiry.php" class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Editar lote y vencimiento</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
      </div>

      <div class="modal-body">
        <input type="hidden" name="movement_id" id="le_id">

        <div class="form-group">
          <label>Lote</label>
          <input type="text" name="lot_number" id="le_lot" class="form-control">
        </div>

        <div class="form-group">
          <label>Vencimiento</label>
          <input type="date" name="expiry_date" id="le_expiry" class="form-control">
        </div>
      </div>

      <div class="modal-footer">
        <button type="submit" class="btn btn-success">Guardar</button>
        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
      </div>
    </form>
  </div>
</div>

<script>
document.addEventListener('click', function (e) {
  var btn = e.target.closest('.memo-edit');
  if (!btn) return;

  var id = btn.getAttribute('data-id') || '';
  var memo = btn.getAttribute('data-memo') || '';

  var idInput = document.getElementById('em_movement_id');
  var memoInput = document.getElementById('em_memo');

  if (idInput) idInput.value = id;
  if (memoInput) memoInput.value = memo;
});

document.addEventListener('hidden.bs.modal', function (e) {
  if (e.target && e.target.id === 'editMemoModal') {
    var idInput = document.getElementById('em_movement_id');
    var memoInput = document.getElementById('em_memo');
    if (idInput) idInput.value = '';
    if (memoInput) memoInput.value = '';
  }
}, true);

document.addEventListener('click', function (e) {
  var btn = e.target.closest('[data-target="#returnModal"]');
  if (!btn) return;

  var movementId = btn.getAttribute('data-movement-id') || '';
  var productId  = btn.getAttribute('data-product-id') || '';
  var max        = btn.getAttribute('data-max') || '';
  var product    = btn.getAttribute('data-product') || '';
  var lot        = btn.getAttribute('data-lot') || '';
  var expiry     = btn.getAttribute('data-expiry') || '';
  var location   = btn.getAttribute('data-location') || '';

  var el;

  el = document.getElementById('rm_movement_id'); if (el) el.value = movementId;
  el = document.getElementById('rm_product_id');  if (el) el.value = productId;
  el = document.getElementById('rm_product_name');if (el) el.value = product;
  el = document.getElementById('rm_max');         if (el) el.textContent = max;

  el = document.getElementById('rm_qty');
  if (el) { el.max = max; el.value = max; }

  el = document.getElementById('rm_lot');      if (el) el.value = lot;
  el = document.getElementById('rm_expiry');   if (el) el.value = expiry;
  el = document.getElementById('rm_location'); if (el) el.value = location;
});

document.addEventListener('click', function(e){
  var btn = e.target.closest('.edit-qty');
  if(!btn) return;
  var idEl = document.getElementById('eq_id');
  var qtyEl = document.getElementById('eq_qty');
  if (idEl) idEl.value = btn.getAttribute('data-id') || '';
  if (qtyEl) qtyEl.value = btn.getAttribute('data-qty') || '';
});

document.addEventListener('click', function(e){
  var btn = e.target.closest('.edit-lot-exp');
  if(!btn) return;

  var id = btn.getAttribute('data-id') || '';
  var lot = btn.getAttribute('data-lot') || '';
  var expiry = btn.getAttribute('data-expiry') || '';

  var idEl = document.getElementById('le_id');
  var lotEl = document.getElementById('le_lot');
  var expEl = document.getElementById('le_expiry');

  if (idEl) idEl.value = id;
  if (lotEl) lotEl.value = lot;
  if (expEl) expEl.value = (expiry === '0000-00-00') ? '' : expiry;
});
</script>

<?php include_once('layouts/footer.php'); ?>
