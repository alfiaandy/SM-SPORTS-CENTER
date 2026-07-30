<?php
include "config/koneksi.php";

if(isset($_POST['register'])){

    $nama       = htmlspecialchars($_POST['nama']);
    $username   = htmlspecialchars($_POST['username']);
    $email      = htmlspecialchars($_POST['email']);
    $password   = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $no_hp      = htmlspecialchars($_POST['no_hp']);
    $alamat     = htmlspecialchars($_POST['alamat']);
    $role       = "pelanggan";

    // Cek username atau email
    $cek = mysqli_prepare($conn,
        "SELECT id_user FROM users WHERE username=? OR email=?");

    mysqli_stmt_bind_param($cek,"ss",$username,$email);
    mysqli_stmt_execute($cek);

    $hasil = mysqli_stmt_get_result($cek);

    if(mysqli_num_rows($hasil)>0){

        echo "<script>
        alert('Username atau Email sudah digunakan!');
        </script>";

    }else{

        $insert = mysqli_prepare($conn,"
            INSERT INTO users
            (nama,username,email,password,role,no_hp,alamat)

            VALUES

            (?,?,?,?,?,?,?)
        ");

        mysqli_stmt_bind_param(
            $insert,
            "sssssss",
            $nama,
            $username,
            $email,
            $password,
            $role,
            $no_hp,
            $alamat
        );

        if(mysqli_stmt_execute($insert)){

            echo "<script>

            alert('Registrasi Berhasil');

            window.location='login.php';

            </script>";

        }else{

            echo "<script>

            alert('Registrasi Gagal');

            </script>";

        }

    }

}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Registrasi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="assets/css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

</head>

<body>

<div class="container">

<div class="login-container">

<div class="left-panel">

<div class="logo-circle">

<i class="fas fa-user-plus"></i>

</div>

<h1>SM SPORT CENTER</h1>

<p>

Daftarkan akun Anda untuk melakukan reservasi lapangan secara online.

</p>

</div>

<div class="right-panel">

<div class="form-title">

<h2>REGISTRASI</h2>

<p>Silakan isi data berikut</p>

</div>

<form method="POST">

<div class="mb-3">

<input
type="text"
name="nama"
class="form-control"
placeholder="Nama Lengkap"
required>

</div>

<div class="mb-3">

<input
type="text"
name="username"
class="form-control"
placeholder="Username"
required>

</div>

<div class="mb-3">

<input
type="email"
name="email"
class="form-control"
placeholder="Email"
required>

</div>

<div class="mb-3">

<input
type="password"
name="password"
class="form-control"
placeholder="Password"
required>

</div>

<div class="mb-3">

<input
type="text"
name="no_hp"
class="form-control"
placeholder="Nomor HP"
required>

</div>

<div class="mb-3">

<textarea
name="alamat"
class="form-control"
placeholder="Alamat"
required></textarea>

</div>

<button
type="submit"
name="register"
class="btn-custom">

Daftar

</button>

</form>

<div class="link-area">

Sudah punya akun?

<a href="login.php">

Login

</a>

</div>

</div>

</div>

</div>

</body>

</html>