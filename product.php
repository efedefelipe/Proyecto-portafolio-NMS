<?php
  $page_title = 'Lista de productos';
  require_once('includes/load.php');
  page_require_level(2);

  $mode = (isset($_GET['mode']) && $_GET['mode'] === 'summary') ? 'summary' : 'detail';
  $q = isset($_GET['q']) ? remove_junk($db->escape($_GET['q'])) : '';

  // ✅ Mostrar stock: SYL* en cajas de 10, el resto en unidades (BD sigue en unidades)
  function formatear_stock($qty, $code){
    $qty  = (int)$qty;
    $code = trim((string)$code);

    if (stripos($code, 'SYL') === 0) {
      $pack = 10;
      $cajas  = intdiv($qty, $pack);
      $sobran = $qty % $pack;
      return [$cajas, $sobran, true];
    }

    return [$qty, 0, false];
  }

  if ($mode === 'summary') {

      $sql  = "SELECT
                MIN(p.id) AS id,
                p.product_code AS product_code,
                p.name,
                SUM(CAST(p.quantity AS UNSIGNED)) AS quantity,
                AVG(p.buy_price) AS buy_price,
                AVG(p.sale_price) AS sale_price,
                MIN(p.media_id) AS media_id,
                MAX(p.date) AS date,
                c.name AS categorie,
                m.file_name AS image
              FROM products p
              LEFT JOIN categories c ON p.categorie_id = c.id
              LEFT JOIN media m ON p.media_id = m.id
              WHERE 1=1 ";

      if (isset($_GET['location_filter']) && $_GET['location_filter'] !== '') {
          $filtro_bodega = remove_junk($db->escape($_GET['location_filter']));
          $sql .= " AND p.location = '{$filtro_bodega}' ";
      }

      if (!empty($q)) {
          $sql .= " AND (p.name LIKE '%{$q}%' OR p.product_code LIKE '%{$q}%') ";
      }

      $sql .= " GROUP BY p.product_code, p.name, c.name
                ORDER BY p.name ASC";

      if (isset($filtro_bodega) && !empty($q)) {
          $table_title = "Resumen: {$filtro_bodega} (Filtrado: {$q})";
      } elseif (isset($filtro_bodega)) {
          $table_title = "Resumen: {$filtro_bodega}";
      } elseif (!empty($q)) {
          $table_title = "Resumen por Nombre (Filtrado: {$q})";
      } else {
          $table_title = "Resumen por Nombre";
      }

  } else {

      if (isset($_GET['location_filter']) && $_GET['location_filter'] !== '') {
          $filtro_bodega = remove_junk($db->escape($_GET['location_filter']));

          $sql  = "SELECT p.id, p.product_code, p.name, p.quantity, p.buy_price, p.sale_price, p.media_id, p.date, ";
          $sql .= "c.name AS categorie, m.file_name AS image ";
          $sql .= "FROM products p ";
          $sql .= "LEFT JOIN categories c ON p.categorie_id = c.id ";
          $sql .= "LEFT JOIN media m ON p.media_id = m.id ";
          $sql .= "WHERE p.location = '{$filtro_bodega}' ";

          if (!empty($q)) {
              $sql .= " AND (p.name LIKE '%{$q}%' OR p.product_code LIKE '%{$q}%') ";
          }

          $sql .= "ORDER BY p.id ASC";

          $table_title = "Inventario: " . $filtro_bodega;

      } else {
          $sql  = "SELECT p.id, p.product_code, p.name, p.quantity, p.buy_price, p.sale_price, p.media_id, p.date, ";
          $sql .= "c.name AS categorie, m.file_name AS image ";
          $sql .= "FROM products p ";
          $sql .= "LEFT JOIN categories c ON p.categorie_id = c.id ";
          $sql .= "LEFT JOIN media m ON p.media_id = m.id ";

          if (!empty($q)) {
              $sql .= "WHERE (p.name LIKE '%{$q}%' OR p.product_code LIKE '%{$q}%') ";
              $table_title = "Inventario General (Filtrado: {$q})";
          } else {
              $table_title = "Inventario General";
          }

          $sql .= "ORDER BY p.id ASC";
      }
  }

  $products = find_by_sql($sql);
?>

<?php include_once('layouts/header.php'); ?>

<style>
    body { background-color: #f0f2f5; font-family: 'Poppins', sans-serif; }

    .card-modern {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        margin-top: 20px;
        overflow: hidden;
    }

    .header-modern {
        padding: 20px;
        border-bottom: 1px solid #eee;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .table-modern thead th {
        background: #fdfdfd;
        color: #888;
        text-transform: uppercase;
        font-size: 11px;
        padding: 15px !important;
        border: none !important;
        white-space: nowrap;
    }
    .table-modern tbody td {
        vertical-align: middle !important;
        padding: 10px 15px !important;
        font-size: 13px;
        border-bottom: 1px solid #f6f6f6;
    }

    .img-product-sm {
        width: 40px;
        height: 40px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #eee;
    }
    .img-placeholder {
        width: 40px; height: 40px;
        background: #f0f0f0;
        border-radius: 6px;
        display: flex; align-items: center; justify-content: center;
        color: #ccc; font-size: 10px;
    }

    .badge-stock-ok { background: #e8f5e9; color: #2e7d32; padding: 4px 8px; border-radius: 4px; font-weight: 700; font-size: 11px; }
    .badge-stock-low { background: #ffebee; color: #c62828; padding: 4px 8px; border-radius: 4px; font-weight: 700; font-size: 11px; }

    .code-pill{
        display:inline-block;
        padding:2px 8px;
        border-radius:999px;
        background:#eef2ff;
        color:#3730a3;
        font-size:11px;
        font-weight:700;
        margin-right:8px;
        border:1px solid #e0e7ff;
        white-space:nowrap;
    }

    @media (max-width: 768px) {
        .header-modern h3 { font-size: 16px; }
        .btn-add-new { font-size: 11px; padding: 8px 15px; }
        .table-modern tbody td { padding: 8px !important; }
        .product-name-cell { font-size: 12px; line-height: 1.2; }
    }
</style>

<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<div class="card-modern">
    <div class="header-modern">
        <h3 style="margin:0; font-weight:600;"><?php echo $table_title; ?></h3>

        <div class="btn-group" style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
            <?php if(isset($_GET['location_filter']) && $mode === 'detail'): ?>
                <a href="product.php" class="btn btn-default" style="border-radius:20px; margin-right: 5px;">
                    <i class="glyphicon glyphicon-remove"></i> Ver Todo
                </a>
            <?php endif; ?>

            <?php if($mode === 'summary'): ?>
                <form method="GET" style="display:inline-flex; gap:8px; align-items:center; margin:0;">
                    <input type="hidden" name="mode" value="summary">
                    <?php if(isset($_GET['location_filter']) && $_GET['location_filter'] !== ''): ?>
                        <input type="hidden" name="location_filter" value="<?php echo htmlspecialchars($_GET['location_filter']); ?>">
                    <?php endif; ?>
                    <input type="text" name="q" class="form-control"
                           style="width:220px; border-radius:20px;"
                           placeholder="Buscar por nombre o código..."
                           value="<?php echo htmlspecialchars($_GET['q'] ?? ''); ?>">
                    <button class="btn btn-default" style="border-radius:20px;">
                        <i class="glyphicon glyphicon-search"></i>
                    </button>
                </form>

                <a href="product.php<?php echo (isset($_GET['location_filter']) && $_GET['location_filter'] !== '') ? '?location_filter='.urlencode($_GET['location_filter']) : ''; ?>"
                   class="btn btn-default" style="border-radius:20px;">
                    <i class="glyphicon glyphicon-list"></i> Ver Detalle
                </a>

                <a href="product.php?mode=summary<?php echo (isset($_GET['location_filter']) && $_GET['location_filter'] !== '') ? '&location_filter='.urlencode($_GET['location_filter']) : ''; ?>"
                   class="btn btn-default" style="border-radius:20px;">
                    <i class="glyphicon glyphicon-refresh"></i> Limpiar
                </a>

            <?php else: ?>
                <a href="product.php?mode=summary<?php echo (isset($_GET['location_filter']) && $_GET['location_filter'] !== '') ? '&location_filter='.urlencode($_GET['location_filter']) : ''; ?>"
                   class="btn btn-default" style="border-radius:20px; margin-right: 5px;">
                    <i class="glyphicon glyphicon-filter"></i> Resumen por Nombre
                </a>
            <?php endif; ?>

            <a href="add_product.php" class="btn btn-primary btn-add-new" style="border-radius:20px;">
                <i class="glyphicon glyphicon-plus"></i> <span class="hidden-xs">Agregar Producto</span>
            </a>
        </div>
    </div>

    <div class="table-responsive">
      <table class="table table-modern" style="margin-bottom:0;">
        <thead>
          <tr>
            <th class="text-center" style="width: 50px;">#</th>
            <th class="text-center" style="width: 60px;">Img</th>
            <th style="width: 160px;">Código</th>
            <th>Descripción / Producto</th>
            <th class="text-center hidden-xs" style="width: 15%;">Categoría</th>
            <th class="text-center" style="width: 10%;">
              <?php echo ($mode === 'summary') ? 'Stock Total' : 'Stock'; ?>
            </th>
            <th class="text-center hidden-xs" style="width: 10%;">P. Compra</th>
            <th class="text-center hidden-xs" style="width: 10%;">P. Venta</th>
            <th class="text-center hidden-xs" style="width: 15%;">Agregado</th>
            <th class="text-center" style="width: 100px;">Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($products as $product):?>
          <tr>
            <td class="text-center text-muted"><?php echo count_id();?></td>

            <td class="text-center">
              <?php if($product['media_id'] === '0' || empty($product['image'])): ?>
                  <div class="img-placeholder"><i class="glyphicon glyphicon-picture"></i></div>
              <?php else: ?>
                  <img class="img-product-sm" src="uploads/products/<?php echo $product['image']; ?>" alt="">
              <?php endif; ?>
            </td>

            <td>
              <?php if(!empty($product['product_code'])): ?>
                <span class="code-pill"><?php echo remove_junk($product['product_code']); ?></span>
              <?php else: ?>
                <span style="color:#bbb; font-size:12px;">(sin código)</span>
              <?php endif; ?>
            </td>

            <td class="product-name-cell">
                <strong style="color: #333;"><?php echo remove_junk($product['name']); ?></strong>
            </td>

            <td class="text-center hidden-xs">
                <span style="font-size:11px; color:#777; background:#f9f9f9; padding:2px 6px; border-radius:4px;">
                    <?php echo remove_junk($product['categorie']); ?>
                </span>
            </td>

            <td class="text-center">
              <?php
                list($valor, $sobran, $es_caja) = formatear_stock($product['quantity'], $product['product_code']);
                $umbral_bajo = $es_caja ? 1 : 10;
                $clase = ((int)$valor <= $umbral_bajo) ? 'badge-stock-low' : 'badge-stock-ok';
              ?>

              <span class="<?php echo $clase; ?>">
                <?php echo (int)$valor; ?><?php echo $es_caja ? ' cajas' : ''; ?>
              </span>

              <?php if($es_caja && $sobran > 0): ?>
                <div style="font-size:11px; color:#999; margin-top:2px;">
                  +<?php echo (int)$sobran; ?> u
                </div>
              <?php endif; ?>
            </td>

            <td class="text-center hidden-xs" style="font-weight:500; color:#555;">
                $ <?php echo number_format((float)$product['buy_price'], 0, ',', '.'); ?>
            </td>
            <td class="text-center hidden-xs" style="font-weight:600; color:#2e7d32;">
                $ <?php echo number_format((float)$product['sale_price'], 0, ',', '.'); ?>
            </td>

            <td class="text-center hidden-xs">
                <small style="color:#999;"><?php echo read_date($product['date']); ?></small>
            </td>

            <td class="text-center">
              <div class="btn-group">
                <?php if($mode === 'summary'): ?>
                  <a href="product.php?q=<?php echo urlencode($product['product_code']); ?>"
                     class="btn btn-default btn-xs" title="Ver detalle (por ubicaciones)" data-toggle="tooltip" style="margin-right: 5px; border-radius: 4px;">
                    <span class="glyphicon glyphicon-eye-open"></span>
                  </a>
                <?php endif; ?>

                <a href="edit_product.php?id=<?php echo (int)$product['id'];?>"
                   class="btn btn-info btn-xs" title="Editar" data-toggle="tooltip" style="margin-right: 5px; border-radius: 4px;">
                  <span class="glyphicon glyphicon-edit"></span>
                </a>

                <a href="#"
                   class="btn btn-danger btn-xs" title="Eliminar" data-toggle="tooltip" style="border-radius: 4px;"
                   onclick="confirmDelete(<?php echo (int)$product['id'];?>); return false;">
                  <span class="glyphicon glyphicon-trash"></span>
                </a>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
</div>

<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">

      <div class="modal-header">
        <h4 class="modal-title" style="margin:0;">NMS Médica</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body" style="font-size:14px;">
        ¿Estás seguro de eliminar este insumo?
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
        <a id="confirmDeleteBtn" href="#" class="btn btn-danger">Eliminar</a>
      </div>

    </div>
  </div>
</div>

<script>
  function confirmDelete(id){
    var btn = document.getElementById('confirmDeleteBtn');
    btn.href = 'delete_product.php?id=' + id;
    $('#deleteModal').modal('show');
  }
</script>

<?php include_once('layouts/footer.php'); ?>
