<?php
session_start();
require_once "../db/dbconnect.php";

$featured_products = mysqli_query($conn, "SELECT * FROM products LIMIT 4");
?>

<?php include "navbar.php"; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Computer Store</title>

    <link rel="stylesheet" href="../node_modules/bootstrap/dist/css/bootstrap.min.css">
    <style>
        /* Hero Section */
        .hero-section {
            height: 75vh;
            background: 
                linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.55)),
                url('assets/images/hero-bg.jpg') center/cover no-repeat;
        }

        .hero-section h1 {
            font-size: 3.2rem;
        }

        /* Category Cards */
        .category-card {
            transition: 0.3s ease;
            padding: 30px;
            border-radius: 15px;
        }

        .category-card:hover {
            transform: translateY(-7px);
            box-shadow: 0px 8px 20px rgba(0,0,0,0.15);
        }

        .category-icon {
            font-size: 50px;
            margin-bottom: 15px;
            color: #0d6efd;
        }

        /* Product Cards */
        .product-card {
            transition: 0.3s ease;
            border-radius: 15px;
            overflow: hidden;
        }

        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0px 8px 20px rgba(0,0,0,0.15);
        }

        .product-card img {
            object-fit: cover;
            height: 180px;
            border-radius: 12px;
        }

        .price {
            font-weight: bold;
            color: #0d6efd;
        }
    </style>
</head>

<body>

<!-- HERO SECTION -->
<section class="hero-section text-white d-flex align-items-center">
    <div class="container text-center">
        <h1 class="fw-bold">Your One-Stop Computer Store</h1>
        <p class="lead mb-4">Shop the latest laptops, desktops, and accessories.</p>
        
        <a href="products.php" class="btn btn-primary btn-lg px-4 py-2">
            Shop Now
        </a>
    </div>
</section>


<!-- CATEGORY SECTION -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center fw-bold mb-4">Shop by Category</h2>

        <div class="row g-4">

            <div class="col-md-4">
                <a href="products.php?cat=laptops" style="text-decoration:none; color:inherit;">
                    <div class="category-card text-center border shadow-sm">
                        <div class="category-icon">💻</div>
                        <h4>Laptops</h4>
                    </div>
                </a>
            </div>

            <div class="col-md-4">
                <a href="products.php?cat=desktops" style="text-decoration:none; color:inherit;">
                    <div class="category-card text-center border shadow-sm">
                        <div class="category-icon">🖥️</div>
                        <h4>Desktops</h4>
                    </div>
                </a>
            </div>

            <div class="col-md-4">
                <a href="products.php?cat=accessories" style="text-decoration:none; color:inherit;">
                    <div class="category-card text-center border shadow-sm">
                        <div class="category-icon">🎧</div>
                        <h4>Accessories</h4>
                    </div>
                </a>
            </div>

        </div>
    </div>
</section>



<!-- FEATURED PRODUCTS -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">Featured Products</h2>

        <div class="row g-4">

            <?php while ($product = mysqli_fetch_assoc($featured_products)) : ?>
                <div class="col-md-3 col-sm-6">
                    <div class="card product-card p-3 shadow-sm">

                        <img src="../Public/assets/images/<?php echo $product['image_url']; ?>" 
                             class="w-100" alt="<?php echo $product['name']; ?>">

                        <h5 class="mt-3"><?php echo $product['name']; ?></h5>
                        <p class="price">$<?php echo number_format($product['price'], 2); ?></p>

                        <a href="product.php?id=<?php echo $product['id']; ?>" 
                           class="btn btn-outline-primary btn-sm w-100">
                           View Details
                        </a>

                    </div>
                </div>
            <?php endwhile; ?>

        </div>
    </div>
</section>


<script src="../node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php include "footer.php"; ?>
