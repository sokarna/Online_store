<?php
session_start();
require_once "../db/dbconnect.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];

    // Check if email exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $message = "Email already exists!";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        mysqli_query($conn, "
            INSERT INTO users (name, email, password, is_admin)
            VALUES ('$name', '$email', '$hashed', 0)
        ");

        header("Location: login.php?message=Account created! Please login.");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - Online Store</title>
    <link rel="stylesheet" href="../node_modules/bootstrap/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="col-md-5 mx-auto bg-white p-4 shadow">

        <h3 class="text-center mb-4">Create an Account</h3>

        <?php if (!empty($message)) : ?>
            <div class="alert alert-danger"><?php echo $message; ?></div>
        <?php endif; ?>

        <form method="POST">

            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name" required class="form-control">
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" required class="form-control">
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" required class="form-control">
            </div>

            <button class="btn btn-primary w-100">Register</button>

            <p class="mt-3 text-center">
                Already have an account? <a href="login.php">Login</a>
            </p>
        </form>

    </div>
</div>

</body>
</html>
