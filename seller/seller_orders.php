<?php
session_start();
include 'C:\xampp\htdocs\protea_archive\includes\db.php';
include 'includes/header.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

$seller_id = $_SESSION['user_id'];

/* FETCH ORDERS */
$sql = "
SELECT 
    o.order_id,
    o.order_date,
    o.order_status,
    o.payment_status,
    o.delivery_method,
    o.pickup_location,
    u.full_name AS buyer_name,
    p.product_name,
    oi.quantity,
    oi.price
FROM order_items oi
JOIN orders o ON oi.order_id = o.order_id
JOIN products p ON oi.product_id = p.product_id
JOIN users u ON o.buyer_id = u.user_id
WHERE oi.seller_id = '$seller_id'
ORDER BY o.order_date DESC
";

$result = mysqli_query($conn, $sql);
?>
<head>
    <title>Seller Orders</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<div class="container mt-4">

    <h2>My Orders</h2>

    <table class="table table-bordered mt-3">

        <thead>
            <tr>
                <th>Order ID</th>
                <th>Buyer</th>
                <th>Product</th>
                <th>Qty</th>
                <th>Price</th>
                <th>Status</th>
                <th>Payment</th>
                <th>Delivery</th>
                <th>Date</th>
            </tr>
        </thead>

        <tbody>

        <?php while($row = mysqli_fetch_assoc($result)): ?>

            <tr>
                <td>#<?php echo $row['order_id']; ?></td>
                <td><?php echo $row['buyer_name']; ?></td>
                <td><?php echo $row['product_name']; ?></td>
                <td><?php echo $row['quantity']; ?></td>
                <td>R <?php echo $row['price']; ?></td>
                <td><?php echo $row['order_status']; ?></td>
                <td><?php echo $row['payment_status']; ?></td>
                <td>
                    <?php 
                        echo $row['delivery_method'];

                        if($row['delivery_method'] == 'Pickup'){
                            echo "<br><small>".$row['pickup_location']."</small>";
                        }
                    ?>
                </td>
                <td><?php echo $row['order_date']; ?></td>
            </tr>

        <?php endwhile; ?>

        </tbody>

    </table>

</div>
