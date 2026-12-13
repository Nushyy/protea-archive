<?php
session_start();
include 'C:\xampp\htdocs\protea_archive\includes\db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// FETCH CURRENT DATA
$sql = "SELECT * FROM users WHERE user_id='$user_id'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);

// UPDATE LOGIC
if(isset($_POST['update'])){

    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $update = "
        UPDATE users 
        SET full_name='$full_name',
            email='$email',
            phone='$phone'
        WHERE user_id='$user_id'
    ";

    mysqli_query($conn, $update);

    header("Location: profile.php");
    exit();
}
?>

<?php include '../website/includes/header.php'; ?>

<div class="container mt-5 flex-grow-1">

    <h2>Edit Profile</h2>

    <form method="POST" class="card p-4 mt-3">

        <label>Full Name</label>
        <input type="text" name="full_name" value="<?php echo $user['full_name']; ?>" class="form-control mb-3" required>

        <label>Email</label>
        <input type="email" name="email" value="<?php echo $user['email']; ?>" class="form-control mb-3" required>

        <label>Phone</label>
        <input type="text" name="phone" value="<?php echo $user['phone']; ?>" class="form-control mb-3">

        <button type="submit" name="update" class="btn btn-dark">
            Save Changes
        </button>

    </form>

</div>

<?php include '../website/includes/footer.php'; ?>