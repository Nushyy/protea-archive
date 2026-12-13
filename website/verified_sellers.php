<?php include 'includes/header.php'; ?>
<?php include 'C:\xampp\htdocs\protea_archive\includes\db.php'; ?>

<div class="container flex-grow-1 mt-4">

    <p class="hhome">✔ Verified Sellers</p>

    <div class="row">

        <?php
        $sql = "
            SELECT users.*, seller_verifications.*
            FROM seller_verifications
            JOIN users ON users.user_id = seller_verifications.seller_id
            WHERE users.role_id = 2
            AND seller_verifications.verification_status = 'approved'
        ";

        $result = mysqli_query($conn, $sql);

        while($seller = mysqli_fetch_assoc($result)):
        ?>

        <div class="col-md-4 mb-4">

            <div class="card p-3 shadow-sm">

                <!-- SELFIE IMAGE (REAL FROM DB) -->
                <img 
                    src="/protea_archive/uploads/<?php echo $seller['selfie_image']; ?>" 
                    class="img-fluid mb-3 product-img"
                    style="height: 200px; object-fit: cover; border-radius: 20px;"
                >

                <h5 style="font-family: 'Outfit', sans-serif;"><?php echo $seller['full_name']; ?></h5>

                <p class="text-muted">
                    <?php echo $seller['email']; ?>
                </p>

                <span class="badge-approved">
                    ✔ Verified Seller
                </span>

                <hr>

                <p style="font-size: 13px;">
                    ID Verified • Trusted Seller
                </p>

            </div>

        </div>

        <?php endwhile; ?>

    </div>

</div>

<?php include 'includes/footer.php'; ?>