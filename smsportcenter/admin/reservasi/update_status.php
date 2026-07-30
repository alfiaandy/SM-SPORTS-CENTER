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
| VALIDASI ID RESERVASI
|--------------------------------------------------------------------------
*/

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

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
    id_reservasi,
    kode_booking,
    status
FROM reservasi
WHERE id_reservasi = ?
LIMIT 1
";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {

    $_SESSION['error'] = "Data reservasi tidak ditemukan.";

    header("Location: index.php");
    exit;
}

$reservasi = mysqli_fetch_assoc($result);

$statusSekarang = $reservasi['status'];

/*
|--------------------------------------------------------------------------
| DAFTAR STATUS YANG DIPERBOLEHKAN
|--------------------------------------------------------------------------
*/

$statusTersedia = [];

switch ($statusSekarang) {

    case "Pending":

        $statusTersedia = [
            "Lunas",
            "Batal"
        ];

        break;

    case "Lunas":

        $statusTersedia = [
            "Selesai"
        ];

        break;

    default:

        $statusTersedia = [];

        break;
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Update Status Reservasi</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body class="bg-light">

<div class="container py-5">

<div class="row justify-content-center">

<div class="col-lg-6">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h4 class="mb-0">

<i class="fa-solid fa-pen"></i>

Update Status Reservasi

</h4>

</div>

<div class="card-body">

<form
method="POST"
action="proses_update_status.php">

<input
type="hidden"
name="id_reservasi"
value="<?= $reservasi['id_reservasi']; ?>">

<div class="mb-3">

<label class="form-label">

Kode Booking

</label>

<input
type="text"
class="form-control"
value="<?= htmlspecialchars($reservasi['kode_booking']); ?>"
readonly>

</div>

<div class="mb-3">

<label class="form-label">

Status Saat Ini

</label>

<input
type="text"
class="form-control"
value="<?= htmlspecialchars($statusSekarang); ?>"
readonly>

</div>

<div class="mb-4">

<label class="form-label">

Ubah Menjadi

</label>

<?php if(count($statusTersedia)>0): ?>

<select
class="form-select"
name="status_baru"
required>

<option value="">

-- Pilih Status --

</option>

<?php foreach($statusTersedia as $status): ?>

<option value="<?= $status; ?>">

<?= $status; ?>

</option>

<?php endforeach; ?>

</select>

<?php else: ?>

<input
type="text"
class="form-control"
value="Status tidak dapat diubah lagi"
readonly>

<?php endif; ?>

</div>

<div class="d-grid gap-2">

<?php if(count($statusTersedia)>0): ?>

<button
class="btn btn-success">

<i class="fa-solid fa-floppy-disk"></i>

Simpan Perubahan

</button>

<?php endif; ?>

<a
href="index.php"
class="btn btn-secondary">

Kembali

</a>

</div>

</form>

</div>

</div>

</div>

</div>

</div>

</body>

</html>