<?php
session_start();
include 'C:\xampp\htdocs\protea_archive\includes\db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* =========================
   MY ORDERS COUNT
========================= */
$orderCount = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS total FROM orders WHERE buyer_id='$user_id'"
))['total'];

/* =========================
   WISHLIST COUNT
========================= */
$wishCount = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS total FROM wishlist WHERE user_id='$user_id'"
))['total'];

/* =========================
   TOTAL SPENT
========================= */
$totalSpent = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT SUM(total_price) AS total FROM orders 
 WHERE buyer_id='$user_id' AND payment_status='paid'"
))['total'];

if(!$totalSpent) $totalSpent = 0;

include 'includes/header.php';
?>

<head>
    <title>Buyer Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<div class="container mt-5">

    <h1>
        Buyer Dashboard
    </h1>

    <div class="row mt-4">

        <!-- ORDERS -->
        <div class="col-md-4">
            <div class="card shadow p-3">
                <h5>My Orders</h5>
                <h2><?php echo $orderCount; ?></h2>
            </div>
        </div>

        <!-- WISHLIST -->
        <div class="col-md-4">
            <div class="card shadow p-3">
                <h5>Wishlist Items</h5>
                <h2><?php echo $wishCount; ?></h2>
            </div>
        </div>

        <!-- SAVED / SPENT -->
        <div class="col-md-4">
            <div class="card shadow p-3">
                <h5>Total Spent</h5>
                <h2>R<?php echo number_format($totalSpent,2); ?></h2>
            </div>
        </div>

    </div>

    <hr>

    <!-- QUICK RECENT ORDERS -->
    <h4>Recent Orders</h4>

    <table class="table table-striped mt-3">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Date</th>
                <th>Total</th>
                <th>Status</th>
                <th>Payment</th>
            </tr>
        </thead>

        <tbody>

        <?php
        $orders = mysqli_query($conn,
        "SELECT * FROM orders 
         WHERE buyer_id='$user_id'
         ORDER BY order_date DESC
         LIMIT 5"
        );

        if(mysqli_num_rows($orders) > 0):

            while($row = mysqli_fetch_assoc($orders)):
        ?>

        <tr>
            <td>#<?php echo $row['order_id']; ?></td>
            <td><?php echo $row['order_date']; ?></td>
            <td>R<?php echo $row['total_price']; ?></td>
            <td><?php echo $row['order_status']; ?></td>
            <td><?php echo $row['payment_status']; ?></td>
        </tr>

        <?php endwhile; else: ?>

        <tr>
            <td colspan="5">No orders yet</td>
        </tr>

        <?php endif; ?>

        </tbody>
    </table>

</div>

