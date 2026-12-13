<?php
session_start();
include 'C:\xampp\htdocs\protea_archive\includes\db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$user_query = mysqli_query($conn,"
    SELECT *
    FROM users
    WHERE user_id='$user_id'
");

$user = mysqli_fetch_assoc($user_query);

if(isset($_POST['update_profile'])){

    $full_name = mysqli_real_escape_string(
        $conn,
        $_POST['full_name']
    );

    $email = mysqli_real_escape_string(
        $conn,
        $_POST['email']
    );

    $phone = mysqli_real_escape_string(
        $conn,
        $_POST['phone']
    );

    $profile_image = $user['profile_image'];

    if(!empty($_FILES['profile_image']['name'])){

        $filename =
            time() . "_" .
            $_FILES['profile_image']['name'];

        move_uploaded_file(
            $_FILES['profile_image']['tmp_name'],
            "../uploads/" . $filename
        );

        $profile_image = $filename;
    }

    mysqli_query($conn,"
        UPDATE users
        SET
            full_name='$full_name',
            email='$email',
            phone='$phone',
            profile_image='$profile_image'
        WHERE user_id='$user_id'
    ");

    $_SESSION['full_name'] = $full_name;

    header("Location: profile.php");
    exit();
}

include 'includes/header.php';
?>

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css"
</head>
<div class="container mt-5">

    <div class="card shadow p-4">

        <h2 class="mb-4">
            Edit Profile
        </h2>

        <form
            method="POST"
            enctype="multipart/form-data"
        >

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

            <div class="mb-3">

                <label class="form-label">
                    Profile Picture
                </label>

                <input
                    type="file"
                    name="profile_image"
                    class="form-control"
                >

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Full Name
                </label>

                <input
                    type="text"
                    name="full_name"
                    class="form-control"
                    value="<?php echo $user['full_name']; ?>"
                    required
                >

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="<?php echo $user['email']; ?>"
                    required
                >

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Phone Number
                </label>

                <input
                    type="text"
                    name="phone"
                    class="form-control"
                    value="<?php echo $user['phone']; ?>"
                >

            </div>

            <button
                type="submit"
                name="update_profile"
                class="btn btn-dark"
            >
                Save Changes
            </button>

            <a
                href="profile.php"
                class="btn btn-outline-secondary"
            >
                Cancel
            </a>

        </form>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>