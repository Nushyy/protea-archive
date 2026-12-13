<?php
include '../website/includes/header.php';
include 'C:\xampp\htdocs\protea_archive\includes\db.php';

/* =========================
   1. GET ORDER ID SAFELY
========================= */

$order_id = $_GET['order_id'] ?? null;

if(!$order_id){
    die("Invalid order ID");
}

/* =========================
   2. FETCH ORDER
========================= */

$order_sql = mysqli_query($conn, "
SELECT * FROM orders
WHERE order_id='$order_id'
");

$order = mysqli_fetch_assoc($order_sql);

if(!$order){
    die("Order not found");
}

/* =========================
   3. FETCH PAYMENT (optional safety)
========================= */

$payment_sql = mysqli_query($conn, "
SELECT * FROM payments
WHERE order_id='$order_id'
ORDER BY payment_id DESC
LIMIT 1
");

$payment = mysqli_fetch_assoc($payment_sql);
?>

<div class="container flex-grow-1 mt-4">
    <div class="container mt-5 text-center">
    <h2>🌸 Order Successful</h2>

    <h4>Order Number: #<?php echo $order_id; ?></h4>

    <p>
        <b>Tracking:</b>
        <?php echo $order['tracking_number'] ?? 'Pending'; ?>
    </p>

    <p>
        <b>Payment Method:</b>
        <?php echo $payment['payment_method'] ?? 'Not recorded'; ?>
    </p>

    <p>
        <b>Payment Status:</b>
        <?php echo $order['payment_status'] ?? 'Pending'; ?>
    </p>

    <p>
        <b>Order Status:</b>
        <?php echo $order['order_status'] ?? 'Pending'; ?>
    </p>

    <a href="shop.php" class="btn btn-dark mt-3">
        Continue Shopping
    </a>

    </div>
</div>

<?php include '../website/includes/footer.php'; ?>