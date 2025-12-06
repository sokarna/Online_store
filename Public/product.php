<?php
session_start();
require_once "../db/dbconnect.php";

// Check if id is provided
if (!isset($_GET['id'])) {
    echo "<h2>No product selected.</h2>";
    exit();
}

$id = $_GET['id'];

// Fetch product
$query = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
$product = mysqli_fetch_assoc($query);

// If product does not exist
if (!$product) {
    echo "<h2>Product not found.</h2>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product['name']; ?> - Online Store</title>

    <link rel="stylesheet" href="../node_modules/bootstrap/dist/css/bootstrap.min.css">

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<?php include "navbar.php"; ?> 

<div class="container py-5">

    <div class="row">

        <div class="col-md-5">
            <img src="assets/images/<?php echo $product['image_url']; ?>" 
                 class="img-fluid rounded shadow" 
                 alt="<?php echo $product['name']; ?>">
        </div>

        <div class="col-md-7">
            <h2 class="fw-bold"><?php echo $product['name']; ?></h2>

            <h4 class="text-primary my-3">$<?php echo number_format($product['price'], 2); ?></h4>

            <p class="text-muted"><?php echo $product['description']; ?></p>

            <p><strong>Category:</strong> <?php echo ucfirst($product['category']); ?></p>

            <?php if ($product['stock'] > 0) : ?>
                <p class="text-success"><strong>In Stock (<?php echo $product['stock']; ?>)</strong></p>
            <?php else: ?>
                <p class="text-danger"><strong>Out of Stock</strong></p>
            <?php endif; ?>


            <?php if ($product['stock'] > 0): ?>
                <a href="add_to_cart.php?id=<?php echo $product['id']; ?>" 
                   class="btn btn-primary btn-lg mt-3">
                    Add to Cart
                </a>
            <?php else: ?>
                <button class="btn btn-secondary btn-lg mt-3" disabled>
                    Out of Stock
                </button>
            <?php endif; ?>

        </div>

    </div>
</div>

<script src="../node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
