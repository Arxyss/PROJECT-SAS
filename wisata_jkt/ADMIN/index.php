<?php
session_start();
require "koneksi.php";

if(isset($_POST['login'])){
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $query = mysqli_query($con, "SELECT * FROM admin WHERE username='$user' AND password='$pass'");
    $data = mysqli_fetch_assoc($query);

    if($data){
        $_SESSION['login'] = true;
        header("Location: dashboard.php");
    } else {
        $error = "Username / Password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-4">
            <div class="card shadow p-4">
                <h3 class="text-center mb-3">Login Admin</h3>

                <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

                <form method="POST">
                    <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
                    <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
                    <button class="btn btn-primary w-100" name="login">Login</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
