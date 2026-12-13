<?php include '../website/includes/header.php'; ?>
<?php include 'C:\xampp\htdocs\protea_archive\includes\db.php'; ?>

<div class="container flex-grow-1 mt-4">

    <h2>My Wishlist</h2>

    <div class="row mt-4">

        <?php
        // FIX: prevent undefined session error
        $user_id = $_SESSION['user_id'] ?? 0;

        if($user_id == 0){

            $result = false;

        } else {

            $sql = "
                SELECT p.*
                FROM wishlist w
                JOIN products p ON w.product_id = p.product_id
                WHERE w.user_id = '$user_id'
            ";

            $result = mysqli_query($conn, $sql);
        }

        if($result && mysqli_num_rows($result) > 0):

        while($row = mysqli_fetch_assoc($result)):
        ?>

        <div class="col-md-3 mb-4">

            <div class="card p-2">

                <img src="/protea_archive/uploads/<?php echo $row['product_image']; ?>" 
                     class="product-img">

                <h6 class="mt-2"><?php echo $row['product_name']; ?></h6>

                <p>R <?php echo $row['price']; ?></p>

                <div class="d-flex gap-2 mt-2">

                    <a href="product_details.php?id=<?php echo $row['product_id']; ?>" 
                       class="btn btn-dark btn-md flex-fill">
                        View
                    </a>

                    <a href="remove_wishlist.php?id=<?php echo $row['product_id']; ?>" 
                       class="btn btn-outline-danger btn-md flex-fill">
                        Remove
                    </a>

                </div>

            </div>

        </div>

        <?php endwhile; else: ?>

            <?php if($user_id == 0): ?>
                <p class="text-muted">Please log in to view your wishlist.</p>
            <?php else: ?>
                <p>You have no items in your wishlist.</p>
            <?php endif; ?>

        <?php endif; ?>

    </div>
</div>

<?php include '../website/includes/footer.php'; ?>