<?php
  
  $page_title = 'Lista de usuarios';
  require_once('includes/load.php');
  page_require_level(1);
  
 
  $all_users = find_by_sql("
    SELECT u.id, u.name, u.username, u.user_level, u.status, u.last_login, u.image, g.group_name 
    FROM users u 
    LEFT JOIN user_groups g ON g.group_level = u.user_level 
    ORDER BY CASE WHEN u.username = 'rdiaz' THEN 0 ELSE 1 END, u.name ASC
  ");
?>

<?php include_once('layouts/header.php'); ?>

<style>
    body { background-color: #f0f2f5; font-family: 'Poppins', sans-serif; }
    .card-users {
        background: #ffffff;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        border: none;
        margin-top: 20px;
        overflow: hidden;
    }
    .header-modern {
        background: #fff;
        padding: 20px 25px;
        border-bottom: 1px solid #f0f0f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .table-modern thead th {
        background-color: #fafafa;
        color: #adb5bd;
        text-transform: uppercase;
        font-size: 11px;
        font-weight: 600;
        padding: 15px !important;
        border: none !important;
    }
    .table-modern tbody td {
        vertical-align: middle !important;
        padding: 12px 15px !important;
        font-size: 13px;
        border-bottom: 1px solid #f9f9f9;
    }
    .user-img {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        margin-right: 12px;
        object-fit: cover;
        border: 2px solid #e0f2f1;
    }
    .badge-role {
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 10px;
        font-weight: 600;
        text-transform: uppercase;
    }
    .role-admin { background: #e0f2f1; color: #00796b; }
    .role-staff { background: #f3e5f5; color: #7b1fa2; }
    
    .status-pill {
        background: #e8f5e9;
        color: #2e7d32;
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 10px;
        font-weight: 700;
    }
    .btn-circle {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
</style>

<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<div class="card-users">
    <div class="header-modern">
        <h3 style="margin:0; font-weight:700; color:#2c3e50;">Gestión de Usuarios</h3>
        <a href="add_user.php" class="btn btn-info" style="border-radius:50px; font-weight:600; font-size:12px;">
            <i class="glyphicon glyphicon-plus"></i> AGREGAR USUARIO
        </a>
    </div>
    
    <table class="table table-modern" style="margin-bottom:0;">
        <thead>
            <tr>
                <th class="text-center" style="width: 50px;">#</th>
                <th>Nombre y Apellido</th>
                <th>Usuario</th>
                <th class="text-center">Rol</th>
                <th class="text-center">Estado</th>
                <th>Último Login</th>
                <th class="text-center" style="width: 100px;">Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach($all_users as $a_user): ?>
            <tr>
                <td class="text-center"><?php echo count_id();?></td>
                <td>
                    <div style="display: flex; align-items: center;">
                        <img src="uploads/users/<?php echo $a_user['image'];?>" class="user-img">
                        <span style="font-weight:600; color:#2c3e50;">
                            <?php echo remove_junk(ucwords($a_user['name']))?>
                            <?php if($a_user['username'] == 'rdiaz'): ?> 
                                <i class="glyphicon glyphicon-star" style="color:#fbc02d; font-size:10px;" title="CEO"></i> 
                            <?php endif; ?>
                        </span>
                    </div>
                </td>
                <td>@<?php echo remove_junk($a_user['username'])?></td>
                <td class="text-center">
                    <?php $clase = ($a_user['user_level'] == 1) ? 'role-admin' : 'role-staff'; ?>
                    <span class="badge-role <?php echo $clase; ?>">
                        <?php echo remove_junk(ucwords($a_user['group_name']))?>
                    </span>
                </td>
                <td class="text-center">
                    <span class="status-pill">ACTIVO</span>
                </td>
                <td>
                    <small style="color:#999;">
                        <i class="glyphicon glyphicon-time"></i> <?php echo read_date($a_user['last_login'])?>
                    </small>
                </td>
                <td class="text-center">
                    <div class="btn-group">
                        <a href="edit_user.php?id=<?php echo (int)$a_user['id'];?>" class="btn btn-xs btn-warning btn-circle" title="Editar">
                            <i class="glyphicon glyphicon-pencil"></i>
                        </a>
                        <a href="delete_user.php?id=<?php echo (int)$a_user['id'];?>" class="btn btn-xs btn-danger btn-circle" title="Eliminar">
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