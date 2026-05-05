<?php
  require_once('includes/load.php');
  // Verificar que el usuario esté logueado
  if(!$session->isUserLoggedIn()) { redirect('index.php', false); }

  if(isset($_POST['update_stock'])){
      
      $p_id  = (int)$_POST['product_id'];
      $qty   = (int)$_POST['quantity'];
      $type  = $_POST['type']; // Recibe 'add' o 'remove'
      $date  = make_date();
      $user_id = current_user()['id']; // Obtenemos el ID del usuario actual

      // 1. Validaciones básicas
      if(empty($p_id) || empty($qty) || $qty <= 0){
          $session->msg("d", "Error: La cantidad debe ser mayor a 0.");
          redirect('view_product.php?id='.$p_id);
      }

      // 2. Buscamos el producto
      $product = find_by_id('products', $p_id);
      if(!$product){
          $session->msg("d", "Producto no encontrado.");
          redirect('product.php');
      }

      // 3. LÓGICA DE MOVIMIENTO
      if($type === 'add'){
          // --- REPOSICIÓN (SUMAR) ---
          $sql  = "UPDATE products SET quantity = quantity + '{$qty}', date = '{$date}' WHERE id = '{$p_id}'";
          $msg_text = "Stock actualizado: Se agregaron {$qty} unidades.";
          $msg_type = "s"; 

      } elseif ($type === 'remove') {
          // --- DESPACHO (RESTAR) ---
          if($product['quantity'] < $qty){
              $session->msg("d", "Error: No hay suficiente stock para sacar {$qty} unidades. (Stock actual: {$product['quantity']})");
              redirect('view_product.php?id='.$p_id);
          }
          $sql  = "UPDATE products SET quantity = quantity - '{$qty}', date = '{$date}' WHERE id = '{$p_id}'";
          $msg_text = "Stock actualizado: Se despacharon {$qty} unidades.";
          $msg_type = "w"; 
      } else {
          redirect('view_product.php?id='.$p_id);
      }

      // 4. EJECUTAMOS LA ACTUALIZACIÓN Y GUARDAMOS EL HISTORIAL
      if($db->query($sql)){
          // ¡AQUÍ ESTÁ LA MAGIA! Guardamos el registro en la tabla nueva
          $sql_history = "INSERT INTO stock_movements (product_id, quantity, type, user_id, date) VALUES ('{$p_id}', '{$qty}', '{$type}', '{$user_id}', '{$date}')";
          $db->query($sql_history);

          $session->msg($msg_type, $msg_text);
          redirect('view_product.php?id='.$p_id);
      } else {
          $session->msg("d", "Error crítico al actualizar la base de datos.");
          redirect('view_product.php?id='.$p_id);
      }

  } else {
      redirect('product.php');
  }
?>