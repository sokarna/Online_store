<?php 
session_start();
require_once "../db/dbconnect.php";
require_once "../config.php"; // important

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin.php");
    exit();
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Basic inputs (escape for safety)
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = floatval($_POST['price']);
    $cat = mysqli_real_escape_string($conn, $_POST['category']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $stock = intval($_POST['stock']);

    // ------ FILE UPLOAD VALIDATION -------
    if (!isset($_FILES['image'])) {
        $message = "No image uploaded.";
    } else {
        $fileError = $_FILES['image']['error'];
        if ($fileError !== UPLOAD_ERR_OK) {
            $message = "Upload error (code $fileError).";
        } else {
            $tmp = $_FILES['image']['tmp_name'];
            $origName = $_FILES['image']['name'];

            // sanitize filename and create unique name
            $ext = pathinfo($origName, PATHINFO_EXTENSION);
            $base = pathinfo($origName, PATHINFO_FILENAME);
            $base = preg_replace('/[^A-Za-z0-9_\-]/', '_', $base);
            $newName = time() . '_' . bin2hex(random_bytes(4)) . '_' . $base . '.' . strtolower($ext);

            // Ensure destination folder exists
            if (!is_dir(IMAGE_DIR)) {
                if (!mkdir(IMAGE_DIR, 0755, true)) {
                    $message = "Failed to create images folder: " . IMAGE_DIR;
                }
            }

            // Final target (absolute path) and move
            $target = image_path($newName);

            if (!isset($message) || $message === "") {
                if (!move_uploaded_file($tmp, $target)) {
                    $message = "Failed to move uploaded file to: $target";
                } else {
                    // Insert into DB (image_url stores just filename)
                    $image_for_db = mysqli_real_escape_string($conn, $newName);

                    $sql = "INSERT INTO products (name, price, category, description, image_url, stock)
                            VALUES ('$name', $price, '$cat', '$description', '$image_for_db', $stock)";
                    if (!mysqli_query($conn, $sql)) {
                        // if DB insert fails, remove the uploaded file to avoid orphan files
                        @unlink($target);
                        $message = "Database error: " . mysqli_error($conn);
                    } else {
                        $message = "Product added successfully!";
                        // Redirect to products list to avoid re-submission (optional)
                        header("Location: products.php?msg=added");
                        exit();
                    }
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link rel="stylesheet" href="../node_modules/bootstrap/dist/css/bootstrap.min.css">
    <style>
        body { overflow-x: hidden !important; }
        .admin-sidebar { position: fixed; top:0; left:0; width:260px; height:100vh; background:#0d1522; color:#fff; }
        .admin-content { margin-left:260px !important; padding:40px; min-height:100vh; width:calc(100% - 260px); overflow-x:hidden !important; }
    </style>
</head>
<body class="bg-light">
<?php include "sidebar.php"; ?>
<div class="admin-content">
    <h2 class="fw-bold mb-3">Add Product</h2>

    <?php if ($message): ?>
        <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <div class="card shadow-sm p-4">
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label>Product Name</label>
                <input type="text" name="name" required class="form-control">
            </div>

            <div class="mb-3">
                <label>Category</label>
                <select name="category" class="form-control">
                    <option value="laptops">Laptops</option>
                    <option value="desktops">Desktops</option>
                    <option value="accessories">Accessories</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Price ($)</label>
                <input type="number" step="0.01" name="price" required class="form-control">
            </div>

            <div class="mb-3">
                <label>Stock Quantity</label>
                <input type="number" name="stock" required class="form-control" min="0" placeholder="10">
            </div>

            <div class="mb-3">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="4"></textarea>
            </div>

            <div class="mb-3">
                <label>Image</label>
                <input type="file" name="image" accept="image/*" required class="form-control">
            </div>

            <button class="btn btn-primary w-100">Add Product</button>
        </form>
    </div>
</div>
</body>
</html>
// session_start();
// require_once "../db/dbconnect.php";

// if (!isset($_SESSION["admin_id"])) {
//     header("Location: admin.php");
//     exit();
// }

// $message = "";

// if ($_SERVER['REQUEST_METHOD'] == 'POST') {

//     $name = $_POST['name'];
//     $price = $_POST['price'];
//     $cat = $_POST['category'];
//     $description = $_POST['description'];
//     $stock = $_POST['stock']; // NEW FIELD

 
//     // Handle Image Upload
//     $image = $_FILES['image']['name'];
//     $tmp = $_FILES['image']['tmp_name'];
// //     if (!move_uploaded_file($tmp, ".../Public/assets/images/" . $image)) {
// //     echo "UPLOAD FAILED!";
// // } else {
// //     echo "UPLOAD SUCCESS!";
// // }

//     move_uploaded_file($tmp, "../public/assets/images/" . $image);

//     // UPDATED SQL (Added stock column)
//     mysqli_query($conn, "
//         INSERT INTO products (name, price, category, description, image_url, stock)
//         VALUES ('$name', '$price', '$cat', '$description', '$image', '$stock')
//     ");

//     $message = "Product added successfully!";
// }
?>
<!-- <!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link rel="stylesheet" href="../node_modules/bootstrap/dist/css/bootstrap.min.css">

    <style>
        body { overflow-x: hidden !important; }

        .admin-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            height: 100vh;
            background: #0d1522;
            color: #fff;
        }

        .admin-content {
            margin-left: 260px !important;
            padding: 40px;
            min-height: 100vh;
            width: calc(100% - 260px);
            overflow-x: hidden !important;
        }
    </style>
</head>

<body class="bg-light">

<?php include "sidebar.php"; ?>

<div class="admin-content">

    <h2 class="fw-bold mb-3">Add Product</h2>

    <?php if ($message): ?>
        <div class="alert alert-success"><?= $message ?></div>
    <?php endif; ?>

    <div class="card shadow-sm p-4">

        <form method="POST" enctype="multipart/form-data">

            <div class="mb-3">
                <label>Product Name</label>
                <input type="text" name="name" required class="form-control">
            </div>

            <div class="mb-3">
                <label>Category</label>
                <select name="category" class="form-control">
                    <option value="laptops">Laptops</option>
                    <option value="desktops">Desktops</option>
                    <option value="accessories">Accessories</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Price (Rs)</label>
                <input type="number" name="price" required class="form-control">
            </div>

            <!-- NEW STOCK FIELD -->
            <div class="mb-3">
                <label>Stock Quantity</label>
                <input type="number" name="stock" required class="form-control" min="0" placeholder="e.g., 10">
            </div>

            <div class="mb-3">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="4"></textarea>
            </div>

            <div class="mb-3">
                <label>Image</label>
                <input type="file" name="image" required class="form-control">
            </div>

            <button class="btn btn-primary w-100">Add Product</button>

        </form>
    </div>

</div>

</body>
</html> -->
