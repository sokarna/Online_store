<?php
session_start();
require_once "../db/dbconnect.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin.php");
    exit();
}

$id = $_GET['id'];
$product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id=$id"));

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = $_POST['name'];
    $price = $_POST['price'];
    $cat = $_POST['category'];
    $description = $_POST['description'];

    if ($_FILES['image']['name'] !== "") {
        $image = $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];
        move_uploaded_file($tmp, "../public/assets/images/" . $image);
    } else {
        $image = $product['image_url'];
    }

    mysqli_query($conn, "
        UPDATE products SET
            name='$name',
            price='$price',
            category='$cat',
            description='$description',
            image_url='$image'
        WHERE id=$id
    ");

    $message = "Product updated!";
    $product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id=$id"));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <link rel="stylesheet" href="../node_modules/bootstrap/dist/css/bootstrap.min.css">
    <style>
/* FIX: Remove horizontal scroll */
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
    color: #fff;
}

/* FIX: Content section takes remaining space cleanly */
.admin-content {
    margin-left: 260px !important;
    padding: 40px;
    min-height: 100vh;
    width: calc(100% - 260px);
    overflow-x: hidden !important;
}
</style>
</head>

<body>

<?php include "sidebar.php"; ?>

<div class="admin-content">

    <h2 class="fw-bold mb-3">Edit Product</h2>

    <?php if ($message): ?>
        <div class="alert alert-success"><?= $message ?></div>
    <?php endif; ?>

    <div class="card p-4 shadow-sm">

        <form method="POST" enctype="multipart/form-data">

            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name" value="<?= $product['name']; ?>" class="form-control">
            </div>

            <div class="mb-3">
                <label>Category</label>
                <select name="category" class="form-control">
                    <option <?= $product['category']=='laptops'?'selected':''; ?>>laptops</option>
                    <option <?= $product['category']=='desktops'?'selected':''; ?>>desktops</option>
                    <option <?= $product['category']=='accessories'?'selected':''; ?>>accessories</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Price (Rs)</label>
                <input type="number" name="price" value="<?= $product['price']; ?>" class="form-control">
            </div>

            <div class="mb-3">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="4"><?= $product['description']; ?></textarea>
            </div>

            <div class="mb-3">
                <label>Current Image</label><br>
                <img src="../Public/assets/images/<?= $product['image_url']; ?>" width="150" class="rounded mb-2">
            </div>

            <div class="mb-3">
                <label>Change Image</label>
                <input type="file" name="image" class="form-control">
            </div>

            <button class="btn btn-warning w-100">Save Changes</button>

        </form>

    </div>

</div>

</body>
</html>
