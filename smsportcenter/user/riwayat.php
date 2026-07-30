<?php
session_start();
include "../config/koneksi.php";

/*
|--------------------------------------------------------------------------
| VALIDASI LOGIN
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SESSION['role'] == "admin") {
    header("Location: ../admin/dashboard.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| DATA USER LOGIN
|--------------------------------------------------------------------------
*/

$id_user = $_SESSION['id_user'];

/*
|--------------------------------------------------------------------------
| QUERY RIWAYAT RESERVASI
|--------------------------------------------------------------------------
*/

$query = mysqli_query($conn, "
SELECT
    r.*,
    l.nama_lapangan,
    l.jenis,
    l.gambar
FROM reservasi r
INNER JOIN lapangan l
    ON r.id_lapangan=l.id_lapangan
WHERE r.id_user='$id_user'
ORDER BY
    r.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Riwayat Reservasi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<link rel="stylesheet"
href="../assets/css/riwayat.css">

</head>

<body>

<?php

if(isset($_SESSION['booking_success'])){

?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

document.addEventListener("DOMContentLoaded",function(){

Swal.fire({

icon:"success",

title:"Reservasi Berhasil",

html:`

<br><br>

Silakan lakukan pembayaran agar reservasi dapat diproses oleh Admin.

`,

confirmButtonText:"Lihat Riwayat",

confirmButtonColor:"#0d6efd"

});

});

</script>

<?php

unset($_SESSION['booking_success']);

unset($_SESSION['kode_booking']);

}

?>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">

<div class="container">

<a class="navbar-brand d-flex align-items-center" href="index.php">

<img
src="../assets/img/logo.png"
alt="Logo"
width="45"
height="45"
class="me-2">

<span class="fw-bold">

SM Sport Center

</span>

</a>

<button
class="navbar-toggler"
data-bs-toggle="collapse"
data-bs-target="#menu">

<span class="navbar-toggler-icon"></span>

</button>

<div
class="collapse navbar-collapse"
id="menu">

<ul class="navbar-nav ms-auto">

<li class="nav-item">

<a
class="nav-link"
href="index.php">

Home

</a>

</li>

<li class="nav-item">

<a
class="nav-link active"
href="riwayat.php">

Riwayat

</a>

</li>

<li class="nav-item">

<a
class="nav-link text-warning"
href="../logout.php">

Logout

</a>

</li>

</ul>

</div>

</div>

</nav>

<section class="hero">

<div class="container text-center">

<h1>

Riwayat Reservasi

</h1>

<p>

Seluruh reservasi yang pernah Anda lakukan akan tampil di halaman ini.

</p>

</div>

</section>

<div class="container mt-5">

<h3 class="section-title">

Riwayat Booking

</h3>

<div class="row">

<?php if(mysqli_num_rows($query) > 0){ ?>

<?php while($row = mysqli_fetch_assoc($query)){ ?>

<div class="col-lg-6 mb-4">

<div class="card booking-card shadow-sm">

<div class="row g-0">

<!-- FOTO LAPANGAN -->

<div class="col-md-4">

<?php if(!empty($row['gambar'])){ ?>

<?php

$gambar = "../assets/img/lapangan/" . $row['gambar'];

if (
    empty($row['gambar']) ||
    !file_exists($gambar)
) {

    $gambar = "../assets/img/lapangan/default.jpg";

}

?>

<img
    src="<?= $gambar; ?>"
    alt="<?= $row['nama_lapangan']; ?>"
    style="
        width:100%;
        height:220px;
        object-fit:cover;
    ">

<?php }else{ ?>

<img
src="https://placehold.co/600x400?text=Lapangan"
class="booking-image">

<?php } ?>

</div>

<!-- INFORMASI -->

<div class="col-md-8">

<div class="card-body">

<h5 class="fw-bold mb-2">

<?php echo htmlspecialchars($row['nama_lapangan']); ?>

</h5>

<p class="text-muted mb-3">

<?php echo htmlspecialchars($row['jenis']); ?>

</p>

<div class="booking-info">

<div>

<i class="fa-solid fa-calendar-days text-primary"></i>

<?= date('d F Y',strtotime($row['tanggal'])); ?>

</div>

<div>

<i class="fa-solid fa-clock text-success"></i>

<?= substr($row['jam_mulai'],0,5); ?>

-

<?= substr($row['jam_selesai'],0,5); ?>

</div>

<div>

<i class="fa-solid fa-money-bill text-warning"></i>

Rp <?= number_format($row['total'],0,",","."); ?>

</div>

<div>

<i class="fa-solid fa-barcode text-secondary"></i>

<?= $row['kode_booking']; ?>

</div>

</div>

<hr>

<div class="d-flex justify-content-between align-items-center">

<!-- STATUS -->

<div>

<?php

switch($row['status']){

case 'Pending':

echo '<span class="badge bg-warning text-dark">Pending</span>';

break;

case 'Lunas':

echo '<span class="badge bg-success">Lunas</span>';

break;

case 'Selesai':

echo '<span class="badge bg-primary">Selesai</span>';

break;

case 'Batal':

echo '<span class="badge bg-danger">Batal</span>';

break;

}

?>

</div>

</div>

</div>

</div>

</div>

</div>

</div>

<?php } ?>

<?php }else{ ?>

<div class="col-12">

<div class="alert alert-info text-center shadow-sm">

<h5 class="mb-2">

<i class="fa-solid fa-circle-info"></i>

Belum Ada Riwayat Reservasi

</h5>

<p class="mb-0">

Silakan lakukan reservasi lapangan terlebih dahulu.

</p>

</div>

</div>

<?php } ?>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>