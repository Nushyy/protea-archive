<?php include '../website/includes/header.php'; ?>
<?php include 'C:\xampp\htdocs\protea_archive\includes\db.php'; ?>

<div class="container flex-grow-1 mt-4">

    <h2>My Cart</h2>

    <div class="row mt-4">

        <?php
        // FIX: prevent undefined session error
        $user_id = $_SESSION['user_id'] ?? 0;

        $total = 0;

        if($user_id == 0){

            $result = false;

        } else {

            $sql = "
                SELECT c.*, p.*
                FROM cart c
                JOIN products p ON c.product_id = p.product_id
                WHERE c.user_id = '$user_id'
            ";

            $result = mysqli_query($conn, $sql);
        }

        if($result && mysqli_num_rows($result) > 0):

        while($row = mysqli_fetch_assoc($result)):

            $subtotal = $row['price'] * $row['quantity'];
            $total += $subtotal;
        ?>

        <div class="col-md-3 mb-4">

            <div class="card p-2">

                <img src="/protea_archive/uploads/<?php echo $row['product_image']; ?>" 
                     class="product-img">

                <h6 class="mt-2"><?php echo $row['product_name']; ?></h6>

                <p>R <?php echo $row['price']; ?></p>

                <p>Qty: <?php echo $row['quantity']; ?></p>

                <p><b>Subtotal: R <?php echo $subtotal; ?></b></p>

                <div class="d-flex gap-2 mt-2">

                    <a href="product_details.php?id=<?php echo $row['product_id']; ?>" 
                       class="btn btn-dark btn-md flex-fill">
                        View
                    </a>

                    <a href="remove_cart.php?id=<?php echo $row['product_id']; ?>" 
                       class="btn btn-outline-danger btn-md flex-fill">
                        Remove
                    </a>

                </div>

            </div>

        </div>

        <?php endwhile; else: ?>

            <p>Your cart is empty.</p>

        <?php endif; ?>

    </div>

    <hr>

    <h4>Total: R <?php echo $total; ?></h4>

    <?php if($result && mysqli_num_rows($result) > 0): ?>

        <a href="checkout.php" class="btn btn-dark" style="background-color: #ac8cc4; border:none;">
            Proceed to Checkout
        </a>

        <a href="products.php" class="btn btn-outline-dark" style="margin-left: 5px;">
            Shop More Items
        </a>

    <?php else: ?>

        <p class="text-muted">Your cart is empty.</p>

        <a href="products.php" class="btn btn-outline-dark w-100">
            Shop Items
        </a>

    <?php endif; ?>

</div>

<?php include '../website/includes/footer.php'; ?>