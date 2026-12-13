<?php
session_start();
include 'C:\xampp\htdocs\protea_archive\includes\db.php';
include 'includes/header.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = mysqli_query($conn,"
    SELECT *
    FROM users
    WHERE user_id='$user_id'
");

$user = mysqli_fetch_assoc($sql);
?>
<head>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<div class="container mt-5">

    <h2>My Profile</h2>

    <div class="card p-4 mt-3 shadow">

        <div class="text-center mb-4">

            <?php if(!empty($user['profile_image'])){ ?>

                <img
                    src="../uploads/<?php echo $user['profile_image']; ?>"
                    width="150"
                    height="150"
                    style="
                        object-fit:cover;
                        border-radius:50%;
                        border:3px solid #ac8cc4;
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

        <p>
            <strong>Email:</strong>
            <?php echo $user['email']; ?>
        </p>

        <p>
            <strong>Phone:</strong>
            <?php echo $user['phone']; ?>
        </p>

        <p>
            <strong>Verification Status:</strong>

            <?php
            if($user['verified'] == 1){
                echo '<span class="badge bg-success">Verified</span>';
            } else {
                echo '<span class="badge bg-warning">Pending</span>';
            }
            ?>
        </p>

        <a href="edit_profile.php"
           class="btn btn-outline-dark btn-sm">
            Edit Profile
        </a>

    </div>

    <div class="row mt-4">

        <div class="col-md-4 mb-2">
            <a href="my_products.php"
               class="btn btn-dark w-100">
                My Products
            </a>
        </div>

        <div class="col-md-4 mb-2">
            <a href="seller_orders.php"
               class="btn btn-dark w-100">
                Orders
            </a>
        </div>

        <div class="col-md-4 mb-2">
            <a href="verification.php"
               class="btn btn-outline-dark w-100">
                Verification
            </a>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>