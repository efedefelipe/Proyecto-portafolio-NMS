<?php
require_once('includes/load.php');
page_require_level(2);

if (session_status() === PHP_SESSION_NONE) { session_start(); }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  redirect('movements.php');
}

$csrf = $_POST['csrf_token'] ?? '';
if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $csrf)) {
  $session->msg('d', 'Token inválido.');
  redirect('movements.php');
}

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) {
  $session->msg('d', 'ID inválido.');
  redirect('movements.php');
}

$rows = find_by_sql("SELECT id, product_id, quantity, type FROM stock_movements WHERE id={$id} LIMIT 1");
$mov = (is_array($rows) && count($rows)) ? $rows[0] : null;

if (!$mov) {
  $session->msg('d', 'Movimiento no encontrado.');
  redirect('movements.php');
}

$product_id = (int)$mov['product_id'];
$qty = (int)$mov['quantity'];
$type = $mov['type'];

try {
  $db->query("START TRANSACTION");

  if ($type === 'entrada') {
    $ok = $db->query("UPDATE products SET quantity = quantity - {$qty} WHERE id = {$product_id} LIMIT 1");
    if (!$ok) { throw new Exception('No se pudo ajustar stock (entrada).'); }

    $chk = find_by_sql("SELECT quantity FROM products WHERE id={$product_id} LIMIT 1");
    $qnow = (is_array($chk) && count($chk)) ? (int)$chk[0]['quantity'] : 0;
    if ($qnow < 0) { throw new Exception('Stock quedaría negativo.'); }

  } elseif ($type === 'salida' || $type === 'demo') {
    $ok = $db->query("UPDATE products SET quantity = quantity + {$qty} WHERE id = {$product_id} LIMIT 1");
    if (!$ok) { throw new Exception('No se pudo ajustar stock (salida/demo).'); }
  }

  $del = $db->query("DELETE FROM stock_movements WHERE id = {$id} LIMIT 1");
  if (!$del) { throw new Exception('No se pudo eliminar el movimiento.'); }

  $db->query("COMMIT");
  $session->msg('s', 'Movimiento eliminado y stock ajustado.');
  redirect('movements.php');

} catch (Exception $e) {
  $db->query("ROLLBACK");
  $session->msg('d', 'Error: ' . $e->getMessage());
  redirect('movements.php');
}
