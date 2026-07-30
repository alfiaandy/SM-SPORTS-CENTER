<?php
session_start();

require_once "../../config/koneksi.php";
require_once "../../config/config.php";

/*
|--------------------------------------------------------------------------
| VALIDASI LOGIN
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION['login'])) {

    header("Location: ../../login.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| VALIDASI ID
|--------------------------------------------------------------------------
*/

$id = isset($_GET['id'])
    ? (int) $_GET['id']
    : 0;

if ($id <= 0) {

    header("Location: index.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| AMBIL DATA RESERVASI
|--------------------------------------------------------------------------
*/

$sql = "
SELECT

r.*,

u.nama,
u.username,
u.email,
u.no_hp,
u.alamat,

l.nama_lapangan,
l.jenis,
l.harga,
l.gambar

FROM reservasi r

INNER JOIN users u
ON r.id_user = u.id_user

INNER JOIN lapangan l
ON r.id_lapangan = l.id_lapangan

WHERE r.id_reservasi = ?

LIMIT 1
";

$stmt = mysqli_prepare($conn,$sql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if(mysqli_num_rows($result)==0){

    header("Location:index.php");
    exit;

}

$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Detail Reservasi</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body class="bg-light">

<div class="container py-4">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h4 class="mb-0">

<i class="fa-solid fa-circle-info"></i>

Detail Reservasi

</h4>

</div>

<div class="card-body">

<div class="row">

<div class="col-md-6">

<label class="fw-bold">

Kode Booking

</label>

<input
class="form-control"
value="<?= $data['kode_booking']; ?>"
readonly>

</div>

<div class="col-md-6">

<label class="fw-bold">

Status

</label>

<input
class="form-control"
value="<?= $data['status']; ?>"
readonly>

</div>

</div>

<hr>

<h5 class="mb-3">

<i class="fa-solid fa-user"></i>

Data Customer

</h5>

<table class="table table-bordered">

<tr>

<th width="30%">Nama</th>

<td><?= htmlspecialchars($data['nama']); ?></td>

</tr>

<tr>

<th>Username</th>

<td><?= htmlspecialchars($data['username']); ?></td>

</tr>

<tr>

<th>Email</th>

<td><?= htmlspecialchars($data['email']); ?></td>

</tr>

<tr>

<th>No HP</th>

<td><?= htmlspecialchars($data['no_hp']); ?></td>

</tr>

<tr>

<th>Alamat</th>

<td><?= nl2br(htmlspecialchars($data['alamat'])); ?></td>

</tr>

</table>