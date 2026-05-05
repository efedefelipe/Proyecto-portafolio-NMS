<?php
  require_once('includes/load.php');
  page_require_level(2);

  header('Content-Type: text/csv; charset=utf-8');
  header('Content-Disposition: attachment; filename=reporte_movimientos.csv');

  $output = fopen('php://output', 'w');

  fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

  fputcsv($output, array(
    'ID',
    'Fecha',
    'Código',
    'Producto',
    'Usuario',
    'Tipo',
    'Cantidad',
    'Lote',
    'Vencimiento',
    'Ubicación',
    'Comentario'
  ), ';');

  $sql  = "SELECT
            m.id,
            m.date,
            p.product_code AS codigo,
            p.name AS producto,
            u.name AS usuario,
            m.type,
            m.quantity,
            m.lot_number,
            m.expiry_date,
            m.location,
            m.memo
          FROM stock_movements m
          LEFT JOIN products p ON m.product_id = p.id
          LEFT JOIN users u ON m.user_id = u.id
          ORDER BY m.date DESC";

  $results = $db->query($sql);

  while($row = $results->fetch_assoc()) {

      // Limpieza simple para evitar nulls feos en Excel
      $codigo = (!empty($row['codigo'])) ? $row['codigo'] : '';
      $lote   = (!empty($row['lot_number'])) ? $row['lot_number'] : '';
      $ubic   = (!empty($row['location'])) ? $row['location'] : '';
      $vence  = (!empty($row['expiry_date']) && $row['expiry_date'] !== '0000-00-00') ? $row['expiry_date'] : '';

      fputcsv($output, array(
          $row['id'],
          $row['date'],
          $codigo,
          $row['producto'],
          $row['usuario'],
          ucfirst($row['type']),
          $row['quantity'],
          $lote,
          $vence,
          $ubic,
          $row['memo']
      ), ';');
  }

  fclose($output);
  exit();
?>
