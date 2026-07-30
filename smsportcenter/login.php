<?php
session_start();
include "config/koneksi.php";

// Jika sudah login
if (isset($_SESSION['login'])) {

    if ($_SESSION['role'] == "admin") {

        header("Location: admin/dashboard.php");

    } else {

        header("Location: user/index.php");

    }

    exit;
}

// Proses Login
if (isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username=? OR email=?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "ss", $username, $username);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {

            $_SESSION['login'] = true;
            $_SESSION['id_user'] = $user['id_user'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] == "admin") {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: user/index.php");
            }
            exit;

        } else {

            $error = "Password yang Anda masukkan salah.";

        }

    } else {

        $error = "Username atau Email tidak ditemukan.";

    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Login SM Sport Center</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

</head>

<body>

<div class="container">

<div class="login-container">

<!-- PANEL KIRI -->

<div class="left-panel">

<div class="logo-circle">

<img src="assets/img/logo.png" alt="">

<i class=""></i>

</div>

<h1>SM SPORT CENTER</h1>

<p>

Sistem Reservasi Lapangan Futsal dan Badminton Berbasis Web.

Reservasi menjadi lebih cepat, mudah, dan tanpa bentrok jadwal.

</p>

</div>

<!-- PANEL KANAN -->

<div class="right-panel">

<div class="form-title">

<h2>LOGIN</h2>

<p>Silakan masuk ke akun Anda</p>

</div>

<?php if(isset($error)){ ?>

<div class="alert alert-danger">

<?php echo $error; ?>

</div>

<?php } ?>

<form method="POST">

<div class="mb-3">

<label class="form-label">

Username / Email

</label>

<input
type="text"
name="username"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">

Password

</label>

<input
type="password"
name="password"
class="form-control"
required>

</div>

<button
type="submit"
name="login"
class="btn-custom">

<i class="fas fa-sign-in-alt"></i>

Masuk

</button>

</form>

<div class="link-area">

Belum punya akun?

<a href="register.php">

Daftar Sekarang

</a>

</div>

</div>

</div>

</div>

</body>

</html>