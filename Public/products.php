<?php
session_start();
require_once "../config.php";
require_once "../db/dbconnect.php";
if (isset($_GET['cat'])) {
    $cat = $_GET['cat'];
    $products = mysqli_query($conn, "SELECT * FROM products WHERE category='$cat'");
} else {
    $products = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - Online Store</title>

    <link rel="stylesheet" href="../node_modules/bootstrap/dist/css/bootstrap.min.css">

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<?php include "navbar.php"; ?> 

<div class="container py-5">

    <h2 class="fw-bold text-center mb-4">All Products</h2>

    <div class="text-center mb-4">
        <a href="products.php" class="btn btn-outline-dark btn-sm">All</a>
        <a href="products.php?cat=laptops" class="btn btn-outline-dark btn-sm">Laptops</a>
        <a href="products.php?cat=desktops" class="btn btn-outline-dark btn-sm">Desktops</a>
        <a href="products.php?cat=accessories" class="btn btn-outline-dark btn-sm">Accessories</a>
    </div>

    <div class="row g-4">

        <?php while ($p = mysqli_fetch_assoc($products)) : ?>
            <div class="col-md-3">
                <div class="card p-3 shadow-sm">
                     <img src="<?= IMAGE_URL . $p['image_url']; ?>"
                        class="card-img-top rounded"
                        alt="<?= htmlspecialchars($p['name']); ?>">

                    <h5 class="mt-2"><?php echo $p['name']; ?></h5>

                    <p class="text-muted">$ <?php echo number_format($p['price'], 2); ?></p>

                    <a href="product.php?id=<?php echo $p['id']; ?>" 
                       class="btn btn-primary btn-sm">View Details</a>

                </div>
            </div>
        <?php endwhile; ?>

    </div>

</div>

<script src="../node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
