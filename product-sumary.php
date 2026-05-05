<?php
  $page_title = 'Resumen de productos';
  require_once('includes/load.php');
  page_require_level(2);

  // Buscador por nombre
  $q = '';
  if (isset($_GET['q'])) {
    $q = remove_junk($db->escape($_GET['q']));
  }

  // (Opcional) mantener filtro por ubicación también en esta vista
  $hasLocationFilter = isset($_GET['location_filter']) && $_GET['location_filter'] !== '';
  $filtro_bodega = $hasLocationFilter ? remove_junk($db->escape($_GET['location_filter'])) : '';

  // Consulta RESUMIDA: 1 fila por producto (independiente de ubicaciones/lotes)
  $sql  = "SELECT
            MIN(p.id) AS id,
            p.product_code,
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

  if ($hasLocationFilter) {
    $sql .= " AND p.location = '{$filtro_bodega}' ";
  }

  if (!empty($q)) {
    $sql .= " AND p.name LIKE '%{$q}%' ";
  }

  $sql .= " GROUP BY p.product_code, p.name, c.name
            ORDER BY p.name ASC";

  $products = find_by_sql($sql);

  $table_title = "Resumen de Inventario (por nombre)";
  if ($hasLocationFilter) $table_title .= " - " . $filtro_bodega;
?>

<?php include_once('layouts/header.php'); ?>

<style>
  body { background-color: #f0f2f5; font-family: 'Poppins', sans-serif; }
  .card-modern { background:#fff; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.05); margin-top:20px; overflow:hidden; }
  .header-modern { padding:20px; border-bottom:1px solid #eee; display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; }
  .table-modern thead th { background:#fdfdfd; color:#888; text-transform:uppercase; font-size:11px; padding:15px !important; border:none !important; white-space:nowrap; }
  .table-modern tbody td { vertical-align:middle !important; padding:10px 15px !important; font-size:13px; border-bottom:1px solid #f6f6f6; }
  .img-product-sm { width:40px; height:40px; object-fit:cover; border-radius:6px; border:1px solid #eee; }
  .img-placeholder { width:40px; height:40px; background:#f0f0f0; border-radius:6px; display:flex; align-items:center; justify-content:center; color:#ccc; font-size:10px; }
  .badge-stock-ok { background:#e8f5e9; color:#2e7d32; padding:4px 8px; border-radius:4px; font-weight:700; font-size:11px; }
  .badge-stock-low { background:#ffebee; color:#c62828; padding:4px 8px; border-radius:4px; font-weight:700; font-size:11px; }
</style>

<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<div class="card-modern">
  <div class="header-modern">
    <h3 style="margin:0; font-weight:600;"><?php echo $table_title; ?></h3>

    <form method="GET" style="display:flex; gap:10px; align-items:center; margin:0;">
      <?php if($hasLocationFilter): ?>
        <input type="hidden" name="location_filter" value="<?php echo htmlspecialchars($_GET['location_filter']); ?>">
      <?php endif; ?>

      <input
        type="text"
        name="q"
        class="form-control"
        style="width:260px; border-radius:20px;"
        placeholder="Buscar por nombre..."
        value="<?php echo htmlspecialchars($_GET['q'] ?? ''); ?>"
      >
      <button class="btn btn-default" style="border-radius:20px;">
        <i class="glyphicon glyphicon-search"></i> Buscar
      </button>

      <a href="product.php" class="btn btn-default" style="border-radius:20px;">
        <i class="glyphicon glyphicon-list"></i> Ver Detalle
      </a>

      <a href="product_summary.php" class="btn btn-default" style="border-radius:20px;">
        <i class="glyphicon glyphicon-refresh"></i> Limpiar
      </a>
    </form>
  </div>

  <div class="table-responsive">
    <table class="table table-modern" style="margin-bottom:0;">
      <thead>
        <tr>
          <th class="text-center" style="width:50px;">#</th>
          <th class="text-center" style="width:60px;">Img</th>
          <th>Descripción / Producto</th>
          <th class="text-center hidden-xs" style="width:15%;">Categoría</th>
          <th class="text-center" style="width:10%;">Stock Total</th>
          <th class="text-center hidden-xs" style="width:10%;">P. Compra</th>
          <th class="text-center hidden-xs" style="width:10%;">P. Venta</th>
          <th class="text-center hidden-xs" style="width:15%;">Actualizado</th>
          <th class="text-center" style="width:100px;">Acciones</th>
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

          <td><strong style="color:#333;"><?php echo remove_junk($product['name']); ?></strong></td>

          <td class="text-center hidden-xs">
            <span style="font-size:11px; color:#777; background:#f9f9f9; padding:2px 6px; border-radius:4px;">
              <?php echo remove_junk($product['categorie']); ?>
            </span>
          </td>

          <td class="text-center">
            <?php if((int)$product['quantity'] <= 10): ?>
              <span class="badge-stock-low"><?php echo (int)$product['quantity']; ?></span>
            <?php else: ?>
              <span class="badge-stock-ok"><?php echo (int)$product['quantity']; ?></span>
            <?php endif; ?>
          </td>

          <td class="text-center hidden-xs" style="font-weight:500; color:#555;">
            $ <?php echo number_format($product['buy_price'], 0, ',', '.'); ?>
          </td>

          <td class="text-center hidden-xs" style="font-weight:600; color:#2e7d32;">
            $ <?php echo number_format($product['sale_price'], 0, ',', '.'); ?>
          </td>

          <td class="text-center hidden-xs">
            <small style="color:#999;"><?php echo read_date($product['date']); ?></small>
          </td>

          <td class="text-center">
            <div class="btn-group">
              <a href="product.php?q=<?php echo urlencode($product['name']); ?>" class="btn btn-default btn-xs" title="Ver detalle por ubicaciones" data-toggle="tooltip" style="border-radius:4px;">
                <span class="glyphicon glyphicon-eye-open"></span>
              </a>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include_once('layouts/footer.php'); ?>
