<?php
  $page_title = 'Lista de grupos';
  require_once('includes/load.php');
  page_require_level(1);
  $all_groups = find_all('user_groups');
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
    }
    .table-modern thead th {
        background: #fdfdfd;
        color: #888;
        text-transform: uppercase;
        font-size: 11px;
        padding: 15px !important;
        border: none !important;
    }
    .table-modern tbody td {
        vertical-align: middle !important;
        padding: 12px 15px !important;
        font-size: 13px;
        border-bottom: 1px solid #f6f6f6;
    }
    .status-pill {
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
    }
    .status-active { background: #e8f5e9; color: #2e7d32; }
    .status-inactive { background: #ffebee; color: #c62828; }
    .btn-circle { width: 28px; height: 28px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; }
</style>

<div class="row">
  <div class="col-md-12"><?php echo display_msg($msg); ?></div>
</div>

<div class="card-modern">
    <div class="header-modern">
        <h3 style="margin:0; font-weight:600;">Grupos de Usuarios</h3>
        <a href="add_group.php" class="btn btn-info btn-sm" style="border-radius:20px;">Agregar Grupo</a>
    </div>
    
    <table class="table table-modern" style="margin-bottom:0;">
        <thead>
            <tr>
                <th class="text-center" style="width: 50px;">#</th>
                <th>Nombre del Grupo</th>
                <th class="text-center">Nivel del Grupo</th>
                <th class="text-center">Estado</th>
                <th class="text-center" style="width: 100px;">Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach($all_groups as $a_group): ?>
            <tr>
                <td class="text-center"><?php echo count_id();?></td>
                <td><strong><?php echo remove_junk(ucwords($a_group['group_name']))?></strong></td>
                <td class="text-center"><?php echo remove_junk($a_group['group_level'])?></td>
                <td class="text-center">
                    <span class="status-pill <?php echo ($a_group['group_status'] === '1') ? 'status-active' : 'status-inactive'; ?>">
                      <?php echo ($a_group['group_status'] === '1') ? 'Activo' : 'Inactivo'; ?>
                    </span>
                </td>
                <td class="text-center">
                    <div class="btn-group">
                        <a href="edit_group.php?id=<?php echo (int)$a_group['id'];?>" class="btn btn-xs btn-warning btn-circle" title="Editar">
                            <i class="glyphicon glyphicon-pencil"></i>
                        </a>
                        <a href="delete_group.php?id=<?php echo (int)$a_group['id'];?>" class="btn btn-xs btn-danger btn-circle" title="Eliminar">
                            <i class="glyphicon glyphicon-remove"></i>
                        </a>
                    </div>
                </td>
            </tr>
        <?php endforeach;?>
        </tbody>
    </table>
</div>

<?php include_once('layouts/footer.php'); ?>