<?php
session_start();
require_once "../db/dbconnect.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php?message=Please login first");
    exit();
}

$user_id = $_SESSION["user_id"];

// Fetch cart items
$query = mysqli_query($conn, "
    SELECT cart.id AS cart_id, cart.quantity, 
           products.name, products.price, products.image_url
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart - Online Store</title>

    <link rel="stylesheet" href="../node_modules/bootstrap/dist/css/bootstrap.min.css">

    <style>
        body {
            background: #f8f9fc;
        }

        .card-cart {
            max-width: 1000px;
            margin: auto;
            border-radius: 16px;
            padding: 30px;
            background: #ffffff;
            border: none;
            box-shadow: 0 0 30px rgba(0,0,0,0.08);
        }

        .table > :not(caption) > * > * {
            padding: 18px 15px;
        }

        .product-img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 10px;
        }

        .btn-remove {
            padding: 6px 15px;
            border-radius: 8px;
        }

        .checkout-btn {
            padding: 12px 28px;
            border-radius: 10px;
            font-size: 18px;
        }
    </style>
</head>

<body>

<?php include "navbar.php"; ?>

<div class="container py-5">

    <h2 class="fw-bold text-center mb-4">Your Shopping Cart</h2>

    <?php if (empty($cart_items)) : ?>

        <div class="alert alert-info text-center w-50 mx-auto">
            Your cart is empty.
        </div>

    <?php else: ?>

        <div class="card card-cart">

            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Image</th>
                        <th>Product</th>
                        <th>Price (Rs)</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                        <th></th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($cart_items as $item) : ?>
                        <tr>
                            <td>
                                <img src="assets/images/<?php echo $item['image_url']; ?>" 
                                     class="product-img">
                            </td>

                            <td class="fw-semibold"><?php echo $item["name"]; ?></td>

                            <td class="text-primary fw-bold">
                                $ <?php echo number_format($item["price"], 2); ?>
                            </td>

                            <td><?php echo $item["quantity"]; ?></td>

                            <td class="fw-bold">
                                $ <?php echo number_format($item["price"] * $item["quantity"], 2); ?>
                            </td>

                            <td>
                                <a href="remove_from_cart.php?id=<?php echo $item['cart_id']; ?>"
                                   class="btn btn-danger btn-sm btn-remove">
                                    Remove
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="text-end pt-3">
                <h4 class="fw-bold mb-3">
                    Total: <span class="text-success">$ <?php echo number_format($total_price, 2); ?></span>
                </h4>

                <a href="checkout.php" class="btn btn-success checkout-btn">
                    Proceed to Checkout
                </a>
            </div>

        </div>

    <?php endif; ?>

</div>

<script src="../node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
