<?php
require_once('includes/load.php');
page_require_level(2);

if (session_status() === PHP_SESSION_NONE) { session_start(); }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  redirect('movements.php');
}

$token = $_POST['csrf_token'] ?? '';
if (empty($token) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
  $session->msg('d', 'CSRF inválido.');
  redirect('movements.php');
}

$movement_id = (int)($_POST['movement_id'] ?? 0);
$memo_raw    = trim($_POST['memo'] ?? '');

if ($movement_id <= 0 || $memo_raw === '') {
  $session->msg('d', 'Datos inválidos.');
  redirect('movements.php');
}

$memo = $db->escape($memo_raw);

$sql = "UPDATE stock_movements 
        SET memo='{$memo}'
        WHERE id={$movement_id}
        LIMIT 1";

if ($db->query($sql)) {
  $session->msg('s', 'Comentario actualizado.');
} else {
  $session->msg('d', 'Error al actualizar el comentario.');
}

redirect('movements.php');
