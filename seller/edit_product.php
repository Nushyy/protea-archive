<?php
session_start();
include 'C:\xampp\htdocs\protea_archive\includes\db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

$product_id = $_GET['id'];
$seller_id = $_SESSION['user_id'];

//get product
$sql = "SELECT * FROM products 
        WHERE product_id='$product_id' 
        AND seller_id='$seller_id'";

$result = mysqli_query($conn, $sql);
$product = mysqli_fetch_assoc($result);

//update
if(isset($_POST['update'])){

    $name = $_POST['product_name'];
    $price = $_POST['price'];
    $size = $_POST['size'];
    $condition = $_POST['product_condition'];

    $sql = "UPDATE products SET 
            product_name='$name',
            price='$price',
            size='$size',
            product_condition='$condition'
            WHERE product_id='$product_id'
            AND seller_id='$seller_id'";

    mysqli_query($conn, $sql);

    header("Location: my_products.php?updated=1");
    exit();
}

include 'includes/header.php';
?>


<!DOCTYPE html>
<html>
<head>
    <title>Edit Product | The Protea Archive</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Edit Product</h2>

    <form method="POST">

        <!-- Product Name -->
        <div class="mb-3">
            <label>Product Name</label>
            <input type="text" name="product_name"
                   value="<?php echo $product['product_name']; ?>"
                   class="form-control" required>
        </div>

        <!-- Price -->
        <div class="mb-3">
            <label>Price</label>
            <input type="number" step="0.01" name="price"
                   value="<?php echo $product['price']; ?>"
                   class="form-control" required>
        </div>

        <!-- Size -->
        <div class="mb-3">
            <label>Size</label>
            <select name="size" class="form-control">
                <option <?php if($product['size']=="XS") echo "selected"; ?>>XS</option>
                <option <?php if($product['size']=="S") echo "selected"; ?>>S</option>
                <option <?php if($product['size']=="M") echo "selected"; ?>>M</option>
                <option <?php if($product['size']=="L") echo "selected"; ?>>L</option>
                <option <?php if($product['size']=="XL") echo "selected"; ?>>XL</option>
            </select>
        </div>

        <!-- Condition -->
        <div class="mb-3">
            <label>Condition</label>
            <select name="product_condition" class="form-control">
                <option <?php if($product['product_condition']=="New") echo "selected"; ?>>New</option>
                <option <?php if($product['product_condition']=="Like New") echo "selected"; ?>>Like New</option>
                <option <?php if($product['product_condition']=="Good") echo "selected"; ?>>Good</option>
                <option <?php if($product['product_condition']=="Fair") echo "selected"; ?>>Fair</option>
            </select>
        </div>

        <!-- Submit -->
        <button type="submit" name="update" class="btn btn-success w-100">
            Update Product
        </button>
    </form>
</div>
</body>
</html>