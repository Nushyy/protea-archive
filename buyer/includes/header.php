<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Buyer Area</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .nav-link { color: white !important; }
        body { background: #f8f8f8; }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">

        <a class="navbar-brand" href="buyer_dashboard.php">
            Protea Archive
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#buyerNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="buyerNav">

            <ul class="navbar-nav me-auto">

                <li class="nav-item">
                    <a class="nav-link" href="../buyer/buyer_dashboard.php">Dashboard</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="../website/shop.php">Shop</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="../buyer/my_orders.php">My Orders</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="../buyer/wishlist.php">Wishlist</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="../buyer/profile.php">Profile</a>
                </li>

            </ul>

            <span class="text-light me-3">
                <?php echo $_SESSION['full_name']; ?>
            </span>

            <a href="../logout.php" class="btn btn-outline-light">
                Logout
            </a>

        </div>
    </div>
</nav>