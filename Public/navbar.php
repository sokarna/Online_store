<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-3">
    <div class="container">

        <a class="navbar-brand fw-bold text-primary" href="index.php">
            <span style="font-size: 22px;">OnlineStore</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item mx-2">
                    <a class="nav-link fw-semibold" href="products.php">Products</a>
                </li>

                <?php if (!isset($_SESSION["user_id"])): ?>

                    <li class="nav-item mx-2">
                        <a class="btn btn-outline-primary px-3" href="login.php">Login</a>
                    </li>

                    <li class="nav-item mx-2">
                        <a class="btn btn-primary px-3" href="register.php">Register</a>
                    </li>

                <?php else: ?>

                    

                    <li class="nav-item mx-2">
                        <a class="nav-link fw-semibold" href="orders.php">Orders</a>
                    </li>
                    <li class="nav-item mx-2">
                        <a class="nav-link fw-semibold" href="cart.php">
                            🛒 Cart
                        </a>
                    </li>

                    <li class="nav-item mx-2">
                        <a class="btn btn-danger px-3" href="logout.php">Logout</a>
                    </li>

                <?php endif; ?>

            </ul>
        </div>

    </div>
</nav>
