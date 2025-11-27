<?php
session_start();
include 'koneksi1.php'; // koneksi = $koneksi

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $user = $_POST['username'];
    $pass = ($_POST['password']); // cocokkan dengan database

    // GUNAKAN VAR KONEKSI YANG BENAR
    $query = "SELECT * FROM tb_admin WHERE username='$user' AND password='$pass'";
    $result = mysqli_query($connect, $query);

    if (!$result) {
        die("Query error: " . mysqli_error($connect));
    }

    if (mysqli_num_rows($result) > 0) {

        $_SESSION['admin'] = $user;
        header("Location: dashboard.php");
        exit;

    } else {
        echo "<script>alert('Login gagal! Username / Password salah');</script>";
    }
}
?>

<form method="POST">
    <h2>Login Admin</h2>
    <label>Username</label><br>
    <input type="text" name="username" required><br>
    <label>Password</label><br>
    <input type="password" name="password" required><br><br>
    <button type="submit">Login</button>
</form>
