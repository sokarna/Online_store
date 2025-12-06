<?php
session_start();
require_once "../db/dbconnect.php";

// Must be logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php?message=Please login fi$t");
    exit();
}

$user_id = $_SESSION["user_id"];

// Fetch cart items
$query = mysqli_query($conn, "
    SELECT cart.*, products.name, products.price, products.id AS product_id, products.image_url
    FROM cart
    INNER JOIN products ON cart.product_id = products.id
    WHERE cart.user_id = $user_id
");

$cart_items = [];
$total_price = 0;

while ($row = mysqli_fetch_assoc($query)) {
    $cart_items[] = $row;
    $total_price += $row["price"] * $row["quantity"];
}

// If cart is empty
if (empty($cart_items)) {
    header("Location: cart.php?message=Cart is empty");
    exit();
}

// Handle checkout submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    mysqli_query($conn, "
        INSERT INTO orders (user_id, total_price, order_date, status) 
        VALUES ($user_id, $total_price, NOW(), 'Pending')
    ");

    $order_id = mysqli_insert_id($conn);

    foreach ($cart_items as $item) {
        $pid = $item["product_id"];
        $qty = $item["quantity"];
        $price = $item["price"];

        mysqli_query($conn, "
            INSERT INTO order_items (order_id, product_id, quantity, price)
            VALUES ($order_id, $pid, $qty, $price)
        ");
    }

    // Clear cart
    mysqli_query($conn, "DELETE FROM cart WHERE user_id = $user_id");

    header("Location: order_success.php?id=$order_id");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Checkout - Online Store</title>
    <link rel="stylesheet" href="../node_modules/bootstrap/dist/css/bootstrap.min.css">

    <style>
        body {
            background: #f8f9fc;
        }

        .checkout-card {
            max-width: 1000px;
            margin: auto;
            padding: 40px;
            border-radius: 16px;
            background: white;
            box-shadow: 0 0 30px rgba(0,0,0,0.08);
            border: none;
        }

        .summary-item {
            padding: 20px 5px;
        }

        .product-img {
            width: 65px;
            height: 65px;
            object-fit: cover;
            border-radius: 10px;
            margin-right: 15px;
        }

        .place-order-btn {
            padding: 14px 28px;
            border-radius: 10px;
            font-size: 18px;
        }
    </style>
</head>

<body>

<?php include "navbar.php"; ?>

<div class="container py-5">

    <h2 class="fw-bold text-center mb-4">Checkout</h2>

    <div class="checkout-card">

        <h4 class="fw-bold mb-4">Order Summary</h4>

        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Price ($)</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($cart_items as $item): ?>
                    <tr class="summary-item">

                        <td class="d-flex align-items-center">
                            <img src="assets/images/<?php echo $item['image_url']; ?>" 
                                 class="product-img">
                            <span class="fw-semibold"><?php echo $item["name"]; ?></span>
                        </td>

                        <td><?php echo $item["quantity"]; ?></td>

                        <td>$ <?php echo number_format($item["price"], 2); ?></td>

                        <td class="fw-bold text-success">
                            $ <?php echo number_format($item["price"] * $item["quantity"], 2); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="text-end mt-4">
            <h4>Total: 
                <strong class="text-success">$ <?php echo number_format($total_price, 2); ?></strong>
            </h4>

            <form method="POST" class="mt-3">
                <button class="btn btn-success place-order-btn w-100">
                    Place Order
                </button>
            </form>
        </div>

    </div>

</div>

<script src="../node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
