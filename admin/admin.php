<?php
session_start();
require_once "../db/dbconnect.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    // Fetch admin only
    $result = mysqli_query($conn, "
        SELECT * FROM users 
        WHERE email='$email' AND is_admin=1
    ");

    $admin = mysqli_fetch_assoc($result);

    if ($admin && password_verify($password, $admin["password"])) {

        $_SESSION["admin_id"] = $admin["id"];
        $_SESSION["admin_name"] = $admin["name"];

        header("Location: index.php");
        exit();

    } else {
        $message = "Invalid admin credentials!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="../node_modules/bootstrap/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="col-md-4 mx-auto bg-white p-4 shadow rounded">

        <h3 class="text-center mb-4 text-primary">Admin Login</h3>

        <?php if ($message): ?>
            <div class="alert alert-danger"><?php echo $message; ?></div>
        <?php endif; ?>

        <form method="POST">

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" required class="form-control">
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" required class="form-control">
            </div>

            <button class="btn btn-primary w-100">Login</button>

        </form>
    </div>
</div>

</body>
</html>
