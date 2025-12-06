<?php
// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);
// session_start();
// require_once "../db/dbconnect.php";

// if (!isset($_SESSION["admin_id"])) {
//     header("Location: admin.php");
//     exit();
// }

// $id = $_GET['id'];

// mysqli_query($conn, "DELETE FROM products WHERE id=$id");

// header("Location: products.php");
// exit();
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

session_start();
require_once "../db/dbconnect.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin.php");
    exit();
}

$id = $_GET['id'];

// Remove product from cart first (avoid FK conflict)
mysqli_query($conn, "DELETE FROM cart WHERE product_id = $id");

// Now delete the product
mysqli_query($conn, "DELETE FROM products WHERE id = $id");

header("Location: products.php");
exit();
