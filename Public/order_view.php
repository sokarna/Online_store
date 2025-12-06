<?php
session_start();
require_once "../db/dbconnect.php";

// Check logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

// Validate order ID
if (!isset($_GET["id"])) {
    echo "<h2>Invalid order.</h2>";
    exit();
}

$order_id = $_GET["id"];

// Fetch this order
$order = mysqli_query($conn, "
    SELECT * FROM orders 
    WHERE id = $order_id AND user_id = $user_id
");
$orderData = mysqli_fetch_assoc($order);

if (!$orderData) {
    echo "<h3>Order not found.</h3>";
    exit();
}

// Fetch items from the cart history (if you want order_items later, we’ll upgrade this)
$items = mysqli_query($conn, "
    SELECT o.total_price, o.order_date 
    FROM orders o
    WHERE o.id = $order_id
");
$itemsData = mysqli_fetch_assoc($items);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Details</title>
    <link rel="stylesheet" href="../node_modules/bootstrap/dist/css/bootstrap.min.css">
</head>

<body>

<?php include "navbar.php"; ?>

<div class="container py-5">

    <h2 class="fw-bold mb-4">Order Details</h2>

    <div class="card p-4 shadow-sm mb-4">

        <h4 class="mb-3">Order ID: #<?php echo $orderData["id"]; ?></h4>

        <p><strong>Order Date:</strong> <?php echo $orderData["order_date"]; ?></p>
        <p><strong>Total Price:</strong> $<?php echo number_format($orderData["total_price"], 2); ?></p>

        <hr>

        <p>This order was placed successfully.  
           <br>You can check new updates in your order history.</p>

    </div>

    <a href="orders.php" class="btn btn-secondary">Back to Orders</a>
    <a href="index.php" class="btn btn-primary">Return Home</a>

</div>

<script src="../node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
