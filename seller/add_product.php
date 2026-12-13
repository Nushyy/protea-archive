<?php
session_start();

include 'C:\xampp\htdocs\protea_archive\includes\db.php';

//redirect if not logged in
if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
}

//seller id from session
$seller_id = $_SESSION['user_id'];

//when form submitted
if(isset($_POST['add_product'])){

    //collect form data
    $category_id = $_POST['category_id'];
    $product_name = $_POST['product_name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $size = $_POST['size'];
    $colors = implode(",", $_POST['color']);
    $condition = $_POST['product_condition'];

    //image upload
    $image = $_FILES['product_image']['name'];

    //temporary image location
    $temp_name = $_FILES['product_image']['tmp_name'];

    //move image to uploads folder
    move_uploaded_file($temp_name, "../uploads/$image");


    //insert into database
    $sql = "INSERT INTO products
    (seller_id, category_id, product_name, description, price, size, color, product_condition, product_image)

    VALUES

    ('$seller_id', '$category_id', '$product_name', '$description', '$price', '$size', '$colors', '$condition', '$image')";


    //run query
    if(mysqli_query($conn, $sql)){

    header("Location: my_products.php?added=1");
    exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

include 'includes/header.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product | The Protea Archive</title>
    <!-- bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <div class="container mt-5">

        <div class="card shadow p-4">

            <h2 class="mb-4"> Add Product</h2>

            <!-- IMPORTANT for image upload -->
            <form method="POST" enctype="multipart/form-data">

                <!-- product name -->
                <div class="mb-3">
                    <label>Product Name</label>
                    <input type="text" name="product_name" class="form-control" required>
                </div>

                <!-- category -->
                <div class="mb-3">
                    <label>Category</label>

                    <select name="category_id" class="form-control" required>

                        <option value="">Select Category</option>

                        <?php

                        //fetch categories
                        $category_query = "SELECT * FROM categories";

                        $category_result = mysqli_query($conn, $category_query);

                        while($category = mysqli_fetch_assoc($category_result)){

                            echo "<option value='".$category['category_id']."'>".$category['category_name']."</option>";

                        }

                        ?>

                    </select>
                </div>

                <!-- description -->
                <div class="mb-3">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="4"></textarea>
                </div>

                <!-- price -->
                <div class="mb-3">
                    <label>Price (R)</label>
                    <input type="number" step="0.01" name="price" class="form-control" required>
                </div>

                <!-- size -->
                <div class="mb-3">
                    <label>Size</label>

                    <select name="size" class="form-control">

                        <option>XS</option>
                        <option>S</option>
                        <option>M</option>
                        <option>L</option>
                        <option>XL</option>

                    </select>
                </div>

                <!-- color -->
                <div class="mb-3">
                    <label>Color</label>
                    <div class="colorbox" style="display: flex; gap: 10px;">
                        <input type="color" name="color[]" class="form-control form-control-color">
                        <input type="color" name="color[]" class="form-control form-control-color">
                        <input type="color" name="color[]" class="form-control form-control-color">
                </div>    

                <!-- condition -->
                <div class="mb-3">
                    <label>Condition</label>

                    <select name="product_condition" class="form-control">

                        <option>New</option>
                        <option>Like New</option>
                        <option>Good</option>
                        <option>Fair</option>

                    </select>
                </div>

                <!-- image -->
                <div class="mb-3">
                    <label>Product Image</label>
                    <input type="file" name="product_image" class="form-control" required>
                </div>

                <!-- submit -->
                <button type="submit" name="add_product" class="btn btn-dark w-100">
                    Upload Product
                </button>

            </form>

        </div>

    </div>
</body>
</html>