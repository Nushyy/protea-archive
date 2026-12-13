<?php
session_start();
include 'C:\xampp\htdocs\protea_archive\includes\db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

$seller_id = $_SESSION['user_id'];

/* TOTAL PRODUCTS */
$products_q = mysqli_query($conn, "
    SELECT COUNT(*) AS total_products 
    FROM products 
    WHERE seller_id='$seller_id'
");
$products = mysqli_fetch_assoc($products_q)['total_products'];

/* TOTAL ORDERS */
$orders_q = mysqli_query($conn, "
    SELECT COUNT(DISTINCT order_id) AS total_orders
    FROM order_items
    WHERE seller_id='$seller_id'
");
$orders = mysqli_fetch_assoc($orders_q)['total_orders'];

/* TOTAL SALES */
$sales_q = mysqli_query($conn, "
    SELECT SUM(price * quantity) AS total_sales
    FROM order_items
    WHERE seller_id='$seller_id'
");
$sales = mysqli_fetch_assoc($sales_q)['total_sales'];
$sales = $sales ? $sales : 0;

/* VERIFICATION STATUS */
$verify_q = mysqli_query($conn, "
    SELECT verification_status 
    FROM seller_verifications 
    WHERE seller_id='$seller_id'
    ORDER BY submitted_at DESC
    LIMIT 1
");

$verify = mysqli_fetch_assoc($verify_q);
$status = $verify ? $verify['verification_status'] : "Not Submitted";

include 'includes/header.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Seller Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .card { border-radius: 12px; }
    </style>
</head>

<body>

<div class="container mt-5">

    <h2>Seller Dashboard</h2>

    <div class="row mt-4">

        <div class="col-md-4">
            <div class="card shadow p-3">
                <h5>Total Products</h5>
                <h2><?php echo $products; ?></h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow p-3">
                <h5>Total Orders</h5>
                <h2><?php echo $orders; ?></h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow p-3">
                <h5>Total Sales</h5>
                <h2>R <?php echo number_format($sales, 2); ?></h2>
            </div>
        </div>

        <div class="col-md-12 mt-4">
            <div class="card shadow p-3">
                <h5>Verification Status</h5>
                <h2><?php echo ucfirst($status); ?></h2>
            </div>
        </div>

    </div>

</div>

</body>
</html>