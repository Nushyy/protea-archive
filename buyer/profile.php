<?php include '../buyer/includes/header.php'; ?>
<?php include 'C:\xampp\htdocs\protea_archive\includes\db.php'; ?>

<?php
$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM users WHERE user_id='$user_id'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);
?>

<div class="container mt-5">

    <h2>My Profile</h2>

    <div class="card p-4 mt-3">
        <div class="text-center mb-4">

        <?php if(!empty($user['profile_image'])){ ?>

            <img
                src="../uploads/<?php echo $user['profile_image']; ?>"
                alt="Profile Picture"
                width="150"
                height="150"
                style="
                    object-fit: cover;
                    border-radius: 50%;
                    border: 3px solid #ac8cc4;
                "
            >

        <?php } else { ?>

            <img
                src="../assets/images/default-profile.jpg"
                alt="Default Profile"
                width="150"
                height="150"
                style="
                    object-fit: cover;
                    border-radius: 50%;
                    border: 3px solid #ac8cc4;
                "
            >

        <?php } ?>

    </div>
    
        <h4><?php echo $user['full_name']; ?></h4>

        <p><b>Email:</b> <?php echo $user['email']; ?></p>

        <p><b>Phone:</b> <?php echo $user['phone']; ?></p>

        <a href="edit_profile.php" class="btn btn-outline-dark btn-sm">
            Edit Profile
        </a>

    </div>

    <div class="row mt-4">

        <div class="col-md-4">
            <a href="wishlist.php" class="btn btn-dark w-100 mb-2">
                Wishlist
            </a>
        </div>

        <div class="col-md-4">
            <a href="cart.php" class="btn btn-dark w-100 mb-2">
                Cart
            </a>
        </div>

        <div class="col-md-4">
            <a href="my_orders.php" class="btn btn-outline-dark w-100 mb-2">
                Orders
            </a>
        </div>

    </div>

</div>