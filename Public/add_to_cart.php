<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php?message=Please login first");
    exit();
}

require_once "../db/dbconnect.php";

if (!isset($_GET['id'])) {
    header("Location: products.php");
    exit();
}

$product_id = $_GET['id'];
$user_id = $_SESSION["user_id"];

$check = mysqli_query($conn, "SELECT * FROM products WHERE id = $product_id");
$product = mysqli_fetch_assoc($check);

if (!$product) {
    header("Location: products.php?error=Product not found");
    exit();
}

$cart_check = mysqli_query($conn, 
    "SELECT * FROM cart WHERE user_id = $user_id AND product_id = $product_id"
);

if (mysqli_num_rows($cart_check) > 0) {
    mysqli_query($conn, 
        "UPDATE cart SET quantity = quantity + 1 
         WHERE user_id = $user_id AND product_id = $product_id"
    );
} else {
    mysqli_query($conn, 
        "INSERT INTO cart (user_id, product_id, quantity) 
         VALUES ($user_id, $product_id, 1)"
    );
}

header("Location: cart.php");
exit();
?>
