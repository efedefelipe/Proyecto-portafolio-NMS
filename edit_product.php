<?php
  $page_title = 'Editar producto';
  require_once('includes/load.php');
  page_require_level(2);

  $product = find_by_id('products',(int)$_GET['id']);
  $all_categories = find_all('categories');
  $all_photo = find_all('media');

  if(!$product){
    $session->msg("d","Falta el id del producto.");
    redirect('product.php');
  }

  if(isset($_POST['product'])){

      // ✅ Guardar el código ORIGINAL antes de que validate_fields lo modifique
      $original_code = trim($_POST['product-code'] ?? '');
      $original_code = preg_replace('/\s+/', '', $original_code); // quita espacios internos

      $req_fields = array('product-code','product-title','product-categorie','product-quantity','buying-price', 'saleing-price');
      validate_fields($req_fields);

      if(empty($errors)){

          // ✅ SIEMPRE usar el código original (con guiones intactos)
          $p_code_raw = $original_code;
          $p_code  = $db->escape($p_code_raw);

          $p_name  = $db->escape(remove_junk($_POST['product-title'] ?? ''));
          $p_loc   = $db->escape(remove_junk($_POST['product-location'] ?? ''));
          $p_lot   = $db->escape(remove_junk($_POST['product-lot'] ?? ''));
          $p_exp   = trim($_POST['product-expiration'] ?? '');

          $p_buy   = $db->escape(remove_junk($_POST['buying-price'] ?? ''));
          $p_sale  = $db->escape(remove_junk($_POST['saleing-price'] ?? ''));

          $p_cat   = (int)($_POST['product-categorie'] ?? 0);
          $p_qty   = (int)($_POST['product-quantity'] ?? 0);

          $media_id = (empty($_POST['product-photo'])) ? 0 : (int)$_POST['product-photo'];

          // ✅ Validar duplicado SOLO si el usuario CAMBIÓ el código
          $current_code = trim($product['product_code'] ?? '');
          if($p_code_raw !== $current_code){
            $check_sql = "SELECT id FROM products
                          WHERE product_code = '{$p_code}'
                          AND id <> " . (int)$product['id'] . "
                          LIMIT 1";
            $exists = find_by_sql($check_sql);
            if(!empty($exists)){
              $session->msg('d',"⚠️ El código '{$p_code_raw}' ya está en uso por otro producto. Usa otro.");
              redirect('edit_product.php?id='.(int)$product['id'], false);
            }
          }

          // Manejo de fecha vencimiento opcional
          if($p_exp === '') {
              $sql_exp = "NULL";
          } else {
              $p_exp_esc = $db->escape($p_exp);
              $sql_exp = "'{$p_exp_esc}'";
          }

          $query   = "UPDATE products SET";
          $query  .= " product_code ='{$p_code}',";
          $query  .= " name ='{$p_name}', quantity ='{$p_qty}',";
          $query  .= " buy_price ='{$p_buy}', sale_price ='{$p_sale}',";
          $query  .= " categorie_id ='{$p_cat}', media_id='{$media_id}',";
          $query  .= " location='{$p_loc}', lot_number='{$p_lot}',";
          $query  .= " expiry_date={$sql_exp}";
          $query  .= " WHERE id ='{$product['id']}'";

          $result = $db->query($query);

          if($result && $db->affected_rows() === 1){
            $session->msg('s',"✅ Producto ha sido actualizado correctamente.");
            redirect('product.php', false);
          } elseif($result && $db->affected_rows() === 0){
            $session->msg('w',"No se detectaron cambios en el insumo.");
            redirect('edit_product.php?id='.(int)$product['id'], false);
          } else {
            $session->msg('d',"Error: La actualización falló en la base de datos.");
            redirect('edit_product.php?id='.(int)$product['id'], false);
          }

      } else{
          $session->msg("d", $errors);
          redirect('edit_product.php?id='.(int)$product['id'], false);
      }
  }
?>

<?php include_once('layouts/header.php'); ?>

<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<div class="row">
  <div class="panel panel-default">
    <div class="panel-heading">
      <strong>
        <span class="glyphicon glyphicon-th"></span>
        <span>Editar producto: <?php echo remove_junk($product['name']);?></span>
      </strong>
    </div>

    <div class="panel-body">
      <div class="col-md-12">
        <form method="post" action="edit_product.php?id=<?php echo (int)$product['id'] ?>">

          <div class="row">
            <div class="col-md-12">
              <div class="form-group">
                <label>Código del Producto</label>
                <div class="input-group">
                  <span class="input-group-addon"><i class="glyphicon glyphicon-tag"></i></span>
                  <input type="text" class="form-control" name="product-code"
                         value="<?php echo remove_junk($product['product_code']);?>"
                         placeholder="Ej: ME-ED1100" required>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-12">
              <div class="form-group">
                <label>Nombre del Producto</label>
                <div class="input-group">
                  <span class="input-group-addon"><i class="glyphicon glyphicon-th-large"></i></span>
                  <input type="text" class="form-control" name="product-title"
                         value="<?php echo remove_junk($product['name']);?>" required>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Categoría</label>
                <select class="form-control" name="product-categorie" required>
                  <option value="">Selecciona una categoría</option>
                  <?php foreach ($all_categories as $cat): ?>
                    <option value="<?php echo (int)$cat['id']; ?>"
                      <?php if((int)$product['categorie_id'] === (int)$cat['id']) echo "selected"; ?>>
                      <?php echo remove_junk($cat['name']); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Imagen del Producto</label>
                <select class="form-control" name="product-photo">
                  <option value="">Sin imagen</option>
                  <?php foreach ($all_photo as $photo): ?>
                    <option value="<?php echo (int)$photo['id'];?>"
                      <?php if((int)$product['media_id'] === (int)$photo['id']) echo "selected"; ?>>
                      <?php echo $photo['file_name'] ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
          </div>

          <div class="row" style="background-color: #f9f9f9; padding: 15px 0; border: 1px solid #eee; margin-bottom: 15px;">
            <div class="col-md-4">
              <div class="form-group">
                <label>Ubicación Física</label>
                <div class="input-group">
                  <span class="input-group-addon"><i class="glyphicon glyphicon-map-marker"></i></span>
                  <input type="text" class="form-control" name="product-location"
                         value="<?php echo remove_junk($product['location']);?>" placeholder="Ej: Oficina A-1">
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label>Número de Lote</label>
                <div class="input-group">
                  <span class="input-group-addon"><i class="glyphicon glyphicon-tag"></i></span>
                  <input type="text" class="form-control" name="product-lot"
                         value="<?php echo remove_junk($product['lot_number']);?>">
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label>Fecha Vencimiento</label>
                <div class="input-group">
                  <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                  <input type="date" class="form-control" name="product-expiration"
                         value="<?php echo remove_junk($product['expiry_date']);?>">
                </div>
              </div>
            </div>
          </div>

          <div class="form-group">
            <div class="row">
              <div class="col-md-4">
                <label>Cantidad (Stock)</label>
                <div class="input-group">
                  <span class="input-group-addon"><i class="glyphicon glyphicon-shopping-cart"></i></span>
                  <input type="number" class="form-control" name="product-quantity"
                         value="<?php echo remove_junk($product['quantity']); ?>" required>
                </div>
              </div>
              <div class="col-md-4">
                <label>Precio Compra</label>
                <div class="input-group">
                  <span class="input-group-addon">$</span>
                  <input type="number" class="form-control" name="buying-price"
                         value="<?php echo (int)$product['buy_price'];?>" step="1" required>
                </div>
              </div>
              <div class="col-md-4">
                <label>Precio Venta</label>
                <div class="input-group">
                  <span class="input-group-addon">$</span>
                  <input type="number" class="form-control" name="saleing-price"
                         value="<?php echo (int)$product['sale_price'];?>" step="1" required>
                </div>
              </div>
            </div>
          </div>

          <div class="text-center">
            <button type="submit" name="product" class="btn btn-success" style="width: 200px; font-weight: bold;">ACTUALIZAR</button>
            <a href="product.php" class="btn btn-danger">Cancelar</a>
          </div>

        </form>
      </div>
    </div>
  </div>
</div>

<?php include_once('layouts/footer.php'); ?>
