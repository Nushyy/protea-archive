<?php
session_start();
include 'C:\xampp\htdocs\protea_archive\includes\db.php';

$user_id = $_SESSION['user_id'];
$product_id = $_GET['id'];

$sql = "DELETE FROM wishlist 
        WHERE user_id='$user_id' 
        AND product_id='$product_id'";

mysqli_query($conn, $sql);

header("Location: wishlist.php");
exit();
?>