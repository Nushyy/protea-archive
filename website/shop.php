<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Protea Archive</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    @import url('https://fonts.googleapis.com/css2?family=Caprasimo&family=Outfit:wght@100..900&family=Vollkorn:ital,wght@0,400..900;1,400..900&display=swap');

        body{
            background-color: white;
            color: black;
        }

        /* navbar */
        .navbar{
            background: white;
            border-bottom: 1px solid black;
            padding: 15px 40px;
        }

        .navbar-nav{
            margin-left: auto;
        }

        .nav-link{
            color: black;
            margin-left: 20px;
        }

        .nav-link:hover{
            text-decoration: underline;
        }

        /* hero image */
        .hero-image{
            width: 100%;
            height: 500px;
            object-fit:cover;
            border-radius: 30px;
        }

        /* section spacing */
        section{
            padding: 60px 0;
        }

        /* buttons */
        .custom-btn{
            background-color: #02aa4598;
            font-family: "Vollkorn", serif;
            font-size: 13px;
            color: darkblue;
            border: none;
            padding: 7px 15px;
            border-radius: 4px;
            text-decoration: none;
        }

        .custom-btn:hover{
            opacity: 0.9;
        }

        .hhome{
            font-size: 35px;
            font-weight: 700;
        }

        /* cards */
        .custom-card img{
            border-radius: 30px;
            object-fit: cover;
        }

        /* slider images */
        .slider-img{
            width: 100%;
            height: 350px;
            object-fit: cover;
            border-radius: 30px;
        }

        /* feature images */
        .feature-img{
            width: 180px;
            height: 180px;
            object-fit: cover;
            border-radius: 30px;
        }

        /* divider */
        hr{
            border: 1px solid black;
        }

        footer{
            border-top: 1px solid black;
            padding: 50px 0;
            background-color: black;
            color: white;
        }
    </style>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">

    <div class="container-fluid">

        <!-- LOGO -->
        <a class="navbar-brand" href="#">
            <img src="../assets/images/logo name.png" height="30">
        </a>

        <!-- MOBILE TOGGLE -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- LINKS -->
        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav">

                <li class="nav-item">
                    <a class="nav-link" href="shop.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="about.php">About</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="products.php">Products</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="verified_sellers.php">Verified Sellers</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="wishlist.php">Wishlist</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="cart.php">Cart</a>
                </li>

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

                <?php if(isset($_SESSION['user_id'])){ ?>

                    <li class="nav-item">
                        <a class="nav-link" href="../logout.php">Logout</a>
                    </li>

                <?php } else { ?>

                    <li class="nav-item">
                        <a class="nav-link" href="../login.php">Login</a>
                    </li>

                <?php } ?>

            </ul>

        </div>

    </div>

</nav>

<!-- HERO SECTION -->
<section class="container">

    <!-- LOGO NAME -->
    <div class="mb-5">
        <img src="../assets/images/logo name.png" class="img-fluid">
    </div>

    <!-- HERO IMAGE -->
    <img src="../assets/images/bags.jpg" class="hero-image">

</section>

<!-- WHO WE ARE -->
<section class="container text-center">

    <p style="font-size: 13px; font-weight: 500;">WHO WE ARE</p>

    <p class="mt-4" style="font-size: 30px; font-weight: 500;">
        We're Protea Archive and we're here to <br> help you spice up your wardrobe without <br> breaking your wallet.
    </p>

    <a href="about.php" class="custom-btn">
        • ABOUT US
    </a>

</section>

<!-- PRODUCT SLIDER -->
<section class="container-fluid">

    <div id="productCarousel" class="carousel slide" data-bs-ride="carousel">

        <div class="carousel-inner">

            <!-- SLIDE 1 -->
            <div class="carousel-item active">

                <div class="d-flex justify-content-center gap-4">

                    <img src="../assets/images/pants.jpg" class="slider-img w-25">
                    <img src="../assets/images/bead chains.jpg" class="slider-img w-25">
                    <img src="../assets/images/sa bead bracelet.jpg" class="slider-img w-25">

                </div>

            </div>

            <!-- SLIDE 2 -->
            <div class="carousel-item">

                <div class="d-flex justify-content-center gap-4">

                    <img src="../assets/images/thrift stuffs 2.jpg" class="slider-img w-25">
                    <img src="../assets/images/tops.jpg" class="slider-img w-25">
                    <img src="../assets/images/shoes 2.jpg" class="slider-img w-25">

                </div>

            </div>

        </div>

    </div>

</section>

<!-- WHAT WE DO -->
<section class="container text-center">

    <p class="hhome">WHAT WE DO</p>

    <p class="mt-4">
        We bring a touch of that simple magic into your world.
    </p>

</section>

<hr>

<!-- FEATURE 1 -->
<section class="container text-center">
    <p class="hhome">1</p>

    <img src="../assets/images/clothes folded.jpg" class="feature-img mb-4">

    <p class="hhome">BUY & SELL PRE-LOVED WOMEN'S CLOTHING</p>

    <p>
        Promoting thrifting + sustainable fashion
    </p>

</section>

<hr>

<!-- FEATURE 2 -->
<section class="container text-center">
    <p class="hhome">2</p>

    <img src="../assets/images/thrift sign.jpg" class="feature-img mb-4">

    <p class="hhome">SECURE DIGITAL MARKETPLACE</p>

    <p>
        Verified sellers + integrated payments + safe delivery/meetup options
    </p>

</section>

<hr>

<!-- FEATURE 3 -->
<section class="container text-center">
    <p class="hhome">3</p>

    <img src="../assets/images/fabric sa.jpg" class="feature-img mb-4">

    <h4>Livelihood Empowerment</h4>

    <p>
        Supporting female traders with better infrastructure & legal rights
    </p>

</section>

<hr>

<!-- WORK WITH US -->
<section class="container text-center">

    <img src="../assets/images/shawls.jpg" class="hero-image mb-5">

    <p>WORK WITH US</p>

    <p class="mt-4" style="font-size: 30px; font-weight: 500;">
        Discover how we can add a touch of <br> natural beauty to your next event.
    </p>

    <a href="products.php" class="custom-btn">
        • SHOP NOW
    </a>

</section>

<!-- FOOTER -->
<footer>

    <div class="container">

        <div class="row">

            <!-- CONTACT -->
            <div class="col-md-4">
                <h5>Contact</h5>

                <p>Email: support@proteaarchive.co.za</p>
                <p>Phone: +27 00 000 0000</p>
            </div>

            <!-- FEEDBACK -->
            <div class="col-md-4">
                <h5>Feedback</h5>

                <p>
                    We'd love to hear your thoughts and suggestions.
                </p>
            </div>

            <!-- TERMS -->
            <div class="col-md-4">
                <h5>Information</h5>

                <p>Terms & Conditions</p>
                <p>Privacy Policy</p>
                <p>Safety Guidelines</p>
            </div>

        </div>

        <hr style="border-top: 1px solid white;">

        <p class="text-center">
            © 2026 The Protea Archive. All Rights Reserved.
        </p>

    </div>

</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>