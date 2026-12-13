<?php
session_start();
include 'C:\xampp\htdocs\protea_archive\includes\db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Orders</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f4f4f4; }
        .nav-link { color: white; }
    </style>
</head>

<body>

<div class="d-flex">

    <!-- SIDEBAR -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- MAIN CONTENT -->
    <div class="container-fluid p-4">

        <h2>Manage Orders</h2>
        <hr>

        <?php
        $sql = mysqli_query($conn, "
            SELECT o.*, u.full_name
            FROM orders o
            LEFT JOIN users u ON o.buyer_id = u.user_id
            ORDER BY o.order_date DESC
        ");
        ?>

        <div class="table-responsive">

            <table class="table table-bordered table-striped">

                <thead class="table-dark">
                    <tr>
                        <th>Order ID</th>
                        <th>Buyer</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Payment</th>
                        <th>Method</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                <?php while($row = mysqli_fetch_assoc($sql)): ?>

                    <tr>
                        <td>#<?php echo $row['order_id']; ?></td>
                        <td><?php echo $row['full_name']; ?></td>
                        <td>R <?php echo $row['total_price']; ?></td>

                        <!-- STATUS -->
                        <td>
                            <?php if($row['order_status'] == 'Pending'): ?>
                                <span class="badge-pending">Pending</span>

                            <?php elseif($row['order_status'] == 'Paid'): ?>
                                <span class="badge-approved">Paid</span>

                            <?php elseif($row['order_status'] == 'Delivered'): ?>
                                <span class="badge-approved">Delivered</span>

                            <?php elseif($row['order_status'] == 'Cancelled'): ?>
                                <span class="badge-rejected">Cancelled</span>

                            <?php else: ?>
                                <?php echo $row['order_status']; ?>
                            <?php endif; ?>
                        </td>

                        <td><?php echo $row['payment_status']; ?></td>
                        <td><?php echo $row['delivery_method']; ?></td>
                        <td><?php echo $row['order_date']; ?></td>

                        <!-- ACTIONS -->
                        <td style="white-space:nowrap;">

                            <!-- CANCEL -->
                            <?php if($row['order_status'] != 'Cancelled' && $row['order_status'] != 'Delivered'): ?>
                                <a href="update_order_status.php?id=<?php echo $row['order_id']; ?>&status=Cancelled"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Cancel this order?')">
                                    Cancel
                                </a>
                            <?php endif; ?>

                            <!-- DELIVER -->
                            <?php if($row['order_status'] == 'Paid' || $row['order_status'] == 'Processing'): ?>
                                <a href="update_order_status.php?id=<?php echo $row['order_id']; ?>&status=Delivered"
                                   class="btn btn-success btn-sm"
                                   onclick="return confirm('Mark as delivered?')">
                                    Deliver
                                </a>
                            <?php endif; ?>

                        </td>
                    </tr>

                <?php endwhile; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>