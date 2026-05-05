<style>
  .menu-modern-user {
      list-style: none;
      padding: 0;
      margin: 0;
      padding-top: 20px; 
      font-family: 'Poppins', sans-serif;
  }
  .menu-modern-user li { margin-bottom: 2px; }
  .menu-modern-user a {
      display: flex; align-items: center; padding: 12px 25px;
      color: #cfd8dc; text-decoration: none;
      font-size: 14px; font-weight: 500;
      border-left: 3px solid transparent; transition: all 0.3s;
  }
  .menu-modern-user a:hover {
      background: rgba(255,255,255,0.05); color: #fff; border-left-color: #00bcd4;
  }
  .menu-modern-user i { margin-right: 15px; font-size: 18px; color: #00bcd4; width: 25px; text-align: center; }
  
  .nav.submenu { display: none; background: rgba(0,0,0,0.2); }
  .nav.submenu li a { padding-left: 55px; font-size: 13px; }
</style>

<ul class="menu-modern-user">
  <li>
    <a href="home.php">
      <i class="glyphicon glyphicon-home"></i>
      <span>Panel de Control</span>
    </a>
  </li>
  
  <li>
    <a href="#" class="submenu-toggle">
      <i class="glyphicon glyphicon-th-large"></i>
      <span>Inventario</span>
    </a>
    <ul class="nav submenu">
       <li><a href="product.php">Ver Productos</a> </li>
       </ul>
  </li>
</ul>