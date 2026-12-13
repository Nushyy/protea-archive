<?php
session_start();
include 'C:\xampp\htdocs\protea_archive\includes\db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

$seller_id = $_SESSION['user_id'];

/* HANDLE FORM FIRST (MUST BE ABOVE HTML) */
if(isset($_POST['submit_verification'])){

    $id_number = $_POST['id_number'];

    //FILES
    $id_doc = $_FILES['id_document']['name'];
    $id_tmp = $_FILES['id_document']['tmp_name'];

    $selfie = $_FILES['selfie_image']['name'];
    $selfie_tmp = $_FILES['selfie_image']['tmp_name'];

    //upload folder
    move_uploaded_file($id_tmp, "../uploads/$id_doc");
    move_uploaded_file($selfie_tmp, "../uploads/$selfie");

    $sql = "
    INSERT INTO seller_verifications
    (seller_id, id_number, id_document, selfie_image, verification_status, submitted_at)
    VALUES
    ($seller_id, '$id_number', '$id_doc', '$selfie', 'pending', NOW())
    ";

    if(mysqli_query($conn, $sql)){
        header("Location: verification.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

/* CHECK EXISTING AFTER HANDLING POST */
$check_sql = "SELECT * FROM seller_verifications WHERE seller_id = $seller_id";
$check_result = mysqli_query($conn, $check_sql);
$existing = mysqli_fetch_assoc($check_result);

include 'includes/header.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Seller Verification</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="container mt-5">
    <h2>Seller Verification</h2>

    <?php if($existing): ?>

        <div class="card p-4 mt-3">

            <p><strong>Status:</strong>
                <?php echo strtoupper($existing['verification_status']); ?>
            </p>

            <p><strong>ID Number:</strong> <?php echo $existing['id_number']; ?></p>
            <p>
                <strong>ID Document: &lt;simulated for testing purposes&gt;</strong>
                <a href="../uploads/<?php echo $existing['id_document']; ?>" target="_blank">View</a>
            </p>
            <p>
                <strong>Selfie: &lt;simullated for testing purposes&gt;</strong>
                <a href="../uploads/<?php echo $existing['selfie_image']; ?>" target="_blank">View</a>
            </p>
        </div>

    <?php else: ?>

        <div class="card p-4 mt-3">
            <form method="POST" enctype="multipart/form-data">
                <!-- ID Number -->
                <div class="mb-3">
                    <label>ID Number</label>
                    <input type="text" name="id_number" class="form-control" required>
                </div>

                <!-- ID Document -->
                <div class="mb-3">
                    <label>ID Document</label>
                    <input type="file" name="id_document" class="form-control" required>
                </div>

                <!-- Selfie -->
                <div class="mb-3">
                    <label>Selfie Image</label>
                    <input type="file" name="selfie_image" class="form-control" required>
                </div>

                <button type="submit" name="submit_verification" class="btn btn-dark w-100">
                    Submit Verification
                </button>
            </form>
        </div>

    <?php endif; ?>

</div>
</body>
</html>

<?php
/*
STEP 2:
Handle form submission
*/
if(isset($_POST['submit_verification'])){
    $id_number = $_POST['id_number'];

    //FILES
    $id_doc = $_FILES['id_document']['name'];
    $id_tmp = $_FILES['id_document']['tmp_name'];

    $selfie = $_FILES['selfie_image']['name'];
    $selfie_tmp = $_FILES['selfie_image']['tmp_name'];

    //upload folder
    move_uploaded_file($id_tmp, "../uploads/$id_doc");
    move_uploaded_file($selfie_tmp, "../uploads/$selfie");

    //insert into verification table
    $sql = "
    INSERT INTO seller_verifications
    (seller_id, id_number, id_document, selfie_image, verification_status, submitted_at)
    VALUES
    ($seller_id, '$id_number', '$id_doc', '$selfie', 'pending', NOW())
    ";

   if(mysqli_query($conn, $sql)){
    //redirect after successful submission
    header("Location: verification.php");
    exit();
    } else {

        echo "Error: " . mysqli_error($conn);

    }
}
?>