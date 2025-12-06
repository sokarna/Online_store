<?php
session_start();
require_once "../db/dbconnect.php";

if (!isset($_GET['id'])) {
    header("Location: cart.php");
    exit();
}

$cart_id = $_GET['id'];
mysqli_query($conn, "DELETE FROM cart WHERE id = $cart_id AND user_id = ".$_SESSION["user_id"]);

header("Location: cart.php");
exit();
