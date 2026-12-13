<?php
include '../website/includes/header.php';
include 'C:\xampp\htdocs\protea_archive\includes\db.php';

$order_id = $_GET['order_id'] ?? null;

if(!$order_id){
    die("Invalid order ID");
}

/* GET ORDER */
$order_sql = mysqli_query($conn, "
SELECT * FROM orders WHERE order_id='$order_id'
");

$order = mysqli_fetch_assoc($order_sql);

if(!$order){
    die("Order not found");
}

/* HANDLE PAYMENT SUBMIT */
if(isset($_POST['pay'])){

    $method = $_POST['payment_method'];

    /* SIMULATED PAYMENT SUCCESS */
    $txn_ref = "TXN" . rand(100000,999999);

    mysqli_query($conn, "
        INSERT INTO payments (
            order_id, payment_method, transaction_reference, amount, payment_status
        )
        VALUES (
            '$order_id',
            '$method',
            '$txn_ref',
            '{$order['total_price']}',
            'Paid'
        )
    ");

    /* UPDATE ORDER */
    mysqli_query($conn, "
        UPDATE orders
        SET payment_status='paid', order_status='Processing'
        WHERE order_id='$order_id'
    ");

    header("Location: order_success.php?order_id=$order_id");
    exit();
}
?>

<div class="container flex-grow-1 mt-4">
<div class="container mt-5">

    <h2>Payment Gateway</h2>

    <p><b>Order #:</b> <?php echo $order_id; ?></p>
    <p><b>Total:</b> R <?php echo $order['total_price']; ?></p>

    <form method="POST">

        <label>Payment Method</label>

        <select name="payment_method" class="form-control mb-3">
            <option value="card">Card</option>
            <option value="eft">EFT</option>
            <option value="mobile">Mobile Pay</option>
        </select>

        <div class="alert alert-info">
            Dummy Payment Simulation (No real transaction)
        </div>

        <button type="submit" name="pay" class="btn btn-dark w-100">
            Pay Now
        </button>

    </form>

</div>
</div>

<?php include '../website/includes/footer.php'; ?>