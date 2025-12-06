<?php
session_start();
require_once "../db/dbconnect.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin.php");
    exit();
}

$id = $_GET['id'];

// ---------------------------
// FETCH ORDER + USER DETAILS
// ---------------------------
$order = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT orders.*, users.name AS customer_name, users.email
    FROM orders
    JOIN users ON orders.user_id = users.id
    WHERE orders.id = $id
"));

// ---------------------------
// FETCH ORDER ITEMS
// ---------------------------
$order_items = mysqli_query($conn, "
    SELECT order_items.*, products.name, products.image_url 
    FROM order_items
    JOIN products ON order_items.product_id = products.id
    WHERE order_items.order_id = $id
");

// ---------------------------
// UPDATE STATUS
// ---------------------------
$message = "";
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $status = $_POST["status"];
    mysqli_query($conn, "UPDATE orders SET status='$status' WHERE id=$id");

    $message = "Order status updated!";
    $order['status'] = $status;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Details</title>
    <link rel="stylesheet" href="../node_modules/bootstrap/dist/css/bootstrap.min.css">

    <style>
        body { overflow-x: hidden; background:#f5f6fa; }
        .admin-content { margin-left:260px; padding:40px; }
        .product-img { width:70px; height:70px; object-fit:cover; border-radius:8px; }
    </style>
</head>

<body>

<?php include "sidebar.php"; ?>

<div class="admin-content">

    <h2 class="fw-bold mb-3">Order #<?= $id ?></h2>

    <?php if ($message) : ?>
        <div class="alert alert-success"><?= $message ?></div>
    <?php endif; ?>

    <!-- ORDER & CUSTOMER INFO -->
    <div class="card p-4 mb-4 shadow-sm border-0">

        <h5 class="fw-bold">Customer Information</h5>
        <p><strong>Name:</strong> <?= $order['customer_name'] ?></p>
        <p><strong>Email:</strong> <?= $order['email'] ?></p>

        <h5 class="fw-bold mt-4">Order Information</h5>
        <p><strong>Total Amount:</strong> $ <?= number_format($order['total_price'], 2) ?></p>
        <p><strong>Date:</strong> <?= $order['order_date'] ?></p>

        <form method="POST" class="mt-2">
            <label class="fw-bold mb-1">Order Status</label>
            <select name="status" class="form-control w-50">
                <option <?= $order['status']=="Pending" ? "selected":"" ?>>Pending</option>
                <option <?= $order['status']=="Processing" ? "selected":"" ?>>Processing</option>
                <option <?= $order['status']=="Shipped" ? "selected":"" ?>>Shipped</option>
                <option <?= $order['status']=="Delivered" ? "selected":"" ?>>Delivered</option>
                <option <?= $order['status']=="Cancelled" ? "selected":"" ?>>Cancelled</option>
            </select>

            <button class="btn btn-primary mt-3">Update Status</button>
        </form>
    </div>

    <!-- ORDER ITEMS -->
    <div class="card p-4 shadow-sm border-0">
        <h5 class="fw-bold mb-3">Ordered Items</h5>

        <?php if (mysqli_num_rows($order_items) == 0): ?>
            <p class="text-muted">No items found for this order.</p>
        <?php else: ?>
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Image</th>
                        <th>Product</th>
                        <th>Qty</th>
                        <th>Price (Rs)</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while ($item = mysqli_fetch_assoc($order_items)) : ?>
                        <tr>
                            <td>
                                <img src="../public/assets/images/<?= $item['image_url'] ?>" class="product-img">
                            </td>
                            <td><?= $item['name'] ?></td>
                            <td><?= $item['quantity'] ?></td>
                            <td>Rs <?= number_format($item['price'], 2) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php endif; ?>

    </div>

</div>

</body>
</html>
