<style>
  .brand-wrapper {
      padding: 20px 15px;
      background: rgba(0,0,0,0.15);
      border-bottom: 1px solid rgba(255,255,255,0.05);
      margin-bottom: 15px;
      text-align: center;
  }
  .brand-logo {
      max-height: 60px;
      max-width: 100%;
      width: auto;
      display: inline-block;
      margin-bottom: 5px;
  }
  .brand-subtitle {
      display: block;
      color: #78909c;
      font-family: 'Poppins', sans-serif;
      font-size: 10px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 2px;
      margin-top: 5px;
  }
  .menu-modern { list-style: none; padding: 0; margin: 0; font-family: 'Poppins', sans-serif; }
  .menu-modern li { margin-bottom: 2px; }
  .menu-modern a {
    display: flex; align-items: center; padding: 12px 20px;
    color: #cfd8dc; text-decoration: none; font-size: 13px; font-weight: 500;
    border-left: 3px solid transparent; transition: all 0.2s;
  }
  .menu-modern a:hover {
    background: rgba(255,255,255,0.05); color: #fff; border-left-color: #00bcd4;
  }
  .menu-modern i { margin-right: 12px; font-size: 16px; color: #00bcd4; width: 20px; text-align: center; }
  .nav.submenu { background: rgba(0,0,0,0.2); display: none; list-style: none; padding: 0; }
  .nav.submenu li a { padding-left: 45px; font-size: 12px; color: #90a4ae; }
  .nav.submenu li a:hover { color: #fff; }
</style>

<div class="sidebar-content">
    
    <div class="brand-wrapper">
        <img src="uploads/logo.png" alt="Logo" class="brand-logo" onerror="this.style.display='none'; document.getElementById('alt-logo-sp').style.display='block';">
        <h2 id="alt-logo-sp" style="display:none; color:white; margin:0; font-size:22px;">NMS</h2>
        <span class="brand-subtitle">Operaciones</span>
    </div>

    <ul class="menu-modern">
      <li>
        <a href="home.php">
          <i class="glyphicon glyphicon-home"></i> 
          <span>Panel General</span>
        </a>
      </li>

      <li>
         <a href="#" class="submenu-toggle">
           <i class="glyphicon glyphicon-th-large"></i> 
           <span>Inventario</span>
         </a>
         <ul class="nav submenu">
            <li><a href="product.php">Ver Productos</a></li>
         </ul>
      </li>

      <li>
        <a href="#" class="submenu-toggle">
          <i class="glyphicon glyphicon-transfer"></i>
          <span> Movimientos</span>
        </a>
        <ul class="nav submenu">
           <li><a href="add_movement.php">Registrar Entrada/Salida</a> </li>
           <li><a href="movements.php">Ver Historial</a> </li>
       </ul>
      </li>
      </ul>
</div>