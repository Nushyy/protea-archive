<?php
include '../website/includes/header.php';
include 'C:\xampp\htdocs\protea_archive\includes\db.php';

$id = $_GET['id'];

$sql = "SELECT * FROM products WHERE product_id='$id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
?>

<div class="container flex-grow-1 mt-4">

    <!-- BACK BUTTON -->
    <a href="javascript:history.back()" 
       style="text-decoration:none; color:black; font-size:18px;">
        ← Back
    </a>

    <div class="row mt-3">

        <!-- PRODUCT IMAGE -->
        <div class="col-md-6">
            <img src="/protea_archive/uploads/<?php echo $row['product_image']; ?>" 
                 class="product-img-large">
        </div>

        <!-- PRODUCT INFO -->
        <div class="col-md-6">

            <h2><?php echo $row['product_name']; ?></h2>

            <p>R <?php echo $row['price']; ?></p>

            <p><?php echo $row['description']; ?></p>

            <?php if(isset($_SESSION['user_id'])){ ?>

                <!-- ADD TO CART -->
                <form method="POST" action="cart_add.php">
                    <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>">

                    <button type="submit" class="btn btn-dark w-100 mb-2">
                        Add to Cart
                    </button>
                </form>

                <!-- WISHLIST -->
                <form method="POST" action="wishlist_add.php">
                    <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>">

                    <button type="submit" class="btn btn-outline-dark w-100">
                        Wishlist
                    </button>
                </form>

            <?php } else { ?>

                <!-- GUEST USER BUTTONS -->
                <button class="btn btn-dark w-100 mb-2"
                        data-bs-toggle="modal"
                        data-bs-target="#loginModal">

                    Add to Cart
                </button>

                <button class="btn btn-outline-dark w-100"
                        data-bs-toggle="modal"
                        data-bs-target="#loginModal">

                    Wishlist
                </button>

            <?php } ?>

        </div>

    </div>
</div>

<?php include '../website/includes/footer.php'; ?>

<!-- LOGIN REQUIRED MODAL -->
<div class="modal fade" id="loginModal" tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content" style="border-radius:30px; border:none;">

            <div class="modal-body text-center p-5">

                <h4>Login Required</h4>

                <p class="mt-3 text-muted">
                    Please login or create an account to continue.
                </p>

                <div class="d-flex gap-2 mt-4">

                    <a href="../login.php" class="btn btn-dark w-50">
                        Login
                    </a>

                    <a href="../register.php" class="btn btn-outline-dark w-50">
                        Register
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>