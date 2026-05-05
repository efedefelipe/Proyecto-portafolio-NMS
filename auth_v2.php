<?php include_once('includes/load.php'); ?>
<?php

$req_fields = array('username', 'password');
validate_fields($req_fields);


$username = remove_junk($_POST['username']);
$password = $_POST['password']; // Se pasa cruda para verificación (hash)

// Si no hay errores de validación (campos vacíos)
if(empty($errors)){

    
    $user = authenticate_v2($username, $password);

    if($user) {
       
        
       
        $session->login($user['id']);
        
        
        updateLastLogIn($user['id']);
        
        // Mensaje de bienvenida estándar
       
        $session->msg("s", "Bienvenido a NMS MEDICA - Acceso Autorizado.");

        
        switch ($user['user_level']) {
            case '1':
                redirect('admin.php', false);
                break;
            case '2':
                redirect('special.php', false);
                break;
            default:
                redirect('home.php', false);
                break;
        }

    } else {
        
        sleep(2); 

        $session->msg("d", "Usuario o contraseña incorrectos.");
        redirect('index.php', false);
    }

} else {
    $session->msg("d", $errors);
    redirect('login_v2.php', false);
}
?>