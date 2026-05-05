<?php
  $page_title = 'Ficha de Detalle';
  require_once('includes/load.php');
  page_require_level(2);
  
  // 1. Validamos que el link traiga un ID
  if(isset($_GET['id'])){
    $product_id = (int)$_GET['id'];
    $product = find_by_id('products', $product_id);
  } else {
    $session->msg("d","Falta el ID del producto.");
    redirect('product.php');
  }

  // 2. Si el ID no existe en la base de datos
  if(!$product){
    $session->msg("d","Producto no encontrado.");
    redirect('product.php');
  }
  
  // 3. Buscamos el nombre de la categoría
  $category_name = "Sin Categoría";
  if($product['categorie_id']){
      $cat = find_by_id('categories', $product['categorie_id']);
      if($cat) $category_name = $cat['name'];
  }
?>
<?php include_once('layouts/header.php'); ?>

<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
  <div class="col-md-12">
    <a href="product.php" class="btn btn-default" style="margin-bottom: 20px; border-left: 5px solid #006064; font-weight: bold;">
        <i class="glyphicon glyphicon-arrow-left"></i> Volver al Catálogo
    </a>
  </div>
</div>

<div class="row">
  <div class="col-md-5">
      <div class="panel panel-default" style="border-top: 4px solid #006064; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
          <div class="panel-body text-center" style="padding: 40px 20px;">
              
              <div style="font-size: 70px; color: #006064; margin-bottom: 20px;">
                  <i class="glyphicon glyphicon-tag"></i>
              </div>
              
              <h3 style="margin-top: 0; font-weight: 800; color: #333; text-transform: uppercase;">
                  <?php echo remove_junk($product['name']); ?>
              </h3>
              
              <span class="label label-success" style="font-size: 14px; background-color: #006064; padding: 6px 15px;">
                  <?php echo $category_name; ?>
              </span>
              
              <hr style="margin: 30px 0;">
              
              <div class="row">
                  <div class="col-xs-6" style="border-right: 1px solid #eee;">
                      <label style="color: #999; font-weight: normal;">Costo Compra</label>
                      <h4 style="color: #555; font-weight: bold; margin-top: 5px;">$ <?php echo number_format($product['buy_price'], 0, ',', '.'); ?></h4>
                  </div>
                  <div class="col-xs-6">
                      <label style="color: #999; font-weight: normal;">Precio Venta</label>
                      <h4 style="color: #006064; font-weight: bold; font-size: 22px; margin-top: 0;">$ <?php echo number_format($product['sale_price'], 0, ',', '.'); ?></h4>
                  </div>
              </div>

          </div>
      </div>
  </div>

  <div class="col-md-7">
      <div class="panel panel-default" style="box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
          <div class="panel-heading" style="background-color: #006064; color: white; font-weight: bold; padding: 15px;">
              <i class="glyphicon glyphicon-list-alt"></i> FICHA TÉCNICA Y STOCK
          </div>
          <div class="panel-body" style="padding: 20px;">
              
              <table class="table table-hover" style="font-size: 15px;">
                  <tbody>
                      <tr>
                          <td style="width: 40%; color: #777;">Stock Actual</td>
                          <td>
                              <span style="font-size: 24px; font-weight: bold; color: <?php echo ($product['quantity'] < 5) ? '#d9534f' : '#333'; ?>;">
                                  <?php echo remove_junk($product['quantity']); ?> 
                              </span>
                              <small>Unidades</small>
                          </td>
                      </tr>
                      <tr>
                          <td style="color: #777;">Ubicación Física</td>
                          <td style="font-weight: bold;">
                              <i class="glyphicon glyphicon-map-marker text-danger"></i> 
                              <?php echo remove_junk($product['location']); ?>
                          </td>
                      </tr>
                      <tr>
                          <td style="color: #777;">Número de Lote</td>
                          <td>
                              <?php if(!empty($product['lot_number'])): ?>
                                  <span class="badge" style="background-color: #f0ad4e; font-size: 14px; padding: 8px 12px;">
                                      <?php echo remove_junk($product['lot_number']); ?>
                                  </span>
                              <?php else: ?>
                                  <span class="text-muted" style="font-style: italic;">No registrado</span>
                              <?php endif; ?>
                          </td>
                      </tr>
                      <tr>
                          <td style="color: #777;">Vencimiento</td>
                          <td style="font-weight: bold;">
                              <?php 
                                if($product['expiration_date'] === NULL || $product['expiration_date'] === '0000-00-00') {
                                    echo '<span class="label label-default" style="color: #aaa; border: 1px solid #ddd; background: white;">Sin Fecha</span>';
                                } else {
                                    echo date('d-m-Y', strtotime($product['expiration_date']));
                                }
                              ?>
                          </td>
                      </tr>
                      <tr>
                          <td style="color: #777;">Último Movimiento</td>
                          <td><?php echo remove_junk($product['date']); ?></td>
                      </tr>
                  </tbody>
              </table>

              <div class="well" style="background-color: #f9f9f9; border-left: 5px solid #006064; margin-top: 20px;">
                  <h4 style="margin-top: 0; font-weight: bold; color: #555;">Control de Movimientos</h4>
                  <p class="text-muted" style="font-size: 12px;">Ingresa la cantidad y selecciona la acción:</p>
                  
                  <form action="update_stock.php" method="post" class="clearfix">
                      <input type="hidden" name="product_id" value="<?php echo (int)$product['id']; ?>">
                      
                      <div class="row">
                          <div class="col-xs-6">
                              <div class="form-group">
                                  <input type="number" class="form-control" name="quantity" placeholder="Cant." min="1" required style="font-size: 18px; height: 45px; text-align: center;">
                              </div>
                          </div>
                          <div class="col-xs-6" style="padding-left: 0;">
                              <p style="margin-top: 10px; font-weight: bold;">Unidades</p>
                          </div>
                      </div>

                      <div class="row">
                          <div class="col-md-6 col-xs-6">
                              <button type="submit" name="update_stock" value="submit" onclick="this.form.type.value='add'; return confirm('¿Confirmas el INGRESO de stock?');" class="btn btn-success btn-block">
                                  <i class="glyphicon glyphicon-plus"></i> REPONER
                              </button>
                          </div>
                          <div class="col-md-6 col-xs-6">
                              <button type="submit" name="update_stock" value="submit" onclick="this.form.type.value='remove'; return confirm('¿Confirmas la SALIDA de stock?');" class="btn btn-warning btn-block" style="background-color: #d9534f; border-color: #d43f3a;">
                                  <i class="glyphicon glyphicon-minus"></i> SACAR
                              </button>
                          </div>
                      </div>
                      
                      <input type="hidden" name="type" id="type" value="">
                  </form>
              </div>
              <hr>
              
              <div class="text-right">
                    <a href="edit_product.php?id=<?php echo (int)$product['id'];?>" class="btn btn-warning btn-lg">
                        <i class="glyphicon glyphicon-pencil"></i> Editar
                    </a>
                    <a href="delete_product.php?id=<?php echo (int)$product['id'];?>" class="btn btn-danger btn-lg" onclick="return confirm('ATENCIÓN: ¿Estás seguro de eliminar este producto del sistema por completo?');">
                        <i class="glyphicon glyphicon-trash"></i> Eliminar
                    </a>
              </div>

          </div>
      </div>
  </div>
</div>

<?php include_once('layouts/footer.php'); ?>