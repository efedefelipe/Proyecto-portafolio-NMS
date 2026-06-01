<?php $user = current_user(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">

    <title><?php if (!empty($page_title))
           echo remove_junk($page_title);
           elseif(!empty($user))
           echo ucfirst($user['name']);
           else echo "Sistema de Inventario NMS";?>
    </title>
    
    <link rel="icon" type="image/png" href="libs/images/favicon.ico">

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.3.0/css/datepicker3.min.css" />
    <link rel="stylesheet" href="libs/css/main.css?v=<?php echo time(); ?>" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        
        body { font-family: 'Poppins', sans-serif; background-color: #f4f7f6; }
        
        #header {
            height: 80px !important; 
            background-color: #fff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            z-index: 1000;
            position: relative;
        }
        
        .logo {
            background-color: #fff !important; 
            height: 80px !important;        
            width: 250px !important;        
            line-height: 80px !important;
            text-align: center !important;
            padding: 0 !important;
            border-right: 1px solid #f0f0f0;
        }
        
        .logo img {
            height: 65px !important;        
            width: auto !important;
            margin-top: 7px !important;     
            display: inline-block !important;
        }
        
        .header-date {
            margin-top: 30px !important; 
            color: #78909c !important;
            font-size: 14px !important;
            font-weight: 500;
            margin-left: 20px;
        }
        
        .info-menu {
            margin-top: 25px !important; 
            margin-right: 20px;
        }
        
        
        .info-menu li.profile a span {
            font-size: 14px;
            font-weight: 500;
            color: #555;
            vertical-align: middle;
        }

        
        @media (max-width: 768px) {
            
            
            .sidebar {
                position: fixed;
                top: 80px;
                left: -250px; 
                width: 250px;
                height: calc(100% - 80px);
                background: #2c3e50;
                transition: all 0.3s ease;
                z-index: 999;
                overflow-y: auto;
            }
            .sidebar.active {
                left: 0; 
                box-shadow: 5px 0 15px rgba(0,0,0,0.2);
            }

            
            .page {
                margin-left: 0 !important;
                width: 100% !important;
                padding: 15px;
            }

           
            .logo {
                width: 120px !important; 
                border-right: none !important;
            }
            .logo img {
                height: 45px !important; 
                margin-top: 18px !important;
            }
            
            
            .header-date { display: none !important; }
            .info-menu li.profile span { display: none !important; } 
            
            
            #sidebarCollapse {
                margin-top: 25px !important;
                margin-left: 10px !important;
            }
            
            
            .info-menu { margin-top: 20px !important; margin-right: 10px !important; }

            
            .card-pro {
                height: auto !important;
                min-height: auto !important;
                margin-bottom: 20px;
            }
            .card-pro canvas {
                max-height: 250px !important;
            }

            
            .overlay {
                display: none;
                position: fixed;
                width: 100vw;
                height: 100vh;
                background: rgba(0, 0, 0, 0.5);
                z-index: 998;
                top: 0; left: 0;
            }
            .overlay.active { display: block; }
        }


.info-menu .dropdown-menu {
    right: 0 !important;  
    left: auto !important; 
    min-width: 160px;      
    margin-top: 10px;      
}


.info-menu .dropdown-menu::before {
    content: '';
    position: absolute;
    top: -6px;
    right: 15px; 
    width: 12px;
    height: 12px;
    background: #fff;
    transform: rotate(45deg);
    border-top: 1px solid rgba(0,0,0,0.15);
    border-left: 1px solid rgba(0,0,0,0.15);
}
      
    </style>
</head>
<body>

<?php if ($session->isUserLoggedIn()): ?>
    <header id="header">
        
        <button type="button" id="sidebarCollapse" class="btn btn-default visible-xs pull-left" style="background: transparent; border: none; outline: none;">
            <i class="glyphicon glyphicon-menu-hamburger" style="font-size: 24px; color: #555;"></i>
        </button>

        <div class="logo pull-left">
            <img src="libs/images/logo-nms.png" alt="NMS MEDICA">
        </div>
      
        <div class="header-content">
            <div class="header-date pull-left">
                <strong id="live-clock"><?php echo date("d/m/Y g:i a");?></strong>
            </div>
            
            <div class="pull-right clearfix">
                <ul class="info-menu list-inline list-unstyled">
                    <li class="profile">
                        <a href="#" data-toggle="dropdown" class="toggle" aria-expanded="false" style="background: none;">
                            <?php if(!empty($user['image'])): ?>
                                <img src="uploads/users/<?php echo $user['image'];?>" alt="user-image" class="img-circle img-inline" style="width:35px; height:35px; border: 2px solid #eee;">
                            <?php else: ?>
                                <i class="glyphicon glyphicon-user" style="font-size: 24px; color:#555;"></i>
                            <?php endif; ?>
                            <span><?php echo remove_junk(ucfirst($user['name'])); ?> <i class="caret"></i></span>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="profile.php?id=<?php echo (int)$user['id'];?>"><i class="glyphicon glyphicon-user"></i> Perfil</a></li>
                            <li><a href="edit_account.php"><i class="glyphicon glyphicon-cog"></i> Configuración</a></li>
                            <li class="last"><a href="logout.php"><i class="glyphicon glyphicon-off"></i> Salir</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </header>
    
    <div class="sidebar">
        <?php if($user['user_level'] === '1'): ?>
            <?php include_once('admin_menu.php');?>
        <?php elseif($user['user_level'] === '2'): ?>
            <?php include_once('special_menu.php');?>
        <?php elseif($user['user_level'] === '3'): ?>
            <?php include_once('user_menu.php');?>
        <?php endif;?>
    </div>
<?php endif;?>

<div class="page">
    <div class="container-fluid">

<script>
document.addEventListener("DOMContentLoaded", function() {
    
    var overlay = document.createElement('div');
    overlay.className = 'overlay';
    document.body.appendChild(overlay);

    
    var btn = document.getElementById('sidebarCollapse');
    var sidebar = document.querySelector('.sidebar');

    if(btn){
        
        btn.addEventListener('click', function() {
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        });

        
        overlay.addEventListener('click', function() {
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
        });
    }
});
</script>

<script>
  function updateHeaderClock() {
      const now = new Date();
      const options = { weekday: 'long', day: 'numeric', month: 'long', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false };
      const clockBox = document.getElementById('live-clock');
      if(clockBox) {
         
          let timeString = now.toLocaleTimeString('es-ES', options);
          timeString = timeString.charAt(0).toUpperCase() + timeString.slice(1);
          
          clockBox.innerHTML = "<i class='glyphicon glyphicon-time'></i> " + timeString;
      }
  }
  setInterval(updateHeaderClock, 1000);
  updateHeaderClock();
</script>