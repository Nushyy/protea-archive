<?php
session_start();

include 'includes/db.php';

//check login form submission
if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    //find matching user
    $sql = "SELECT * FROM users WHERE email='$email'";

    $result = mysqli_query($conn, $sql);

    //if user exists
    if(mysqli_num_rows($result) > 0){

        $user = mysqli_fetch_assoc($result);

        //verify hashed password
        if(password_verify($password, $user['password'])){

        //store session data
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role_id'] = $user['role_id'];

            //redirect based on role
            if($user['role_id'] == 1){
                header("Location: admin/admin_dashboard.php");
                exit();
            }

            elseif($user['role_id'] == 2){
                header("Location: seller/seller_dashboard.php");
                exit();
            }

            elseif($user['role_id'] == 3){
                header("Location: buyer/buyer_dashboard.php");
                exit();
            }

        } else {
            echo "Incorrect password";
        }

    } else {
        echo "User not found";
    }
}

if(isset($_GET['registered'])){
    echo "<div class='alert alert-success text-center'>
            Registration successful! Please login.
          </div>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login | The Protea Archive</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../index.css">
</head>
<body style="background-color: #1b1b1b">
    <div class="container mt-5">
        <div class="card p-4 shadow">
            <img src="assets/images/logo name.png" style="display: block; margin-left: auto; margin-right: auto; width: 20%;" alt="protea logo">
            <p class="mt-3 text-center">
                Don't have an account?
                <a href="register.php">Register here</a>
            </p>
            <h2 class="text-center mb-4">Login</h2>
            <form method="POST">
                <!-- email -->
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <!-- password -->
                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <!-- login button -->
                <button type="submit" name="login" class="btn btn-dark w-100">
                    Login
                </button>

            </form>

            </div>

    </div>
</body>
</html>