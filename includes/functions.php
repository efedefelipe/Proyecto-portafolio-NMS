<?php
 $errors = array();


function real_escape($str){
  global $con;
  $escape = mysqli_real_escape_string($con, $str);
  return $escape;
}

function remove_junk($str){
  $str = nl2br($str);
  $str = htmlspecialchars(strip_tags($str, ENT_QUOTES));
  return $str;
}

function first_character($str){
  $val = str_replace('-', " ", $str);
  $val = ucfirst($val);
  return $val;
}

function validate_fields($var){
  global $errors;
  foreach ($var as $field) {
    $val = remove_junk($_POST[$field]);
    if(isset($val) && $val == ''){
      $errors = $field . " no puede estar en blanco.";
      return $errors;
    }
  }
}


function display_msg($msg = ''){
   $output = array();
   if(!empty($msg)) {
      foreach ($msg as $key => $value) {
         $output  = "<div class=\"alert alert-{$key}\">";
         $output .= "<a href=\"#\" class=\"close\" data-dismiss=\"alert\">&times;</a>";
         $output .= remove_junk(first_character($value));
         $output .= "</div>";
      }
      return $output;
   } else {
      return "" ;
   }
}

function redirect($url, $permanent = false)
{
    if (headers_sent() === false)
    {
      header('Location: ' . $url, true, ($permanent === true) ? 301 : 302);
    }
    exit();
}


function page_require_level($require_level){
     global $session;
     
     if (!$session->isUserLoggedIn()) {
         $session->msg('d', 'Por favor inicia sesión.');
         redirect('index.php', false);
     }
     
     $current_user = current_user();
     
     if(!$current_user){
         $session->logout();
         redirect('index.php', false);
     }
     
     $user_level = (int)$current_user['user_level'];

     if ($user_level <= (int)$require_level) {
         return true;
     } else {
         if(basename($_SERVER['PHP_SELF']) === 'home.php') {
             $session->logout(); 
             redirect('index.php', false);
         }
         
         $session->msg("d", "Acceso denegado. No tienes permisos para esta sección.");
         redirect('home.php', false);
     }
}


function display_clp($amount) {
  // Aseguramos que el monto sea un número (float)
  // Configuramos 0 decimales, vacío para el decimal y punto para miles
  return '$' . number_format((float)$amount, 0, '', '.');
}



function read_date($str){
  // Si la cadena está vacía o es la fecha nula de MySQL, devolvemos un texto claro o nada
  if(empty($str) || $str == '0000-00-00' || $str == '0000-00-00 00:00:00') {
    return '<span class="text-muted">N/A</span>';
  }
  
  // Si es válida, aplicamos el formato de Chile
  return date('d/m/Y', strtotime($str));
}

function make_date(){
  return date("Y-m-d H:i:s");
}

function count_id(){
  static $count = 1;
  return $count++;
}

function randString($length = 5)
{
  $str = '';
  $cha = "0123456789abcdefghijklmnopqrstuvwxyz";
  for($x = 0; $x < $length; $x++)
   $str .= $cha[mt_rand(0, strlen($cha) - 1)];
  return $str;
}
?>