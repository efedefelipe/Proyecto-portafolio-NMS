<?php
  $page_title = 'Mi perfil';
  require_once('includes/load.php');
  page_require_level(2);
?>
<?php
  $user_id = (int)$_GET['id'];
  if(empty($user_id)):
    redirect('home.php',false);
  else:
    $user_p = find_by_id('users',$user_id);
  endif;
?>

<?php
    $nombre_usuario = trim($user_p['name']); 
    $cargo_mostrar = "Staff NMS Medica";

    if ($nombre_usuario === 'Felipe Gutierrez') {
        $cargo_mostrar = "Encargado de Logística y Distribución";
    } 
    elseif ($nombre_usuario === 'Madelaine Montalva') {
        $cargo_mostrar = "Encargada de productos";
    }
    elseif ($nombre_usuario === 'María Paz Aulestia') {
        $cargo_mostrar = "Encargada de productos";
    }
    elseif ($nombre_usuario === 'Rodrigo Díaz') {
        $cargo_mostrar = "Gerente General - CEO";
    }
    elseif ($nombre_usuario === 'Cinthya Espinoza') {
        $cargo_mostrar = "Gerente de Administración y Finanzas";
    }
    elseif ($nombre_usuario === 'Fabiola León') {
        $cargo_mostrar = "Encargada de asistencia comercial y logística";
    }
    elseif ($nombre_usuario === 'Fernanda Correa') {
        $cargo_mostrar = "Asistente de administración y finanzas";
    }
?>

<?php include_once('layouts/header.php'); ?>

<style>
    .profile-card {
        background-color: #fff;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        overflow: hidden;
        border: none;
        margin-top: 20px;
    }
    .profile-header {
        background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
        padding: 40px 15px;
        color: white;
    }
    .profile-img {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        border: 4px solid rgba(255,255,255,0.8);
        box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        object-fit: cover;
    }
    .profile-name {
        margin: 15px 0 2px 0;
        font-weight: 700;
        font-size: 20px;
    }
    .profile-username {
        color: rgba(255,255,255,0.5);
        font-size: 13px;
        margin-bottom: 10px;
    }
    /* Cargo en una sola línea y más pequeño */
    .profile-job {
        color: #4dd0e1;
        font-size: 10px; 
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 600;
        display: block;
        white-space: nowrap; 
    }
    .profile-body {
        padding: 20px;
    }
    .btn-edit-profile {
        background-color: #fff;
        color: #333;
        border: 1px solid #ddd;
        width: 100%;
        padding: 10px;
        border-radius: 5px;
        font-weight: 600;
        display: block;
        text-decoration: none;
        text-align: center;
    }
</style>

<div class="row">
   <div class="col-md-4 col-md-offset-4">
       <div class="panel profile-card">
         <div class="profile-header text-center">
            <img class="profile-img" src="uploads/users/<?php echo $user_p['image'];?>">
            <h3 class="profile-name"><?php echo $user_p['name']; ?></h3>
            <p class="profile-username">@<?php echo $user_p['username']; ?></p>
            <span class="profile-job"><?php echo $cargo_mostrar; ?></span>
         </div>
        <?php if( $user_p['id'] === $user['id']): ?>
         <div class="profile-body">
            <a href="edit_account.php" class="btn-edit-profile">
                <i class="glyphicon glyphicon-pencil"></i> Editar información
            </a>
         </div>
        <?php endif; ?>
       </div>
   </div>
</div>

<?php include_once('layouts/footer.php'); ?>