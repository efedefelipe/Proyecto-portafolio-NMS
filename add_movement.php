<?php
  $page_title = 'Registrar Movimiento de Stock';
  require_once('includes/load.php');
  page_require_level(2);

  $current_user = current_user();

  
  $sql_stock  = "SELECT 
                id,
                name,
                product_code,
                location,
                lot_number,
                expiry_date,
                CAST(quantity AS UNSIGNED) AS stock
              FROM products
              WHERE CAST(quantity AS UNSIGNED) >= 0
              ORDER BY name, location, (expiry_date IS NULL), expiry_date";

  $all_products = find_by_sql($sql_stock);
?>

<?php
if(isset($_POST['add_movement'])){
    $req_fields = array('product-row-id', 'qty', 'type');
    validate_fields($req_fields);

    if(empty($errors)){
        $product_row_id = (int)$_POST['product-row-id'];
        $qty    = (int)$_POST['qty'];
        $type   = remove_junk($db->escape($_POST['type']));
        $memo   = remove_junk($db->escape($_POST['memo']));
        $date   = make_date();
        $user_id = (int)$current_user['id'];

        if($user_id === 0){
             $session->msg('d','Error de sesión.');
             redirect('add_movement.php', false);
        }

        if($qty <= 0){
             $session->msg('d','La cantidad debe ser mayor a 0.');
             redirect('add_movement.php', false);
        }

        $row = find_by_id('products', $product_row_id);
        if(!$row){
            $session->msg('d','No se encontró el stock seleccionado.');
            redirect('add_movement.php', false);
        }

        $current_stock = (int)$row['quantity'];

        if($type === 'salida' || $type === 'demo'){
            if($current_stock < $qty){
                $session->msg('d','¡Error! No hay suficiente stock en esa ubicación/lote. Stock actual: '.$current_stock);
                redirect('add_movement.php', false);
            }
            $sql_update = "UPDATE products 
                           SET quantity = (CAST(quantity AS UNSIGNED) - {$qty})
                           WHERE id = '{$product_row_id}' AND CAST(quantity AS UNSIGNED) >= {$qty}";
        } else {
            $sql_update = "UPDATE products 
                           SET quantity = (CAST(quantity AS UNSIGNED) + {$qty})
                           WHERE id = '{$product_row_id}'";
        }

        $product_id = (int)$row['id'];

        $lot_number  = isset($row['lot_number']) ? remove_junk($db->escape($row['lot_number'])) : '';
        $location    = isset($row['location']) ? remove_junk($db->escape($row['location'])) : '';
        $expiry_date = (!empty($row['expiry_date']) && $row['expiry_date'] !== '0000-00-00') ? $row['expiry_date'] : NULL;

        $db->query('START TRANSACTION');

        $result_update = $db->query($sql_update);

        if(($type === 'salida' || $type === 'demo') && (!$result_update || $db->affected_rows() <= 0)){
            $db->query('ROLLBACK');
            $session->msg('d','No se pudo descontar el stock (puede que el stock haya cambiado).');
            redirect('add_movement.php', false);
        }

        if($expiry_date === NULL){
            $sql_log  = "INSERT INTO stock_movements 
                        (product_id, product_row_id, user_id, quantity, type, date, memo, lot_number, expiry_date, location)
                        VALUES
                        ('{$product_id}', '{$product_row_id}', '{$user_id}', '{$qty}', '{$type}', '{$date}', '{$memo}', '{$lot_number}', NULL, '{$location}')";
        } else {
            $expiry_date_esc = remove_junk($db->escape($expiry_date));
            $sql_log  = "INSERT INTO stock_movements 
                        (product_id, product_row_id, user_id, quantity, type, date, memo, lot_number, expiry_date, location)
                        VALUES
                        ('{$product_id}', '{$product_row_id}', '{$user_id}', '{$qty}', '{$type}', '{$date}', '{$memo}', '{$lot_number}', '{$expiry_date_esc}', '{$location}')";
        }

        $result_log = $db->query($sql_log);

        if($result_update && $result_log){
            $db->query('COMMIT');
            $session->msg('s',"Movimiento registrado exitosamente.");
            redirect('add_movement.php', false);
        } else {
            $db->query('ROLLBACK');
            $session->msg('d','Ocurrió un error al registrar el movimiento.');
            redirect('add_movement.php', false);
        }
    } else {
        $session->msg("d", $errors);
        redirect('add_movement.php',false);
    }
}
?>

<?php include_once('layouts/header.php'); ?>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
    body { background-color: #f0f2f5; font-family: 'Poppins', sans-serif; color: #444; }

    .card-modern {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.02);
        padding: 40px;
        margin-top: 30px;
    }
    .page-header-title { font-weight: 700; color: #2c3e50; margin-bottom: 5px; font-size: 24px; }
    .page-header-subtitle { color: #95a5a6; font-size: 13px; margin-bottom: 30px; display: block; }
    .form-label { font-size: 11px; text-transform: uppercase; letter-spacing: 1px; font-weight: 700; color: #888; margin-bottom: 8px; display: block; }

    .form-control-modern {
        border-radius: 8px; border: 1px solid #e0e0e0; height: 48px; padding-left: 15px;
        font-size: 14px; width: 100%; transition: all 0.3s; background-color: #fafafa; color: #333;
    }
    .form-control-modern:focus { border-color: #0097a7; background-color: #fff; outline: none; }

    .btn-register {
        background: linear-gradient(135deg, #0097a7 0%, #006064 100%); color: white; border: none;
        padding: 12px 30px; border-radius: 30px; font-weight: 600; letter-spacing: 0.5px;
        text-transform: uppercase; font-size: 12px; width: 100%; margin-top: 10px;
        transition: all 0.3s; box-shadow: 0 4px 15px rgba(0, 96, 100, 0.2);
    }
    .btn-register:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0, 96, 100, 0.3); color: #fff; }

    .select2-container .select2-selection--single {
        height: 48px !important;
        border-radius: 8px !important;
        border: 1px solid #e0e0e0 !important;
        background-color: #fafafa !important;
        display: flex;
        align-items: center;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #333 !important;
        font-size: 14px;
        padding-left: 15px;
        line-height: normal;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 46px !important;
        right: 10px !important;
    }
    .select2-dropdown {
        border-radius: 8px !important;
        border: 1px solid #e0e0e0 !important;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        z-index: 9999;
    }
    .select2-results__option { padding: 10px 15px !important; font-size: 13px; }
    .select2-search__field { border-radius: 4px !important; }
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: #0097a7 !important;
    }
</style>

<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<div class="row">
    <div class="col-md-6 col-md-offset-3">
        <div class="card-modern">

            <div class="text-center">
                <div style="width: 60px; height: 60px; background: #e0f7fa; color: #006064; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; margin: 0 auto 15px auto;">
                    <i class="glyphicon glyphicon-transfer"></i>
                </div>
                <h2 class="page-header-title">Movimiento de Stock</h2>
                <span class="page-header-subtitle">Registra entradas, salidas o demos de insumos.</span>
            </div>

            <hr style="border-top: 1px solid #f0f0f0; margin: 25px 0;">

            <form method="post" action="add_movement.php" class="clearfix">

                <div class="form-group">
                    <label class="form-label">Insumo / Ubicación / Lote</label>

                    <select class="form-control-modern" name="product-row-id" id="product_select" required style="width: 100%;">
                        <option value="">Seleccione un stock específico...</option>
                        <?php foreach ($all_products as $prod):
                          $vence = (!empty($prod['expiry_date']) && $prod['expiry_date'] !== '0000-00-00')
                            ? date('d/m/Y', strtotime($prod['expiry_date']))
                            : '—';
                          $lote = !empty($prod['lot_number']) ? $prod['lot_number'] : '—';
                          $ubic = !empty($prod['location']) ? $prod['location'] : '—';
                          $stock = (int)$prod['stock'];
                          $code = !empty($prod['product_code']) ? $prod['product_code'] : 'SIN-COD';
                        ?>
                        <option value="<?php echo (int)$prod['id'] ?>">
                          <?php echo remove_junk($code) ?> — <?php echo remove_junk($prod['name']) ?>
                          | <?php echo remove_junk($ubic) ?>
                          | Lote: <?php echo remove_junk($lote) ?>
                          | Vence: <?php echo $vence ?>
                          | Stock: <?php echo $stock ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Tipo de Acción</label>
                            <select class="form-control-modern" name="type" required>
                                <option value="">Seleccione...</option>
                                <option value="salida" style="color:#c62828; font-weight:bold;">📤 RETIRO (Salida)</option>
                                <option value="entrada" style="color:#2e7d32; font-weight:bold;">📥 DEVOLUCIÓN (Entrada)</option>
                                <option value="demo" style="color:#f57f17; font-weight:bold;">✨ DEMOSTRACIÓN</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Cantidad</label>
                            <input type="number" class="form-control-modern" name="qty" placeholder="0" min="1" required>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Comentario / Referencia</label>
                    <textarea class="form-control-modern" name="memo" rows="3" placeholder="Ej: Retiro para Pabellón o Salida DEMO." style="height: auto; padding-top:15px;"></textarea>
                </div>

                <div class="form-group clearfix" style="margin-bottom:0;">
                    <button type="submit" name="add_movement" class="btn-register">
                        <i class="glyphicon glyphicon-ok-sign" style="margin-right:5px;"></i> Registrar Movimiento
                    </button>
                </div>
            </form>
        </div>

        <div class="text-center" style="margin-top: 20px;">
             <a href="home.php" style="color: #999; font-size: 12px; text-decoration: none;">
                 <i class="glyphicon glyphicon-arrow-left"></i> Volver al Inicio
             </a>
        </div>
    </div>
</div>

<?php include_once('layouts/footer.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        $('#product_select').select2({
            placeholder: "🔍 Escribe para buscar (código / nombre / ubicación / lote)...",
            allowClear: true,
            language: {
                noResults: function() {
                    return "No se encontró ese stock";
                }
            }
        });
    });
</script>
