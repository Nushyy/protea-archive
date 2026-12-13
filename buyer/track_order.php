<?php
session_start();
include 'C:\xampp\htdocs\protea_archive\includes\db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$order_id = $_GET['id'];

/* ORDER */
$order_q = mysqli_query($conn, "
    SELECT * FROM orders
    WHERE order_id='$order_id' AND buyer_id='$user_id'
");

$order = mysqli_fetch_assoc($order_q);

if(!$order){
    die("Order not found");
}

/* ITEMS */
$items_q = mysqli_query($conn, "
    SELECT oi.*, p.product_name, p.product_image
    FROM order_items oi
    JOIN products p ON oi.product_id = p.product_id
    WHERE oi.order_id='$order_id'
");

include 'includes/header.php';
?>

<div class="container mt-4">

    <h2>Track Order #<?php echo $order_id; ?></h2>

    <div class="card p-3 mb-3">

        <p><b>Status:</b> <?php echo $order['order_status']; ?></p>
        <p><b>Payment:</b> <?php echo $order['payment_status']; ?></p>
        <p><b>Method:</b> <?php echo $order['delivery_method']; ?></p>

        <?php if($order['delivery_method'] == 'delivery'): ?>
            <p><b>Address:</b> <?php echo $order['delivery_address']; ?></p>
        <?php else: ?>
            <p><b>Pickup:</b> <?php echo $order['pickup_location']; ?></p>
        <?php endif; ?>

    </div>

    <h4>Items</h4>

    <?php while($item = mysqli_fetch_assoc($items_q)): ?>

        <div class="card p-2 mb-2 d-flex flex-row align-items-center">

            <img src="/protea_archive/uploads/<?php echo $item['product_image']; ?>"
                 style="width:80px; height:80px; object-fit:cover; margin-right:10px;">

            <div>
                <h6><?php echo $item['product_name']; ?></h6>
                <p>Qty: <?php echo $item['quantity']; ?> | R <?php echo $item['price']; ?></p>
            </div>

        </div>

    <?php endwhile; ?>

</div>