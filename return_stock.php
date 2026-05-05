<?php
require_once('includes/load.php');
page_require_level(2);

if (session_status() === PHP_SESSION_NONE) { session_start(); }

/* 🔴 Cargar correctamente el usuario logueado */
$user = current_user();
if (!$user || !isset($user['id'])) {
  $session->msg('d','No se pudo identificar el usuario. Inicia sesión nuevamente.');
  redirect('movements.php');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  redirect('movements.php');
}

$movement_id = (int)($_POST['movement_id'] ?? 0);
$product_id  = (int)($_POST['product_id'] ?? 0);
$qty         = (int)($_POST['qty'] ?? 0);

$lot_number  = trim($_POST['lot_number'] ?? '');
$expiry_date = trim($_POST['expiry_date'] ?? '');
$location    = trim($_POST['location'] ?? '');
$memo_raw    = trim($_POST['memo'] ?? '');

if ($movement_id <= 0 || $product_id <= 0 || $qty <= 0 || $memo_raw === '') {
  $session->msg('d', 'Datos inválidos.');
  redirect('movements.php');
}

$lot_number_esc  = $db->escape($lot_number);
$expiry_date_esc = $db->escape($expiry_date);
$location_esc    = $db->escape($location);
$memo_esc        = $db->escape($memo_raw);

$user_id = (int)$user['id'];
$date = make_date();

$mov_rows = find_by_sql("SELECT id, product_id, quantity, type FROM stock_movements WHERE id={$movement_id} LIMIT 1");
$mov = (is_array($mov_rows) && count($mov_rows)) ? $mov_rows[0] : null;

if (!$mov || (int)$mov['product_id'] !== $product_id) {
  $session->msg('d', 'Movimiento base no válido.');
  redirect('movements.php');
}

$max_qty = (int)$mov['quantity'];
if ($qty > $max_qty) {
  $session->msg('d', 'La cantidad ingresada supera la cantidad del movimiento seleccionado.');
  redirect('movements.php');
}

try {
  $db->query("START TRANSACTION");

  $ok1 = $db->query("UPDATE products SET quantity = quantity + {$qty} WHERE id = {$product_id} LIMIT 1");
  if (!$ok1) { throw new Exception('No se pudo actualizar el stock.'); }

  $expiry_sql = "NULL";
  if ($expiry_date !== '' && $expiry_date !== '0000-00-00') {
    $expiry_sql = "'{$expiry_date_esc}'";
  }

  $sql_ins = "INSERT INTO stock_movements
                (product_id, quantity, type, date, memo, lot_number, expiry_date, location, user_id)
              VALUES
                ({$product_id}, {$qty}, 'entrada', '{$date}', '{$memo_esc}', '{$lot_number_esc}', {$expiry_sql}, '{$location_esc}', {$user_id})";

  $ok2 = $db->query($sql_ins);
  if (!$ok2) { throw new Exception('Stock actualizado, pero no se pudo registrar el movimiento.'); }

  $db->query("COMMIT");
  $session->msg('s', 'Entrada registrada y stock actualizado.');
  redirect('movements.php');

} catch (Exception $e) {
  $db->query("ROLLBACK");
  $session->msg('d', 'Error: '.$e->getMessage());
  redirect('movements.php');
}
