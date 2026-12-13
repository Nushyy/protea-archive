<?php
session_start();
include 'C:\xampp\htdocs\protea_archive\includes\db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM users WHERE user_id='$user_id'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);
?>

<?php include '../website/includes/header.php'; ?>

<div class="container mt-5 flex-grow-1">

    <h2 class="mb-4">My Profile</h2>

    <!-- PROFILE CARD -->
    <div class="card p-4 mb-4">

        <h4><?php echo $user['full_name']; ?></h4>

        <p><b>Email:</b> <?php echo $user['email']; ?></p>

        <p><b>Phone:</b> <?php echo $user['phone']; ?></p>

        <a href="edit_profile.php" class="btn btn-outline-dark btn-sm">
            Edit Profile
        </a>

    </div>

    <!-- QUICK LINKS -->
    <div class="row">

        <div class="col-md-4">
            <a href="wishlist.php" class="btn btn-dark w-100 mb-2">
                My Wishlist
            </a>
        </div>

        <div class="col-md-4">
            <a href="cart.php" class="btn btn-dark w-100 mb-2">
                My Cart
            </a>
        </div>

        <div class="col-md-4">
            <a href="my_orders.php" class="btn btn-outline-dark w-100 mb-2">
                My Orders
            </a>
        </div>

    </div>

</div>

<?php include '../website/includes/footer.php'; ?>