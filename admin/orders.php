<?php
session_start();
require_once "../db/dbconnect.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin.php");
    exit();
}

// Fetch all orders with customer info
$orders = mysqli_query($conn, "
    SELECT orders.*, users.name AS customer_name
    FROM orders
    JOIN users ON orders.user_id = users.id
    ORDER BY orders.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Orders</title>
    <link rel="stylesheet" href="../node_modules/bootstrap/dist/css/bootstrap.min.css">

<style>
body { overflow-x: hidden; }
.admin-content { margin-left: 260px; padding: 40px; }
</style>

</head>

<body style="background:#f5f6fa;">

<?php include "sidebar.php"; ?>

<div class="admin-content">

    <h2 class="fw-bold mb-4">Orders</h2>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Customer</th>
                        <th>Total (Rs)</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>View</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while ($o = mysqli_fetch_assoc($orders)) : ?>
                        <tr>
                            <td><?= $o['id'] ?></td>

                            <td><?= $o['customer_name'] ?></td>

                            <td>
                                <strong>$ <?= number_format($o['total_price'], 2) ?></strong>
                            </td>

                            <td>
                                <span class="badge bg-primary">
                                    <?= $o['status'] ?>
                                </span>
                            </td>

                            <td><?= $o['order_date'] ?></td>

                            <td>
                                <a href="order_view.php?id=<?= $o['id'] ?>" 
                                   class="btn btn-sm btn-dark">View</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>

            </table>

        </div>
    </div>

</div>

</body>
</html>
