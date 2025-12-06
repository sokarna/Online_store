
<?php
// Source - https://stackoverflow.com/q
// Posted by Abs, modified by community. See post 'Timeline' for change history
// Retrieved 2025-12-02, License - CC BY-SA 4.0

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once "../db/dbconnect.php";
require_once "../config.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin.php");
    exit();
}

$products = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Products</title>
    <link rel="stylesheet" href="../node_modules/bootstrap/dist/css/bootstrap.min.css">

<style>
/* FIX HORIZONTAL SCROLL */
body {
    overflow-x: hidden !important;
}

/* Sidebar stays fixed */
.admin-sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 260px;
    height: 100vh;
    background: #0d1522;
}

/* FIX: Content no-scroll, perfect layout */
.admin-content {
    margin-left: 260px !important;
    padding: 40px;
    min-height: 100vh;
    width: calc(100% - 260px);
    overflow-x: hidden !important;
}
</style>

</head>

<body style="background:#f5f6fa;">

<?php include "sidebar.php"; ?>

<div class="admin-content">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Products</h2>
        <a href="product_add.php" class="btn btn-primary">+ Add Product</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Price ($)</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while ($p = mysqli_fetch_assoc($products)): ?>
                        <tr>
                            <td><?= $p['id'] ?></td>

                            <td>
                                <img src="<?= IMAGE_URL . $p['image_url']; ?>"
     width="70" height="70"
     style="object-fit:cover; border-radius:8px;">
                            </td>

                            <td><?= $p['name'] ?></td>

                            <td><strong> $ <?= number_format($p['price']); ?></strong></td>

                            <td>
                                <a href="product_edit.php?id=<?= $p['id']; ?>" class="btn btn-warning btn-sm">Edit</a>

                                <a href="product_delete.php?id=<?= $p['id']; ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Delete this product?');">
                                    Delete
                                </a>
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
