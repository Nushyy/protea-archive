<?php
session_start();
include 'C:\xampp\htdocs\protea_archive\includes\db.php';

//admin only
if(!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1){
    header("Location: ../login.php");
    exit();
}

//fetch seller verification requests
$sql = "
SELECT seller_verifications.*, users.full_name, users.email
FROM seller_verifications
JOIN users
ON seller_verifications.seller_id = users.user_id
ORDER BY submitted_at DESC
";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Verify Sellers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="d-flex">

    <!-- sidebar -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- main content -->
    <div class="container-fluid p-4">

        <h2>Verify Sellers</h2>

        <table class="table table-bordered table-hover mt-4">

            <thead class="table-dark">
                <tr>
                    <th>Seller</th>
                    <th>Email</th>
                    <th>ID Number</th>
                    <th>ID Document</th>
                    <th>Selfie</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

            <?php while($row = mysqli_fetch_assoc($result)){ ?>
                <tr>
                    <td><?php echo $row['full_name']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td><?php echo $row['id_number']; ?></td>

                    <!-- view uploaded ID -->
                    <td>
                        <a href="../uploads/<?php echo $row['id_document']; ?>" target="_blank">
                            View ID
                        </a>
                    </td>

                    <!-- view selfie -->
                    <td>
                        <a href="../uploads/<?php echo $row['selfie_image']; ?>" target="_blank">
                            View Selfie
                        </a>
                    </td>

                    <!-- status -->
                    <td>
                        <?php
                        if($row['verification_status'] == 'approved'){
                            echo "<span class='badge-approved'>Approved</span>";
                        }
                        elseif($row['verification_status'] == 'rejected'){
                            echo "<span class='badge-rejected'>Rejected</span>";
                        }
                        else{
                            echo "<span class='badge-pending'>Pending</span>";
                        }
                        ?>
                    </td>

                    <!-- approve reject buttons -->
                    <td>
                        <?php if($row['verification_status'] == 'pending'){ ?>
                            <a href="approve_seller.php?id=<?php echo $row['verification_id']; ?>"
                               class="btn btn-success btn-sm" style="background-color: #2e382c;">
                               Approve
                            </a>
                            <a href="reject_seller.php?id=<?php echo $row['verification_id']; ?>"
                               class="btn btn-danger btn-sm" style="background-color: #54101c;">
                               Reject
                            </a>
                        <?php } else { ?>
                            <span class="text-muted">Completed</span>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>