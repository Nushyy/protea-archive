<?php
session_start();
include 'C:\xampp\htdocs\protea_archive\includes\db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

$product_id = $_GET['id'];
$seller_id = $_SESSION['user_id'];

//security: ensure seller owns product
$sql = "DELETE FROM products 
        WHERE product_id='$product_id' 
        AND seller_id='$seller_id'";

mysqli_query($conn, $sql);

header("Location: my_products.php?deleted=1");
exit();
?>