<?php
include 'C:\xampp\htdocs\protea_archive\includes\db.php';

$order_id = $_GET['id'];

$sql = "UPDATE orders 
        SET cancel_request='requested'
        WHERE order_id='$order_id' 
        AND payment_status='paid'";

mysqli_query($conn, $sql);

header("Location: my_orders.php");
exit();
?>