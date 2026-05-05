<?php
  $page_title = 'Agregar Insumo';
  require_once('includes/load.php');
  page_require_level(2);
  $all_categories = find_all('categories');
  $all_photo = find_all('media');

  if(isset($_POST['add_product'])){

    $req_fields = array('product-code','product-title','product-categorie','product-quantity','buy-price', 'sale-price');
    validate_fields($req_fields);

    if(empty($errors)){

      // ✅ Normalización suave (evita espacios raros y diferencias por mayúsculas)
      $p_code_raw = trim($_POST['product-code'] ?? '');
      $p_code_raw = preg_replace('/\s+/', ' ', $p_code_raw);
      $p_code  = remove_junk($db->escape(mb_strtoupper($p_code_raw)));

      $p_name  = remove_junk($db->escape($_POST['product-title'] ?? ''));
      $p_cat   = remove_junk($db->escape($_POST['product-categorie'] ?? ''));
      $p_qty   = remove_junk($db->escape($_POST['product-quantity'] ?? '0'));
      $p_buy   = remove_junk($db->escape($_POST['buy-price'] ?? '0'));
      $p_sale  = remove_junk($db->escape($_POST['sale-price'] ?? '0'));

      $p_lot_raw = trim($_POST['lot-number'] ?? '');
      $p_lot_raw = preg_replace('/\s+/', ' ', $p_lot_raw);
      $p_lot   = remove_junk($db->escape(mb_strtoupper($p_lot_raw)));

      $p_exp   = remove_junk($db->escape($_POST['expiry-date'] ?? ''));

      $p_loc_raw = trim($_POST['product-location'] ?? '');
      $p_loc_raw = preg_replace('/\s+/', ' ', $p_loc_raw);
      $p_loc   = remove_junk($db->escape(mb_strtoupper($p_loc_raw)));

      $media_id = (!empty($_POST['product-photo'])) ? remove_junk($db->escape($_POST['product-photo'])) : '0';
      $date     = make_date();

      // ✅ CAMBIO IMPORTANTE: validar por (product_code + lot_number + location)
      // Tu índice UNIQUE se llama uq_prod_lot_loc con esas 3 columnas.
      // Si lote o ubicación vienen vacíos, igual validamos con el valor vacío (consistente con el índice).
      $check_sql = "SELECT id FROM products
                    WHERE product_code = '{$p_code}'
                      AND lot_number   = '{$p_lot}'
                      AND location     = '{$p_loc}'
                    LIMIT 1";
      $exists = find_by_sql($check_sql);

      if(!empty($exists)){
        $session->msg('d',"⚠️ Ya existe el producto con ese código, lote y ubicación. Cambia la ubicación o el lote, o edita el registro existente.");
        redirect('add_product.php', false);
      }

      $query  = "INSERT INTO products (product_code, name, quantity, buy_price, sale_price, categorie_id, media_id, expiry_date, lot_number, location, date)";
      $query .= " VALUES ('{$p_code}', '{$p_name}', '{$p_qty}', '{$p_buy}', '{$p_sale}', '{$p_cat}', '{$media_id}', '{$p_exp}', '{$p_lot}', '{$p_loc}', '{$date}')";

      if($db->query($query)){
        $session->msg('s',"✅ Insumo médico registrado correctamente.");
        redirect('add_product.php', false);
      } else {
        $session->msg('d','❌ Error de MySQL: ' . $db->error());
        redirect('add_product.php', false);
      }

    } else {
      $session->msg("d", $errors);
      redirect('add_product.php',false);
    }
  }
?>
<?php include_once('layouts/header.php'); ?>

<style>
    body { background-color: #f0f2f5; font-family: 'Poppins', sans-serif; }
    .card-modern { background: #fff; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); margin-top: 20px; padding: 25px; }
    .header-modern { border-bottom: 1px solid #f0f0f0; margin-bottom: 20px; padding-bottom: 10px; display: flex; align-items: center; }
    .header-modern i { margin-right: 10px; color: #00796b; }
    .form-control { border-radius: 6px; border: 1px solid #dee2e6; height: 40px; }
    .input-group-addon { background: #f8f9fa; border-radius: 6px 0 0 6px; }
    label { font-size: 11px; color: #888; text-transform: uppercase; font-weight: 700; margin-bottom: 5px; display: block; }
    .btn-submit { background: #00796b; color: #fff; border-radius: 6px; font-weight: 600; padding: 10px 30px; border: none; cursor: pointer; }
    .btn-submit:hover { background: #004d40; }
</style>

<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<div class="card-modern">
    <div class="header-modern">
        <i class="glyphicon glyphicon-th-large"></i>
        <h3 style="margin:0; font-weight:600;">Registrar Nuevo Insumo Médico</h3>
    </div>

    <form method="post" action="add_product.php">

        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label>Código del producto</label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="glyphicon glyphicon-tag"></i></span>
                        <input type="text" class="form-control" name="product-code" placeholder="Ej: ME-ED1100" required>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="form-group">
                    <label>Descripción / Nombre del Insumo</label>
                    <input type="text" class="form-control" name="product-title" placeholder="Nombre completo del producto" required>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label>Categoría</label>
                    <select class="form-control" name="product-categorie" required>
                        <option value="">Seleccionar...</option>
                        <?php foreach ($all_categories as $cat): ?>
                            <option value="<?php echo (int)$cat['id'] ?>"><?php echo $cat['name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label>Ubicación (Bodega/Consignación)</label>
                    <input type="text" class="form-control" name="product-location" placeholder="Ej: Consignación Jaime">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label>Imagen</label>
                    <select class="form-control" name="product-photo">
                        <option value="">Sin imagen</option>
                        <?php foreach ($all_photo as $photo): ?>
                            <option value="<?php echo (int)$photo['id'] ?>"><?php echo $photo['file_name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Fecha de Vencimiento</label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                        <input type="date" class="form-control" name="expiry-date">
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>N° de Lote / Serie</label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="glyphicon glyphicon-barcode"></i></span>
                        <input type="text" class="form-control" name="lot-number" placeholder="Ej: 15713-24">
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label>Stock Inicial</label>
                    <input type="number" class="form-control" name="product-quantity" placeholder="0" step="1" required>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label>Precio Compra (CLP)</label>
                    <div class="input-group">
                        <span class="input-group-addon">$</span>
                        <input type="number" class="form-control" name="buy-price" placeholder="Ej: 500000" step="1" required>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label>Precio Venta (CLP)</label>
                    <div class="input-group">
                        <span class="input-group-addon">$</span>
                        <input type="number" class="form-control" name="sale-price" placeholder="Ej: 850000" step="1" required>
                    </div>
                </div>
            </div>
        </div>

        <div style="margin-top:25px; border-top: 1px solid #f0f0f0; padding-top: 20px;">
            <button type="submit" name="add_product" class="btn btn-submit">Guardar Insumo</button>
            <a href="product.php" class="btn btn-default" style="border-radius:6px; padding:10px 20px;">Regresar</a>
        </div>
    </form>
</div>

<?php include_once('layouts/footer.php'); ?>
