<?php
session_start();
include 'C:\xampp\htdocs\protea_archive\includes\db.php';

//security check
if(!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1){
    header("Location: ../login.php");
    exit();
}

//fetch all users + roles
$sql = "
SELECT users.*, roles.role_name
FROM users
JOIN roles ON users.role_id = roles.role_id
";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="d-flex">

    <?php include 'includes/sidebar.php'; ?>

    <div class="container-fluid p-4">

        <h2>Manage Users</h2>

        <table class="table table-bordered table-hover mt-3">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['user_id']; ?></td>
                    <td><?php echo $row['full_name']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td><?php echo $row['role_name']; ?></td>

                    <td>
                        <?php
                        if($row['verified'] == 1){
                            echo "✔ Verified Seller";
                        } else {
                            echo "⏳ Not Verified";
                        }
                        ?>
                    </td>
                </tr>
                <?php } ?>
            </tbody>

        </table>

    </div>
</div>

</body>
</html>