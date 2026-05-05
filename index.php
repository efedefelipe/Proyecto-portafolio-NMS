<?php
  ob_start();
  require_once('includes/load.php');
  if($session->isUserLoggedIn()) { redirect('admin.php', false);}
?>
<?php include_once('layouts/header.php'); ?>

<style>

header, .navbar, .sidebar, .main-panel, .left-panel { display: none !important; }


body, html {
        height: 100% !important;
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        overflow: hidden !important;
        font-family: 'Arial', sans-serif;
    }


    body::before {
        content: "";
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1;
        

        background: url('libs/images/bodega_fondo.jpg') no-repeat center center fixed;
        background-size: cover;
        

        -webkit-filter: blur(8px);
        filter: blur(8px);
        transform: scale(1.1);
    }


    .login-page {
        position: fixed;
        left: 50%;
        top: 35%; 
        transform: translate(-50%, -50%); 
        

        width: 320px;  
        padding: 25px 25px; 
        
        
        
        background-color: rgba(255, 255, 255, 0.85); 

        
        backdrop-filter: blur(5px);
        
        border-radius: 12px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        text-align: center;
        z-index: 99999;
    }


    .login-heading { margin-bottom: 15px; }
    
    .login-heading img { 
        width: 95px; 
        
        margin-bottom: 5px; 
    }
    
    .login-heading h1 {
        font-size: 22px; 
        color: #002a3a;
        font-weight: 700;
        margin: 0;
    }
    
    .form-group { margin-bottom: 15px; text-align: left; }
    
    .form-control {
        height: 40px; 
        border-radius: 6px;
        border: 1px solid #dce4ec;
        padding-left: 15px;
        font-size: 14px;
        background-color: rgba(249, 251, 253, 0.9); 
        
        width: 100%;
        box-sizing: border-box;
    }
    
    .btn-login {
        width: 100%;
        height: 40px; 
        
        border-radius: 6px;
        background-color: #006064;
        border: none;
        color: white;
        font-size: 15px;
        font-weight: bold;
        text-transform: uppercase;
        cursor: pointer;
        box-shadow: 0 4px 6px rgba(0, 96, 100, 0.2);
        transition: all 0.3s;
    }
    .btn-login:hover { 
        background-color: #004d40; 
        transform: translateY(-2px);
    }
    
    .forgot-password {
        display: block;
        margin-top: 15px;
        color: #555;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
    }
</style>

<div class="login-page">
    <div class="login-heading">
        <img src="libs/images/logo_nms.png" alt="NMS Control Stock">
        <h1>Bienvenido</h1>
    </div>
    
    <?php echo display_msg($msg); ?>
    
    <form method="post" action="auth.php" class="clearfix">
        <div class="form-group">
            <input type="name" class="form-control" name="username" placeholder="Usuario" value="<?php echo isset($_POST['username']) ? $_POST['username'] : ''; ?>" required>
        </div>
        <div class="form-group">
            <input type="password" class="form-control" name="password" placeholder="Contraseña" required>
        </div>
        <div class="form-group">
            <button type="submit" class="btn btn-login">INICIAR SESIÓN</button>
        </div>
    </form>
    
    <a href="recuperar_clave.php">Olvidé mi contraseña</a>
</div>

<?php include_once('layouts/footer.php'); ?>