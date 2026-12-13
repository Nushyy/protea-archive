<?php
session_start();
include 'C:\xampp\htdocs\protea_archive\includes\db.php';

/* SECURITY CHECK */
if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$product_id = $_POST['product_id'];

/* PREVENT DUPLICATES */
$check = mysqli_query($conn, "
    SELECT * FROM wishlist
    WHERE user_id='$user_id'
    AND product_id='$product_id'
");

if(mysqli_num_rows($check) == 0){

    $sql = "
        INSERT INTO wishlist(user_id, product_id)
        VALUES('$user_id', '$product_id')
    ";

    mysqli_query($conn, $sql);
}

/* RETURN TO PRODUCT PAGE */
header("Location: " . $_SERVER['HTTP_REFERER']);
exit();
?>