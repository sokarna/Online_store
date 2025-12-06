<?php
session_start();
require_once "../db/dbconnect.php";

// Admin must be logged in
if (!isset($_SESSION["admin_id"])) {
    header("Location: admin.php");
    exit();
}

// Fetch counts
$products = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM products"))[0];
$orders   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM orders"))[0];
$users    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM users WHERE is_admin=0"))[0];
?>
<!DOCTYPE html>
<html>

<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../node_modules/bootstrap/dist/css/bootstrap.min.css">

    <style>
        body {
            background: #f5f6fa;
            margin: 0;
            overflow-x: hidden;
        }

        /* ===== Sidebar ===== */
        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #0d1829;
            color: white;
            padding: 25px;
            z-index: 1000;
        }

        .sidebar h4 {
            font-weight: 700;
        }

        .sidebar a {
            display: block;
            color: #d5dce6;
            padding: 10px 14px;
            margin-bottom: 6px;
            border-radius: 6px;
            text-decoration: none;
            transition: 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #1f2a3b;
            color: white;
        }

        .logout-btn {
            background: #e74c3c;
            border: none;
            padding: 10px;
            width: 100%;
            border-radius: 6px;
            margin-top: 20px;
            color: white;
        }

        /* ===== Navbar ===== */
        .topbar {
            margin-left: 260px;
            height: 70px;
            background: white;
            padding: 20px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.07);
            position: sticky;
            top: 0;
            z-index: 999;
        }

        /* ===== Content ===== */
        .page-content {
            margin-left: 260px;
            padding: 30px;
        }

        .stat-card {
            border-radius: 12px;
            padding: 28px;
            background: white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
        }
    </style>
</head>

<body>

    <!-- ===== Sidebar ===== -->
    <div class="sidebar">
        <h4>Admin Panel</h4>

        <a href="index.php" class="active">Dashboard</a>
        <a href="products.php">Products</a>
        <a href="orders.php">Orders</a>
        <a href="users.php">Users</a>

        <a href="logout.php">
            <button class="logout-btn">Logout</button>
        </a>
    </div>

    <!-- ===== Navbar ===== -->
    <div class="topbar">
        <h5 class="m-0 fw-bold">Dashboard Overview</h5>
        <span class="text-muted">Welcome, <?php echo $_SESSION["admin_name"]; ?></span>
    </div>

    <!-- ===== Main Content ===== -->
    <div class="page-content">

        <div class="row g-4">

            <!-- Products -->
            <div class="col-md-4">
                <div class="stat-card">
                    <h6 class="text-muted">Total Products</h6>
                    <h2 class="fw-bold text-primary"><?php echo $products; ?></h2>
                </div>
            </div>

            <!-- Orders -->
            <div class="col-md-4">
                <div class="stat-card">
                    <h6 class="text-muted">Total Orders</h6>
                    <h2 class="fw-bold text-success"><?php echo $orders; ?></h2>
                </div>
            </div>

            <!-- Users -->
            <div class="col-md-4">
                <div class="stat-card">
                    <h6 class="text-muted">Total Customers</h6>
                    <h2 class="fw-bold text-warning"><?php echo $users; ?></h2>
                </div>
            </div>

        </div>

    </div>

</body>

</html>
