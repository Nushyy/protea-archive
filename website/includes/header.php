<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>The Protea Archive</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="d-flex flex-column min-vh-100">
<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">

    <div class="container-fluid">

        <a class="navbar-brand" href="shop.php">
            <img src="../assets/images/logo name.png" height="30">
        </a>

        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="nav">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item"><a class="nav-link" href="shop.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                <li class="nav-item"><a class="nav-link" href="products.php">Products</a></li>
                <li class="nav-item"><a class="nav-link" href="verified_sellers.php">Verified Sellers</a></li>
                <li class="nav-item"><a class="nav-link" href="wishlist.php">Wishlist</a></li>
                <li class="nav-item"><a class="nav-link" href="cart.php">Cart</a></li>

                <?php if(isset($_SESSION['user_id'])){ ?>

                    <?php if($_SESSION['role_id'] == 1){ ?>
                        <!-- ADMIN -->
                        <li class="nav-item">
                            <a class="nav-link" href="../admin/admin_dashboard.php">
                                Admin Dashboard
                            </a>
                        </li>

                    <?php } elseif($_SESSION['role_id'] == 3){ ?>
                        <!-- BUYER -->
                        <li class="nav-item">
                            <a class="nav-link" href="../buyer/buyer_dashboard.php">
                                Dashboard
                            </a>
                        </li>

                    <?php } elseif($_SESSION['role_id'] == 2){ ?>
                        <!-- SELLER -->
                        <li class="nav-item">
                            <a class="nav-link" href="../seller/seller_dashboard.php">
                                Dashboard
                            </a>
                        </li>

                    <?php } ?>

                <?php } ?>

                <?php if(isset($_SESSION['user_id'])): ?>
                    <li class="nav-item"><a class="nav-link" href="../logout.php">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="../login.php">Login</a></li>
                <?php endif; ?>

            </ul>

        </div>

    </div>

</nav>

