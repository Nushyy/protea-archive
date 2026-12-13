<?php include '../website/includes/header.php'; ?>
<?php include 'C:\xampp\htdocs\protea_archive\includes\db.php'; ?>

<?php
$user_id = $_SESSION['user_id'];

/* AUTO-FILL PHONE */
$user_sql = mysqli_query($conn, "SELECT phone FROM users WHERE user_id='$user_id'");
$user = mysqli_fetch_assoc($user_sql);
$user_phone = $user['phone'] ?? "";

/* CART */
$sql = "
SELECT c.*, p.*
FROM cart c
JOIN products p ON c.product_id = p.product_id
WHERE c.user_id='$user_id'
";

$result = mysqli_query($conn, $sql);
$total = 0;
?>

<div class="container flex-grow-1 mt-4">

    <h2>Checkout</h2>

    <div class="row">

        <!-- LEFT: FORM -->
        <div class="col-md-7">

            <form method="POST" action="create_order.php">

                <!-- DELIVERY METHOD -->
                <label>Delivery Method</label>
                <select name="delivery_method" id="delivery_method" class="form-control mb-3">
                    <option value="delivery">Delivery</option>
                    <option value="pickup">Pickup</option>
                </select>

                <!-- DELIVERY -->
                <div id="delivery_fields">

                    <label>Street Address</label>
                    <input type="text" name="street" class="form-control mb-2">

                    <label>City</label>
                    <input type="text" name="city" class="form-control mb-2">

                    <label>Postal Code</label>
                    <input type="text" name="postal_code" class="form-control mb-2">

                </div>

                <!-- PICKUP -->
                <div id="pickup_fields" style="display:none;">

                    <label>Pickup Location</label>
                    <select name="pickup_location" class="form-control mb-3">

                        <?php
                        $pickup = mysqli_query($conn, "SELECT * FROM pickup_locations");
                        while($p = mysqli_fetch_assoc($pickup)){
                            echo "<option value='{$p['location_name']} - {$p['city']}'>
                                    {$p['location_name']} ({$p['city']})
                                  </option>";
                        }
                        ?>

                    </select>

                </div>

                <!-- PHONE (AUTO-FILL BUT EDITABLE) -->
                <label>Phone Number</label>
                <input type="text" name="phone" class="form-control mb-3"
                       value="<?php echo $user_phone; ?>">

                <!-- TOTAL -->
                <input type="hidden" name="total" value="<?php echo $total; ?>">

                <button type="submit" class="btn btn-dark w-100">
                    Proceed to Payment
                </button>

            </form>

        </div>

        <!-- RIGHT: ORDER SUMMARY (UNCHANGED STYLE) -->
        <div class="col-md-5">

            <h4>Order Summary</h4>

            <?php while($row = mysqli_fetch_assoc($result)):

                $subtotal = $row['price'] * $row['quantity'];
                $total += $subtotal;
            ?>

            <div class="card p-2 mb-2">

                <h6><?php echo $row['product_name']; ?></h6>
                <p>Qty: <?php echo $row['quantity']; ?></p>
                <p>R <?php echo $subtotal; ?></p>

            </div>

            <?php endwhile; ?>

            <hr>

            <h5>Total: R <?php echo $total; ?></h5>

        </div>

    </div>
</div>

<script>
document.getElementById("delivery_method").addEventListener("change", function () {

    let delivery = document.getElementById("delivery_fields");
    let pickup = document.getElementById("pickup_fields");

    if (this.value === "delivery") {
        delivery.style.display = "block";
        pickup.style.display = "none";
    } else {
        delivery.style.display = "none";
        pickup.style.display = "block";
    }

});
</script>

<?php include '../website/includes/footer.php'; ?>