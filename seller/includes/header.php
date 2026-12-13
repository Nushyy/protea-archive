<!-- seller navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <!-- logo -->
            <a class="navbar-brand" href="#" style="font-family: 'Caprasimo', sans-serif;">
                Protea Archive
            </a>

            <!-- mobile toggle -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sellerNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- navbar links -->
            <div class="collapse navbar-collapse" id="sellerNavbar">

                <ul class="navbar-nav me-auto">

                    <!-- dashboard -->
                    <li class="nav-item">
                        <a class="nav-link active" href="seller_dashboard.php">
                            Dashboard
                        </a>
                    </li>

                    <!-- products -->
                    <li class="nav-item">
                        <a class="nav-link text-white" href="my_products.php">
                            My Products
                        </a>
                    </li>

                    <!-- add product -->
                    <li class="nav-item">
                        <a class="nav-link text-white" href="add_product.php">
                            Add Product
                        </a>
                    </li>

                    <!-- orders -->
                    <li class="nav-item">
                        <a class="nav-link text-white" href="seller_orders.php">
                            Orders
                        </a>
                    </li>

                    <!-- verification -->
                    <li class="nav-item">
                        <a class="nav-link text-white" href="verification.php">
                            Verification
                        </a>
                    </li>

                    <!-- shop -->
                    <li class="nav-item">
                        <a class="nav-link text-white" href="../website/shop.php">
                            Shop
                        </a>
                    </li>

                    <!-- profile -->
                     <li class="nav-item">
                        <a class="nav-link text-white" href="profile.php">
                            Profile
                        </a>
                    </li>

                </ul>

                <!-- seller name -->
                <span class="text-light me-3">
                    <?php echo $_SESSION['full_name']; ?>
                </span>

                <!-- logout -->
                <a href="../logout.php" class="btn btn-outline-light">
                    Logout
                </a>

            </div>
        </div>
    </nav>
