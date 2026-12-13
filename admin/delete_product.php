<?php
session_start();
include 'C:\xampp\htdocs\protea_archive\includes\db.php';

//security check
if(!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1){
    header("Location: ../login.php");
    exit();
}

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $sql = "DELETE FROM products 
    WHERE product_id = $id";

    mysqli_query($conn, $sql);
}

header("Location: manage_products.php");
exit();
?>