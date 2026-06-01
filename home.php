<?php
  $page_title = 'Inicio - NMS MEDICA';
  require_once('includes/load.php');

  page_require_level(3);
?>
<?php

$sql_stock = "SELECT SUM(quantity) as total_unidades FROM products";
$res_stock = $db->query($sql_stock);
$stock_info = $res_stock->fetch_assoc();

$sql_chart = "SELECT name, quantity FROM products ORDER BY quantity DESC LIMIT 5";
$res_chart = $db->query($sql_chart);

$labels = []; 
$data   = []; 

foreach($res_chart as $row)
{
    $clean_name = explode('-', $row['name'])[0];
    $clean_name = trim(explode('(', $clean_name)[0]);

    if (strlen($clean_name) > 15) {
        $clean_name = substr($clean_name, 0, 15) . '...';
    }

    $labels[] = $clean_name;
    $data[]   = (int)$row['quantity'];
}

$js_labels = json_encode($labels);
$js_data   = json_encode($data);

$sql_loc = "SELECT location, SUM(quantity) as cant FROM products WHERE quantity > 0 GROUP BY location ORDER BY location ASC";
$res_loc = $db->query($sql_loc);

$sql_cat = "SELECT c.name, COUNT(p.id) as total FROM products p ";
$sql_cat .= "LEFT JOIN categories c ON p.categorie_id = c.id ";
$sql_cat .= "GROUP BY c.name";
$res_cat = $db->query($sql_cat);

$cat_labels = [];
$cat_data   = [];

foreach($res_cat as $cat){
    $cat_name = $cat['name'] ? $cat['name'] : 'Sin Categoría';
    $cat_labels[] = $cat_name;
    $cat_data[]   = (int)$cat['total'];
}

$js_cat_labels = json_encode($cat_labels);
$js_cat_data   = json_encode($cat_data);
?>

<?php include_once('layouts/header.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
    body {
        background-color: #f4f7f6;
        font-family: 'Poppins', sans-serif;
        color: #555;
    }

    /* Animación para header, menú y sidebar */
    .header,
    .navbar,
    .page-header,
    .sidebar,
    #sidebar,
    .side-menu,
    .nav-side-menu {
        opacity: 0;
        animation: fadeDown 0.8s ease forwards;
    }

    .sidebar,
    #sidebar,
    .side-menu,
    .nav-side-menu {
        animation-delay: 0.15s;
    }

    .sidebar li,
    #sidebar li,
    .side-menu li,
    .nav-side-menu li,
    .nav li {
        opacity: 0;
        animation: fadeMenuItem 0.5s ease forwards;
    }

    .sidebar li:nth-child(1),
    #sidebar li:nth-child(1),
    .side-menu li:nth-child(1),
    .nav-side-menu li:nth-child(1),
    .nav li:nth-child(1) { animation-delay: 0.20s; }

    .sidebar li:nth-child(2),
    #sidebar li:nth-child(2),
    .side-menu li:nth-child(2),
    .nav-side-menu li:nth-child(2),
    .nav li:nth-child(2) { animation-delay: 0.30s; }

    .sidebar li:nth-child(3),
    #sidebar li:nth-child(3),
    .side-menu li:nth-child(3),
    .nav-side-menu li:nth-child(3),
    .nav li:nth-child(3) { animation-delay: 0.40s; }

    .sidebar li:nth-child(4),
    #sidebar li:nth-child(4),
    .side-menu li:nth-child(4),
    .nav-side-menu li:nth-child(4),
    .nav li:nth-child(4) { animation-delay: 0.50s; }

    .sidebar li:nth-child(5),
    #sidebar li:nth-child(5),
    .side-menu li:nth-child(5),
    .nav-side-menu li:nth-child(5),
    .nav li:nth-child(5) { animation-delay: 0.60s; }

    .sidebar li:nth-child(6),
    #sidebar li:nth-child(6),
    .side-menu li:nth-child(6),
    .nav-side-menu li:nth-child(6),
    .nav li:nth-child(6) { animation-delay: 0.70s; }

    .card-pro {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.03);
        margin-bottom: 20px;
        overflow: hidden;
        border: 1px solid rgba(0,0,0,0.03);
        opacity: 0;
        animation: fadeUp 0.8s ease forwards;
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
        width: 60px;
        height: 60px;
        background: #e0f7fa;
        color: #006064;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin: 0 auto 10px auto;
        animation: popIn 0.8s ease forwards;
    }

    .stat-number {
        font-size: 52px;
        font-weight: 700;
        color: #006064;
        line-height: 1;
        margin-bottom: 5px;
    }

    .stat-label {
        font-size: 11px;
        color: #78909c;
        text-transform: uppercase;
        font-weight: 600;
    }

    .table-modern th {
        border: none;
        color: #cfd8dc;
        font-size: 10px;
        text-transform: uppercase;
        padding: 12px 20px;
    }

    .table-modern td {
        border-top: 1px solid #f8f9fa;
        padding: 12px 20px;
        font-size: 13px;
        font-weight: 500;
        color: #455a64;
    }

    .table-modern tbody tr {
        opacity: 0;
        animation: fadeLeft 0.6s ease forwards;
    }

    .table-modern tbody tr:nth-child(1) { animation-delay: 0.7s; }
    .table-modern tbody tr:nth-child(2) { animation-delay: 0.8s; }
    .table-modern tbody tr:nth-child(3) { animation-delay: 0.9s; }
    .table-modern tbody tr:nth-child(4) { animation-delay: 1s; }
    .table-modern tbody tr:nth-child(5) { animation-delay: 1.1s; }
    .table-modern tbody tr:nth-child(6) { animation-delay: 1.2s; }
    .table-modern tbody tr:nth-child(7) { animation-delay: 1.3s; }
    .table-modern tbody tr:nth-child(8) { animation-delay: 1.4s; }

    .animate-1 { animation-delay: 0.35s; }
    .animate-2 { animation-delay: 0.50s; }
    .animate-3 { animation-delay: 0.65s; }
    .animate-4 { animation-delay: 0.80s; }

    @keyframes fadeDown {
        from {
            opacity: 0;
            transform: translateY(-18px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeMenuItem {
        from {
            opacity: 0;
            transform: translateX(-14px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes fadeUp {
        from {
            opacity: 0;
            transform: translateY(25px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeLeft {
        from {
            opacity: 0;
            transform: translateX(-15px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes popIn {
        0% {
            opacity: 0;
            transform: scale(0.7);
        }
        100% {
            opacity: 1;
            transform: scale(1);
        }
    }
</style>

<div class="row" style="margin-top: 20px;">
   <div class="col-md-12"></div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card-pro text-center animate-1" style="padding: 30px 20px; height: 380px;">
            <div class="icon-bubble"><i class="glyphicon glyphicon-th"></i></div>
            <div class="stat-label">Stock Total</div>
            <div class="stat-number" id="stockTotal">
                <?php echo number_format($stock_info['total_unidades'], 0, ',', '.'); ?>
            </div>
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
        <div class="card-pro animate-2" style="height: 380px;">
            <div class="card-header-pro">Top 5: Mayor Volumen</div>
            <div style="padding: 15px 25px; height: 320px;">
                <canvas id="stockChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card-pro animate-3">
            <div class="card-header-pro">Distribución por Centros</div>
            <table class="table table-hover table-modern" style="margin:0;">
                <thead>
                    <tr>
                        <th>Ubicación</th>
                        <th class="text-center">Total</th>
                        <th class="text-center">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($res_loc as $loc): ?>
                    <tr>
                        <td><strong><?php echo remove_junk($loc['location']); ?></strong></td>
                        <td class="text-center">
                            <strong style="font-size:14px; color:#37474f;"><?php echo $loc['cant']; ?></strong>
                        </td>
                        <td class="text-center">
                            <a href="product.php?location_filter=<?php echo urlencode($loc['location']); ?>" class="btn btn-xs btn-default" style="border-radius:20px;">VER</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-pro animate-4" style="height: auto;">
            <div class="card-header-pro">Por Categoría</div>
            <div style="padding: 20px; height: 300px; display:flex; justify-content:center;">
                <canvas id="pieChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
  const ctx = document.getElementById('stockChart').getContext('2d');

  let gradient = ctx.createLinearGradient(0, 0, 400, 0);
  gradient.addColorStop(0, '#26c6da');
  gradient.addColorStop(1, '#0097a7');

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
          animation: {
              duration: 1300,
              easing: 'easeOutQuart'
          },
          plugins: {
              legend: {
                  display: false
              }
          },
          scales: {
              x: {
                  grid: {
                      display: false
                  },
                  ticks: {
                      font: {
                          family: 'Poppins',
                          size: 10
                      }
                  }
              },
              y: {
                  grid: {
                      display: false
                  },
                  ticks: {
                      font: {
                          family: 'Poppins',
                          size: 11
                      }
                  }
              }
          }
      }
  });

  const ctxPie = document.getElementById('pieChart').getContext('2d');

  new Chart(ctxPie, {
      type: 'doughnut',
      data: {
          labels: <?php echo $js_cat_labels; ?>,
          datasets: [{
              data: <?php echo $js_cat_data; ?>,
              backgroundColor: ['#42a5f5', '#66bb6a', '#ffa726', '#ef5350', '#ab47bc', '#8d6e63'],
              borderWidth: 0,
              hoverOffset: 4
          }]
      },
      options: {
          responsive: true,
          maintainAspectRatio: false,
          animation: {
              animateRotate: true,
              animateScale: true,
              duration: 1400,
              easing: 'easeOutQuart'
          },
          plugins: {
              legend: {
                  position: 'bottom',
                  labels: {
                      usePointStyle: true,
                      font: {
                          size: 10
                      }
                  }
              }
          },
          cutout: '65%'
      }
  });
</script>

<?php include_once('layouts/footer.php'); ?>