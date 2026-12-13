<?php
session_start();
include 'C:\xampp\htdocs\protea_archive\includes\db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/*
STEP 1: Get all orders for this buyer
*/
$orders_sql = "
    SELECT * 
    FROM orders
    WHERE buyer_id = '$user_id'
    ORDER BY order_date DESC
";

$orders_result = mysqli_query($conn, $orders_sql);
?>

<?php include 'includes/header.php'; ?>

<div class="container mt-4 flex-grow-1">

    <h2>My Orders</h2>

    <?php if(mysqli_num_rows($orders_result) > 0): ?>

        <?php while($order = mysqli_fetch_assoc($orders_result)): ?>

            <?php
                $order_id = $order['order_id'];

                /*
                STEP 2: Get items for each order
                */
                $items_sql = "
                    SELECT oi.*, p.product_name, p.product_image, p.size
                    FROM order_items oi
                    JOIN products p ON oi.product_id = p.product_id
                    WHERE oi.order_id = '$order_id'
                ";

                $items_result = mysqli_query($conn, $items_sql);
            ?>

            <!-- 🌸 ORDER CARD -->
            <div class="card shadow-sm mb-4 p-3">

                <div class="d-flex justify-content-between">

                    <div>
                        <h5>Order #<?php echo $order_id; ?></h5>
                        <small class="text-muted">
                            <?php echo $order['order_date']; ?>
                        </small>
                    </div>

                    <div>
                        <span class="badge-pending">
                            <?php echo $order['order_status']; ?>
                        </span>

                        <span class="badge-approved">
                            <?php echo $order['payment_status']; ?>
                        </span>
                    </div>

                </div>

                <hr>

                <!-- ITEMS -->
                <div class="row">

                    <?php while($item = mysqli_fetch_assoc($items_result)): ?>

                        <div class="col-md-3 mb-2">

                            <div class="border p-2 rounded">

                                <img src="/protea_archive/uploads/<?php echo $item['product_image']; ?>"
                                     style="width:100%; height:120px; object-fit:cover; border-radius:8px;">

                                <p class="mt-2 mb-1">
                                    <b><?php echo $item['product_name']; ?></b>
                                </p>

                                <small>Size: <?php echo $item['size']; ?></small><br>

                                <small>Qty: <?php echo $item['quantity']; ?></small><br>

                                <small>R <?php echo $item['price']; ?></small>

                            </div>

                        </div>

                    <?php endwhile; ?>

                </div>

                <hr>

                <!-- DELIVERY INFO -->
                <p class="mb-1">
                    <b>Delivery Method:</b> <?php echo $order['delivery_method']; ?>
                </p>

                <?php if($order['delivery_method'] == "delivery"): ?>
                    <p class="mb-1">
                        <b>Address:</b> <?php echo $order['delivery_address']; ?>
                    </p>
                <?php else: ?>
                    <p class="mb-1">
                        <b>Pickup Location:</b> <?php echo $order['pickup_location']; ?>
                    </p>
                <?php endif; ?>

                <p class="mb-3">
                    <b>Total:</b> R <?php echo $order['total_price']; ?>
                </p>

                <!-- ACTION BUTTONS -->
                <div class="d-flex gap-2">

                    <?php if($order['order_status'] == "Pending"): ?>

                        <a href="cancel_order.php?id=<?php echo $order_id; ?>"
                           class="btn btn-outline-danger btn-sm">
                            Cancel Order
                        </a>

                    <?php elseif($order['payment_status'] == "Paid"): ?>

                        <a href="request_cancel.php?id=<?php echo $order_id; ?>"
                           class="btn btn-outline-warning btn-sm">
                            Request Cancellation
                        </a>

                    <?php endif; ?>

                    <a href="track_order.php?id=<?php echo $order_id; ?>"
                       class="btn btn-dark btn-sm">
                        Track Order
                    </a>

                </div>

            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <p class="text-muted">You have no orders yet.</p>

        <a href="../website/shop.php" class="btn btn-dark">
            Start Shopping
        </a>

    <?php endif; ?>

</div>