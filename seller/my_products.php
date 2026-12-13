<?php
session_start();
include 'C:\xampp\htdocs\protea_archive\includes\db.php';

//redirect if not logged in
if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

$seller_id = $_SESSION['user_id'];

//get only this seller's products
$sql = "SELECT * FROM products WHERE seller_id='$seller_id'";
$result = mysqli_query($conn, $sql);

//success message
if(isset($_GET['added'])){
    echo "<div class='alert alert-success'>Product added successfully!</div>";
}

if(isset($_GET['updated'])){
    echo "<div class='alert alert-info'>Product updated successfully!</div>";
}

if(isset($_GET['deleted'])){
    echo "<div class='alert alert-danger'>Product deleted successfully!</div>";
}

include 'includes/header.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Products | The Protea Archive</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="bg-light">

<div class="container mt-5">

    <h2>My Products</h2>
    <p>Manage your uploaded items</p>

    <a href="add_product.php" class="btn btn-dark mb-3">
        + Add New Product
    </a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Image</th>
                <th>Product</th>
                <th>Price</th>
                <th>Size</th>
                <th>Condition</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td>
                    <img src="../uploads/<?php echo $row['product_image']; ?>" width="80">
                </td>

                <td><?php echo $row['product_name']; ?></td>

                <td>R<?php echo $row['price']; ?></td>

                <td><?php echo $row['size']; ?></td>

                <td><?php echo $row['product_condition']; ?></td>

                <td>
                    <a href="edit_product.php?id=<?php echo $row['product_id']; ?>" class="btn btn-warning btn-sm" style="background-color: #ac8cc4;">Edit</a>

                    <a href="delete_product.php?id=<?php echo $row['product_id']; ?>" class="btn btn-danger btn-sm" style="background-color: #841a2d;">Delete</a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>
</body>
</html>