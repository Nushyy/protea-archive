<?php include '../buyer/includes/header.php'; ?>
<?php include 'C:\xampp\htdocs\protea_archive\includes\db.php'; ?>

<div class="container mt-5">

    <h2>My Wishlist</h2>

    <div class="row mt-4">

        <?php
        $user_id = $_SESSION['user_id'];

        $sql = "
            SELECT p.*
            FROM wishlist w
            JOIN products p ON w.product_id = p.product_id
            WHERE w.user_id = '$user_id'
        ";

        $result = mysqli_query($conn, $sql);
        ?>

        <?php if(mysqli_num_rows($result) > 0): ?>

            <?php while($row = mysqli_fetch_assoc($result)): ?>

                <div class="col-md-3 mb-4">
                    <div class="card p-2">

                        <img src="/protea_archive/uploads/<?php echo $row['product_image']; ?>" class="product-img">

                        <h6 class="mt-2"><?php echo $row['product_name']; ?></h6>

                        <p>R <?php echo $row['price']; ?></p>

                        <div class="d-flex gap-2">

                            <a href="../website/product_details.php?id=<?php echo $row['product_id']; ?>" 
                               class="btn btn-dark btn-sm flex-fill">
                                View
                            </a>

                            <a href="remove_wishlist.php?id=<?php echo $row['product_id']; ?>" 
                               class="btn btn-outline-danger btn-sm flex-fill">
                                Remove
                            </a>

                        </div>

                    </div>
                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <p class="text-muted">Your wishlist is empty.</p>

        <?php endif; ?>

    </div>
</div>