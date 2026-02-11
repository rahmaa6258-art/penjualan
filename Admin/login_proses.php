<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("location: login.php");
    exit;
}
require 'koneksi.php';

if (isset($_POST['login'])) {

    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM user WHERE email='$email'");
    $data = mysqli_fetch_assoc($query);

    // Jika email ditemukan
    if ($data) {

        // Cek password
        if (password_verify($password, $data['password'])) {

            $_SESSION['id'] = $data['id'];
            $_SESSION['username'] = $data['username'];
            $_SESSION['login'] = true;

            header("Location:index.php");
            exit;
        } else {
            // PASSWORD SALAH
            ?>
            <!-- Bootstrap -->
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

            <!-- CSS tema hijau -->
            <style>
                body { background:#e8ffe8; font-family:Arial; }
                .box {
                    width:400px; margin:80px auto; padding:25px;
                    border:2px solid #0f135f; border-radius:10px;
                    background:#fafffa; text-align:center;
                }
                .btn-custom { background:#0d6efd; color:white; }
                .btn-custom:hover { background:#1f8f1f; }
                h3 { color:#0d6efd; font-weight:bold; }
            </style>

            <div class="box">
                <h3>Password Salah!</h3>
                <a href="login.php" class="btn btn-custom mt-3">Kembali</a>
            </div>
            <?php
            exit;
        }

    } else {
        // EMAIL TIDAK ADA
        ?>
        <!-- Bootstrap -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

        <!-- CSS tema hijau -->
        <style>
           body { background:#f4f6f9; }
.box {
    border:2px solid #0d6efd;
    background:#ffffff;
}
.btn-custom {
    background:#0d6efd;
    color:white;
}
.btn-custom:hover {
    background:#084298;
}
h3 {
    color:#0d6efd;
}

        </style>

        <div class="box">
            <h3>Email Tidak Ditemukan!</h3>
            <a href="login.php" class="btn btn-custom mt-3">Kembali</a>
        </div>
        <?php
        exit;
    }
}
?>