<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Placed</title>
    <link rel="stylesheet" href="../node_modules/bootstrap/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-5 text-center">

    <div class="col-md-6 mx-auto bg-white p-5 shadow">

        <h2 class="fw-bold text-success mb-4">Order Placed Successfully!</h2>

        <p>Your order ID is:</p>

        <h3 class="fw-bold text-primary">
            #<?php echo $_GET["id"]; ?>
        </h3>

        <a href="index.php" class="btn btn-primary mt-4">Return to Home</a>
        <a href="orders.php" class="btn btn-secondary mt-4">View Your Orders</a>

    </div>

</div>

</body>
</html>
