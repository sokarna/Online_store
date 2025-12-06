<?php
// sidebar.php - admin/shared sidebar
?>
<style>
  /* Sidebar base styles */
  .admin-sidebar {
    width: 260px;
    position: fixed;
    top: 0;
    left: 0;
    height: 100vh;
    padding: 28px 18px;
    background: #0f1724; /* dark */
    color: #e6eef8;
    z-index: 9999; /* ensure it stays on top */
    box-shadow: 0 6px 18px rgba(2,6,23,0.35);
  }

  .admin-sidebar h4 {
    font-weight: 700;
    font-size: 20px;
    margin-bottom: 18px;
    color: #ffffff;
  }

  .admin-sidebar .nav-link {
    color: #c7d2fe;
    padding: 10px 12px;
    display: block;
    border-radius: 8px;
    margin-bottom: 8px;
    transition: background .15s, color .15s, transform .08s;
  }

  .admin-sidebar .nav-link:hover,
  .admin-sidebar .nav-link.active {
    background: rgba(255,255,255,0.04);
    color: #ffffff;
    transform: translateX(4px);
  }

  .admin-sidebar .logout-btn {
    margin-top: 20px;
  }

  /* Make room for the fixed sidebar on smaller layouts */
  @media (max-width: 992px) {
    .admin-sidebar { position: relative; width: 100%; height: auto; box-shadow: none; }
  }
</style>

<div class="admin-sidebar">
  <h4>Admin Panel</h4>

  <nav class="nav flex-column">
    <a class="nav-link <?php if(basename($_SERVER['SCRIPT_NAME']) == 'index.php') echo 'active'; ?>" href="index.php">Dashboard</a>
    <a class="nav-link <?php if(basename($_SERVER['SCRIPT_NAME']) == 'products.php') echo 'active'; ?>" href="products.php">Products</a>
    <a class="nav-link <?php if(basename($_SERVER['SCRIPT_NAME']) == 'orders.php') echo 'active'; ?>" href="orders.php">Orders</a>
    <a class="nav-link <?php if(basename($_SERVER['SCRIPT_NAME']) == 'users.php') echo 'active'; ?>" href="users.php">Users</a>
  </nav>

  <div class="logout-btn">
    <a href="logout.php" class="btn btn-danger w-100 mt-3">Logout</a>
  </div>
</div>
