<?php
  $page_title = 'Lista de categorías';
  require_once('includes/load.php');
  page_require_level(1);
  
  $all_categories = find_all('categories');
?>
<?php
  if(isset($_POST['add_cat'])){
    $cat_name = remove_junk($db->escape($_POST['categorie-name']));
    if(empty($cat_name)){
      $session->msg('d', "Debes escribir el nombre de la categoría.");
      redirect('categorie.php', false);
    } else {
      $sql  = "INSERT INTO categories (name) VALUES ('{$cat_name}')";
      if($db->query($sql)){
        $session->msg("s", "Categoría agregada con éxito.");
        redirect('categorie.php',false);
      } else {
        $session->msg("d", "Error al registrar.");
        redirect('categorie.php',false);
      }
    }
  }
?>
<?php include_once('layouts/header.php'); ?>

<style>
    body { background-color: #f0f2f5; font-family: 'Poppins', sans-serif; }
    .card-modern {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        margin-bottom: 20px;
        overflow: hidden;
    }
    .header-modern {
        padding: 15px 20px;
        border-bottom: 1px solid #eee;
        background: #fff;
    }
    .table-modern thead th {
        background: #fafafa;
        color: #888;
        text-transform: uppercase;
        font-size: 11px;
        padding: 15px !important;
        border: none !important;
    }
    .table-modern tbody td {
        vertical-align: middle !important;
        padding: 12px 20px !important;
        font-size: 14px;
        border-bottom: 1px solid #f6f6f6;
    }
    .btn-circle { width: 30px; height: 30px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; }
    .input-modern { border-radius: 8px; border: 1px solid #ddd; padding: 10px; }
</style>

<div class="row">
   <div class="col-md-12"><?php echo display_msg($msg); ?></div>
   
   <div class="col-md-5">
      <div class="card-modern">
        <div class="header-modern">
          <h4 style="margin:0; font-weight:600;">Agregar Nueva Categoría</h4>
        </div>
        <div class="panel-body">
          <form method="post" action="categorie.php">
            <div class="form-group">
                <input type="text" class="form-control input-modern" name="categorie-name" placeholder="Ej: Instrumental Quirúrgico">
            </div>
            <button type="submit" name="add_cat" class="btn btn-info btn-block" style="border-radius:8px; font-weight:600;">Guardar Categoría</button>
          </form>
        </div>
      </div>
   </div>

   <div class="col-md-7">
    <div class="card-modern">
      <div class="header-modern">
        <h4 style="margin:0; font-weight:600;">Categorías Existentes</h4>
      </div>
      <table class="table table-modern" style="margin-bottom:0;">
        <thead>
            <tr>
                <th class="text-center" style="width: 50px;">#</th>
                <th>Nombre de la Categoría</th>
                <th class="text-center" style="width: 100px;">Acciones</th>
            </tr>
        </thead>
        <tbody>
          <?php foreach ($all_categories as $cat): ?>
            <tr>
                <td class="text-center" style="color:#ccc;"><?php echo count_id();?></td>
                <td><strong><?php echo remove_junk(ucfirst($cat['name'])); ?></strong></td>
                <td class="text-center">
                  <div class="btn-group">
                    <a href="edit_categorie.php?id=<?php echo (int)$cat['id'];?>" class="btn btn-xs btn-warning btn-circle" title="Editar"><i class="glyphicon glyphicon-pencil"></i></a>
                    <a href="delete_categorie.php?id=<?php echo (int)$cat['id'];?>" class="btn btn-xs btn-danger btn-circle" title="Eliminar"><i class="glyphicon glyphicon-remove"></i></a>
                  </div>
                </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
   </div>
</div>

<?php include_once('layouts/footer.php'); ?>