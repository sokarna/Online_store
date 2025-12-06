<?php
session_start();
require "../db/dbconnect.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

$orders = mysqli_query($conn, "
    SELECT * FROM orders 
    WHERE user_id = $user_id 
    ORDER BY order_date DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Orders</title>

    <link rel="stylesheet" href="../node_modules/bootstrap/dist/css/bootstrap.min.css">

    <style>
        .page-wrapper {
            max-width: 900px;
            margin: 40px auto;
        }
        .order-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.07);
            border: 1px solid #f1f1f1;
        }
        .status-badge {
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }
        .status-Pending { background:#e7f0ff; color:#0b5ed7; }
        .status-Shipped { background:#d1e7dd; color:#0f5132; }
        .status-Delivered { background:#cfe2ff; color:#084298; }
        .status-Cancelled { background:#f8d7da; color:#842029; }

        .view-btn {
            background:#212529;
            color:#fff;
            padding:6px 14px;
            border-radius:6px;
            font-size:13px;
        }
        .view-btn:hover { background:#000; }
    </style>
</head>
<body>

<?php include "navbar.php"; ?>

<div class="page-wrapper">

    <h2 class="fw-bold mb-4 text-center">Your Orders</h2>

    <?php if (mysqli_num_rows($orders) == 0): ?>
        <div class="alert alert-info text-center p-4">You have not placed any orders yet.</div>

    <?php else: ?>

    <div class="order-card">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Date</th>
                    <th>Total (Rs)</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>

            <tbody>
            <?php while ($o = mysqli_fetch_assoc($orders)) : ?>
                <tr>
                    <td class="fw-bold">#<?= $o['id'] ?></td>
                    <td><?= $o['order_date'] ?></td>
                    <td><strong>$ <?= number_format($o['total_price']) ?></strong></td>
                    <td><span class="status-badge status-<?= $o['status'] ?>"><?= $o['status'] ?></span></td>
                    <td class="text-end">
                        <a href="order_view.php?id=<?= $o['id'] ?>" class="view-btn">View</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>

        </table>
    </div>

    <?php endif; ?>
</div>

<?php include "footer.php"; ?>
<script src="../node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
