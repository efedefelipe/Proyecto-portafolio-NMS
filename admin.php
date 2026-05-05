<?php
  $page_title = 'Inventario NMS - Panel de Control';
  require_once('includes/load.php');
  page_require_level(1);
?>
<?php
 
 
 
 $sql_stock = "SELECT SUM(quantity) as total_unidades FROM products";
 $res_stock = $db->query($sql_stock);
 $stock_info = $res_stock->fetch_assoc();

 
 $sql_chart = "SELECT name, quantity FROM products ORDER BY quantity DESC LIMIT 5";
 $res_chart = $db->query($sql_chart);
 
 $labels = []; 
 $data   = []; 
 
 foreach($res_chart as $row){
    $raw_name = $row['name'];
    $clean_name = explode('-', $raw_name)[0]; 
    $clean_name = explode('(', $clean_name)[0]; 
    $clean_name = trim($clean_name);

    if (strlen($clean_name) > 22) {
        $clean_name = substr($clean_name, 0, 22) . '...';
    }
    $labels[] = $clean_name;
    $data[]   = (int)$row['quantity'];
 }
 $js_labels = json_encode($labels);
 $js_data   = json_encode($data);

 
 $sql_loc = "SELECT location, SUM(quantity) as cant FROM products WHERE quantity > 0 GROUP BY location ORDER BY location ASC";
 $res_loc = $db->query($sql_loc);

 
 $sql_cat  = "SELECT c.name, SUM(p.quantity) as total ";
 $sql_cat .= "FROM products p ";
 $sql_cat .= "LEFT JOIN categories c ON c.id = p.categorie_id ";
 $sql_cat .= "GROUP BY c.name";
 $res_cat  = $db->query($sql_cat);

 $cat_labels = [];
 $cat_data   = [];

 foreach($res_cat as $cat_row){
     $cat_name = !empty($cat_row['name']) ? $cat_row['name'] : 'Sin Categoría';
     $cat_labels[] = $cat_name;
     $cat_data[]   = (int)$cat_row['total'];
 }
 $js_cat_labels = json_encode($cat_labels);
 $js_cat_data   = json_encode($cat_data);
?>

<?php include_once('layouts/header.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
    
    body { background-color: #f4f7f6; font-family: 'Poppins', sans-serif; color: #555; }
    
    
    .card-pro {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.03);
        margin-bottom: 20px;
        overflow: hidden;
        border: 1px solid rgba(0,0,0,0.03);
    }
    
   
    .card-header-pro {
        padding: 15px 25px;
        border-bottom: 1px solid #f0f0f0;
        font-weight: 700;
        font-size: 12px;
        color: #b0bec5;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    
    .icon-bubble {
        width: 60px; height: 60px;
        background: #e0f7fa;
        color: #006064;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 24px;
        margin: 0 auto 10px auto;
    }
    
    
    .stat-number { font-size: 52px; font-weight: 700; color: #006064; line-height: 1; margin-bottom: 5px; }
    .stat-label { font-size: 11px; color: #78909c; text-transform: uppercase; font-weight: 600; }

    
    .table-modern th { border:none; color:#cfd8dc; font-size:10px; text-transform:uppercase; padding:12px 20px; }
    .table-modern td { border-top:1px solid #f8f9fa; padding:12px 20px; font-size:13px; font-weight:500; color:#455a64; }
</style>

<div class="row" style="margin-top: 20px;">
   <div class="col-md-12"><?php echo display_msg($msg); ?></div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card-pro text-center" style="padding: 30px 20px; height: 380px;">
            <div class="icon-bubble">
                <i class="glyphicon glyphicon-th"></i>
            </div>
            <div class="stat-label">Stock Total</div>
            <div class="stat-number"><?php echo number_format($stock_info['total_unidades'], 0, ',', '.'); ?></div>
            
            <div style="margin-top: 20px;">
                <span style="background:#e0f2f1; color:#00695c; padding:6px 12px; border-radius:15px; font-size:11px; font-weight:bold;">
                    <i class="glyphicon glyphicon-ok-circle"></i> Inventario al día
                </span>
            </div>
            
            <hr style="border-top: 1px solid #f0f0f0; margin: 25px 0;">
            <small style="color:#b0bec5; font-size: 11px;">Información consolidada de todas las bodegas.</small>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card-pro" style="height: 380px;">
            <div class="card-header-pro">Top 5: Mayor Volumen</div>
            <div style="padding: 15px 25px; height: 320px;">
                <canvas id="stockChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row">
    
    <div class="col-md-8">
        <div class="card-pro" style="height: 380px; overflow-y: auto;">
            <div class="card-header-pro">Distribución por Centros</div>
            <table class="table table-hover table-modern" style="margin:0;">
                <thead>
                    <tr>
                        <th>Ubicación</th>
                        <th class="text-center">Estado</th>
                        <th class="text-center">Total</th>
                        <th class="text-center">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($res_loc as $loc): ?>
                    <tr>
                        <td><strong><?php echo remove_junk($loc['location']); ?></strong></td>
                        <td class="text-center">
                            <span style="color:#26a69a; font-size:10px; background:rgba(38,166,154,0.1); padding:3px 8px; border-radius:4px;">Activo</span>
                        </td>
                        <td class="text-center">
                            <strong style="font-size:14px; color:#37474f;"><?php echo $loc['cant']; ?></strong>
                        </td>
                        <td class="text-center">
                            <a href="product.php?location_filter=<?php echo urlencode($loc['location']); ?>" class="btn btn-xs btn-default" style="border-radius:20px; font-size:10px; color:#555;">VER</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-pro" style="height: 380px;">
            <div class="card-header-pro">Por Categoría</div>
            <div style="padding: 20px; height: 320px; display: flex; justify-content: center; align-items: center;">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>
    </div>

</div>

<script>
 
  const ctx = document.getElementById('stockChart').getContext('2d');
  
  let gradient = ctx.createLinearGradient(0, 0, 400, 0);
  gradient.addColorStop(0, '#4dd0e1');
  gradient.addColorStop(1, '#00838f');

  new Chart(ctx, {
      type: 'bar',
      data: {
          labels: <?php echo $js_labels; ?>, 
          datasets: [{
              label: 'Unidades',
              data: <?php echo $js_data; ?>,
              backgroundColor: gradient,
              borderRadius: 6,      
              barThickness: 30,     
          }]
      },
      options: {
          indexAxis: 'y', 
          responsive: true,
          maintainAspectRatio: false,
          plugins: { legend: {display:false} },
          scales: {
              x: { 
                  grid: {display:false}, 
                  ticks: {font:{family:'Poppins', size:10}, color:'#b0bec5'} 
              },
              y: { 
                  grid: {display:false}, 
                  ticks: {font:{family:'Poppins', size:11, weight:'500'}, color:'#546e7a'} 
              }
          }
      }
  });

  
  const ctxCat = document.getElementById('categoryChart').getContext('2d');

  new Chart(ctxCat, {
      type: 'doughnut',
      data: {
          labels: <?php echo $js_cat_labels; ?>,
          datasets: [{
              data: <?php echo $js_cat_data; ?>,
              backgroundColor: [
                  '#009688', 
                  '#ffca28', 
                  '#ef5350', 
                  '#42a5f5', 
                  '#ab47bc', 
                  '#8d6e63', 
                  '#78909c'  
              ],
              borderWidth: 0,
              hoverOffset: 4
          }]
      },
      options: {
          responsive: true,
          maintainAspectRatio: false,
          cutout: '70%', 
          plugins: {
              legend: {
                  position: 'bottom',
                  labels: {
                      usePointStyle: true,
                      font: { family: 'Poppins', size: 10 },
                      padding: 15
                  }
              }
          }
      }
  });
</script>

<?php include_once('layouts/footer.php'); ?>