<?php
//connect to db
include 'includes/db.php';

//check if form submitted
if(isset($_POST['register'])){
    //get form data
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $role_id = $_POST['role_id'];

    //hash password for security
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    //insert user into db
    $sql = "INSERT INTO users(full_name, email, password, phone, role_id)
            VALUES('$full_name', '$email', '$password', '$phone', '$role_id')";

    //run query
    if(mysqli_query($conn, $sql)){
        header("Location: login.php?registered=1");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register | The Protea Archive</title>
    <!-- bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body style="background-color: #1b1b1b">
    <div class="container mt-5">
        <div class="card p-4 shadow">
            <img src="assets/images/logo name.png" style="display: block; margin-left: auto; margin-right: auto; width: 20%;" alt="protea logo">
            <p class="mt-3 text-center">
                Already have an account?
                <a href="login.php">Login here</a>
            </p>
            <h2 class="text-center mb-4">Create Account</h2>
            <form method="POST">
                <!-- full Name -->
                <div class="mb-3">
                    <label>Full Name</label>
                    <input type="text" name="full_name" class="form-control" required>
                </div>

                <!-- email -->
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <!-- phone -->
                <div class="mb-3">
                    <label>Phone Number</label>
                    <input type="text" name="phone" class="form-control" required>
                </div>

                <!-- password -->
                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <!-- role selection -->
                <div class="mb-3">
                    <label>Account Type</label>

                    <select name="role_id" class="form-control" required>
                        <option value="2">Seller</option>
                        <option value="3">Buyer</option>
                    </select>
                </div>

                <!-- terms & conditions -->
                <div class="form-check mb-3">
                    <input type="checkbox" class="form-check-input" required>
                    <label class="form-check-label">
                        I agree to the Terms & Conditions
                    </label>
                </div>

                <!-- submit button -->
                <button type="submit" name="register" class="btn btn-dark w-100">
                    Register
                </button>
            </form>
        </div>
    </div>
</body>
</html>