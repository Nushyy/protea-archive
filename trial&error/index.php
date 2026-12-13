<?php
session_start();
include 'C:\xampp\htdocs\protea_archive\includes\db.php';

//fetch latest products
$product_query = "
SELECT products.*, users.full_name
FROM products
JOIN users ON products.seller_id = users.user_id
ORDER BY products.product_id DESC
LIMIT 8
";

$product_result = mysqli_query($conn, $product_query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>The Protea Archive</title>

    <!-- bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- custom css -->
    <link rel="stylesheet" href="index.css">
</head>

<body>

<!-- 🌸 NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark px-4">
    <div class="container-fluid">
        <!-- logo -->
        <a class="navbar-brand fw-bold" href="index.php">
            <img src="assets/images/protea logo.png" style="height:40px; width:auto;">
            The Protea Archive
        </a>
        <!-- mobile toggle -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- navbar links -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="shop.php">Shop</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="about.php">About</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="safety.php">Safety</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="cart.php">
                        <i class="fa-solid fa-cart-shopping"></i>
                    </a>
                </li>

                <?php if(isset($_SESSION['user_id'])){ ?>

                    <!-- seller -->
                    <?php if($_SESSION['role_id'] == 2){ ?>

                        <li class="nav-item">
                            <a class="nav-link" href="seller/seller_dashboard.php">
                                Seller Dashboard
                            </a>
                        </li>

                    <?php } ?>

                    <!-- buyer -->
                    <?php if($_SESSION['role_id'] == 3){ ?>

                        <li class="nav-item">
                            <a class="nav-link" href="buyer/buyer_dashboard.php">
                                My Account
                            </a>
                        </li>

                    <?php } ?>
                    <!-- admin -->
                    <?php if($_SESSION['role_id'] == 1){ ?>

                        <li class="nav-item">
                            <a class="nav-link" href="admin/admin_dashboard.php">
                                Admin
                            </a>
                        </li>

                    <?php } ?>

                    <li class="nav-item ms-2">
                        <a href="logout.php" class="btn btn-sm custom-btn-dark">
                            Logout
                        </a>
                    </li>

                <?php } else { ?>

                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Login</a>
                    </li>

                    <li class="nav-item ms-2">
                        <a href="register.php" class="btn btn-sm custom-btn-light">
                            Register
                        </a>
                    </li>

                <?php } ?>

            </ul>

        </div>

    </div>
</nav>
<!-- 🌸 HERO SECTION -->
<section class="hero-section d-flex align-items-center">

    <div class="container">

        <div class="row align-items-center">

            <!-- text -->
            <div class="col-md-6">

                <h1 class="hero-title">
                    Curated Fashion.<br>
                    Safe Thrifting.<br>
                    Women Empowered.
                </h1>

                <p class="hero-text mt-4">
                    Buy and sell pre-loved fashion safely within South Africa's growing women-led thrift economy.
                </p>

                <div class="mt-4">
                    <a href="shop.php" class="btn custom-btn-dark me-2">
                        Shop Now
                    </a>

                    <a href="register.php" class="btn custom-btn-outline">
                        Become a Seller
                    </a>
                </div>

            </div>

            <!-- image -->
            <div class="col-md-6 text-center">
                <img src="assets/images/hero-fashion.png" class="img-fluid hero-image">
            </div>
        </div>
    </div>
</section>
<!-- 🌸 CATEGORIES -->
<section class="container py-5">

    <div class="text-center mb-5">
        <h2 class="section-title">Shop By Category</h2>
    </div>

    <div class="row g-4">

        <div class="col-md-3">
            <div class="category-card">Dresses</div>
        </div>

        <div class="col-md-3">
            <div class="category-card">Vintage</div>
        </div>

        <div class="col-md-3">
            <div class="category-card">Streetwear</div>
        </div>

        <div class="col-md-3">
            <div class="category-card">Sleepwear</div>
        </div>

    </div>

</section>
<!-- 🌸 TRENDING PRODUCTS -->
<section class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="section-title">Trending Pieces</h2>

        <a href="shop.php" class="view-all-link">
            View All
        </a>
    </div>

    <div class="row g-4">

        <?php while($product = mysqli_fetch_assoc($product_result)){ ?>

        <div class="col-md-3 col-sm-6">

            <div class="product-card">

                <!-- product image -->
                <img src="uploads/<?php echo $product['product_image']; ?>"
                     class="product-image">

                <div class="p-3">

                    <!-- product name -->
                    <h5 class="product-title">
                        <?php echo $product['product_name']; ?>
                    </h5>

                    <!-- seller -->
                    <p class="product-seller">
                        By <?php echo $product['full_name']; ?>
                    </p>
                    <!-- price -->
                    <h6 class="product-price">
                        R<?php echo $product['price']; ?>
                    </h6>

                    <!-- button -->
                    <a href="product_details.php?id=<?php echo $product['product_id']; ?>"
                       class="btn custom-btn-dark w-100 mt-2">
                       View Product
                    </a>

                </div>

            </div>

        </div>

        <?php } ?>

    </div>

</section>
<!-- 🌸 VERIFIED SELLERS SECTION -->
<section class="verified-section py-5">

    <div class="container text-center">

        <h2 class="section-title text-white">
            Verified Protea Sellers
        </h2>

        <p class="text-white mt-3">
            Safe fashion exchange through verified identities and trusted community selling.
        </p>

    </div>

</section>


<!-- 🌸 FOOTER -->
<footer class="footer-section py-4 mt-5">

    <div class="container">

        <div class="row">

            <div class="col-md-4">
                <h5>The Protea Archive</h5>
                <p>South African women-led fashion exchange platform.</p>
            </div>

            <div class="col-md-4">
                <h5>Quick Links</h5>
                <ul class="footer-links">
                    <li><a href="about.php">About</a></li>
                    <li><a href="safety.php">Safety</a></li>
                    <li><a href="shop.php">Shop</a></li>
                </ul>
            </div>

            <div class="col-md-4">
                <h5>Follow Us</h5>

                <i class="fa-brands fa-instagram me-3"></i>
                <i class="fa-brands fa-tiktok me-3"></i>
                <i class="fa-brands fa-facebook"></i>
            </div>
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>