<?php
session_start();
include 'C:\xampp\htdocs\protea_archive\includes\db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

/* =========================
   📊 DASHBOARD STATS QUERIES
========================= */

// total users
$totalUsers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users"))['total'];

// total products
$totalProducts = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM products"))['total'];

// sellers
$totalSellers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role_id = 2"))['total'];

// buyers
$totalBuyers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role_id = 3"))['total'];

?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f4f4f4; }

        .card-box {
            border-radius: 12px;
        }

        .nav-link{
            color:white;
        }
    </style>
</head>

<body>

<div class="d-flex">

    <!-- sidebar -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- main content -->
    <div class="container-fluid p-4">

        <h2>Admin Dashboard</h2>
        <p>Welcome, <?php echo $_SESSION['full_name']; ?></p>
        <hr>

        <!-- 📊 STATS -->
        <div class="row">

            <div class="col-md-3">
                <div class="card text-white p-3 card-box" style="background-color: #573640;">
                    <h5>Total Users</h5>
                    <h2><?php echo $totalUsers; ?></h2>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-white p-3 card-box" style="background-color: #b49e9a;">
                    <h5>Total Products</h5>
                    <h2><?php echo $totalProducts; ?></h2>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-white p-3 card-box" style="background-color: #4c5b5c;">
                    <h5>Total Sellers</h5>
                    <h2><?php echo $totalSellers; ?></h2>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-white p-3 card-box" style="background-color: #2e382c;">
                    <h5>Total Buyers</h5>
                    <h2><?php echo $totalBuyers; ?></h2>
                </div>
            </div>

        </div>

        <hr>

        <!-- 📈 GRAPH PLACEHOLDER -->
        <div class="card p-3">
            <h5>System Activity Overview</h5>
            <p>(Graph will be added later using Chart.js)</p>
            <div style="height:200px; background:#eee; border-radius:10px;"></div>
        </div>

    </div>
</div>

</body>
</html>