<?php
session_start();
require "../function.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (loginPenghuni($_POST)) {

        if (isset($_SESSION['redirect_after_login'])) {
            $redirect = $_SESSION['redirect_after_login'];
            unset($_SESSION['redirect_after_login']);
            header("Location: $redirect");
        } else {
            header("Location: ../index.php");
        }
        exit;

    } else {
        echo "<script>alert('Email / Password salah');</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login KamZone</title>
<link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/main.css" rel="stylesheet">
</head>
<body class="index-page">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-5">
            <h3 class="text-center mb-4">Login</h3>
                <form method="post" action="">
                    <div class="mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Email" required>
                    </div>

                    <div class="mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                    </div>

                    <button type="submit" name="tombol_login" class="btn btn-primary w-100">Login</button>
                    
                    <div class="text-center mt-2">
                    <a href="register.php">Belum punya akun? Register</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
