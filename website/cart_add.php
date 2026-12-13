<?php
session_start();
include 'C:\xampp\htdocs\protea_archive\includes\db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if(!isset($_POST['product_id'])){
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit();
}

$product_id = $_POST['product_id'];

/* CHECK IF ALREADY EXISTS */
$check = mysqli_query($conn, "
    SELECT * FROM cart
    WHERE user_id='$user_id'
    AND product_id='$product_id'
");

if(mysqli_num_rows($check) == 0){

    mysqli_query($conn, "
        INSERT INTO cart(user_id, product_id, quantity)
        VALUES('$user_id', '$product_id', 1)
    ");
}

/* ALWAYS RETURN BACK */
header("Location: " . $_SERVER['HTTP_REFERER']);
exit();
?>