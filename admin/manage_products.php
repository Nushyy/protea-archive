<?php
session_start();
include 'C:\xampp\htdocs\protea_archive\includes\db.php';

//security check
if(!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1){
    header("Location: ../login.php");
    exit();
}

//fetch products + seller + category
$sql = "
SELECT products.*, users.full_name, categories.category_name
FROM products
JOIN users ON products.seller_id = users.user_id
JOIN categories ON products.category_id = categories.category_id
";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="d-flex">

    <?php include 'includes/sidebar.php'; ?>

    <div class="container-fluid p-4">

        <h2>Manage Products</h2>

        <table class="table table-bordered table-hover mt-3">

            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Product</th>
                    <th>Seller</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Condition</th>
                    <th>Image</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                <?php while($row = mysqli_fetch_assoc($result)) { ?>

                <tr>
                    <td><?php echo $row['product_id']; ?></td>

                    <td><?php echo $row['product_name']; ?></td>

                    <td><?php echo $row['full_name']; ?></td>

                    <td><?php echo $row['category_name']; ?></td>

                    <td>R <?php echo $row['price']; ?></td>

                    <td><?php echo $row['product_condition']; ?></td>

                    <td>
                        <img src="../uploads/<?php echo $row['product_image']; ?>" width="60">
                    </td>

                    <td>
                        <a href="delete_product.php?id=<?php echo $row['product_id']; ?>" 
                           class="btn btn-danger btn-sm" style="background-color: #841a2d;">
                           Delete
                        </a>
                    </td>
                </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>
</div>

</body>
</html>