<?php
session_start();
include 'C:\xampp\htdocs\protea_archive\includes\db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* =========================
   1. GET FORM DATA
========================= */

$delivery_method = $_POST['delivery_method'] ?? '';
$phone = $_POST['phone'] ?? '';

/* ADDRESS (delivery OR pickup) */
$street = $_POST['street'] ?? '';
$city = $_POST['city'] ?? '';
$postal_code = $_POST['postal_code'] ?? '';

$pickup_location = $_POST['pickup_location'] ?? '';

/* BUILD FULL ADDRESS STRING */
if($delivery_method == "delivery"){
    $delivery_address = $street . ", " . $city . ", " . $postal_code;
} else {
    $delivery_address = "Pickup";
}

/* =========================
   2. GET CART ITEMS
========================= */

$cart_sql = mysqli_query($conn, "
SELECT c.*, p.*
FROM cart c
JOIN products p ON c.product_id = p.product_id
WHERE c.user_id='$user_id'
");

if(mysqli_num_rows($cart_sql) == 0){
    die("Cart is empty");
}

/* =========================
   3. CALCULATE TOTAL
========================= */

$total = 0;

while($row = mysqli_fetch_assoc($cart_sql)){
    $total += $row['price'] * $row['quantity'];
}

/* reset pointer so we can reuse results */
mysqli_data_seek($cart_sql, 0);

/* =========================
   4. CREATE ORDER (HEADER)
========================= */

$order_sql = mysqli_query($conn, "
INSERT INTO orders (
    buyer_id,
    total_price,
    order_status,
    delivery_address,
    phone,
    payment_status,
    delivery_method,
    pickup_location
)
VALUES (
    '$user_id',
    '$total',
    'Pending',
    '$delivery_address',
    '$phone',
    'pending',
    '$delivery_method',
    '$pickup_location'
)
");

$order_id = mysqli_insert_id($conn);

/* =========================
   5. CREATE ORDER ITEMS
========================= */

while($row = mysqli_fetch_assoc($cart_sql)){

    $product_id = $row['product_id'];
    $seller_id = $row['seller_id'];
    $qty = $row['quantity'];
    $price = $row['price'];

    mysqli_query($conn, "
    INSERT INTO order_items (
        order_id,
        product_id,
        seller_id,
        quantity,
        price
    )
    VALUES (
        '$order_id',
        '$product_id',
        '$seller_id',
        '$qty',
        '$price'
    )
    ");
}

/* =========================
   6. CLEAR CART
========================= */

mysqli_query($conn, "
DELETE FROM cart WHERE user_id='$user_id'
");

/* =========================
   7. REDIRECT TO PAYMENT
========================= */

header("Location: payment.php?order_id=$order_id");
exit();
?>