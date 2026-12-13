<?php
session_start();
include 'C:\xampp\htdocs\protea_archive\includes\db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

$order_id = $_GET['id'];
$status = $_GET['status'];

mysqli_query($conn, "
    UPDATE orders 
    SET order_status='$status'
    WHERE order_id='$order_id'
");

header("Location: manage_orders.php");
exit();
?>