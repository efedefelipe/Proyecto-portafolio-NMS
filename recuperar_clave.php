<?php
  require_once('includes/load.php');
  if($session->isUserLoggedIn()) { redirect('home.php', false);}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recuperar Contraseña - NMS MEDICA</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="libs/css/main.css" />
    
    <style>
        body, html {
            height: 100%;
            margin: 0;
            background-color: #f5f5f5;
        }
        .contenedor-total {
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-page {
            width: 100%;
            max-width: 400px;
            padding: 15px;
            margin: auto;
        }
        .panel-default {
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

<div class="contenedor-total">
    <div class="login-page">
        <div class="text-center">
           <h3>Recuperación de Contraseña</h3>
        </div>
        
        <div class="panel panel-default">
            <div class="panel-body text-center">
                <p>Por motivos de seguridad, el restablecimiento automático está desactivado en este servidor.</p>
                <br>
                <div class="alert alert-info">
                    <strong>¿Necesitas entrar?</strong><br>
                    Contacta al Administrador del Sistema:
                    <br><br>
                    <strong>Felipe Gutierrez</strong><br>
                    <small></small>
                </div>
                <br>
                <a href="index.php" class="btn btn-danger">Volver al inicio</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>