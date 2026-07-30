<?php

require_once "../../config/auth.php";
require_once "../../config/koneksi.php";

/*
|--------------------------------------------------------------------------
| FILTER TANGGAL
|--------------------------------------------------------------------------
*/

$tanggal_awal = "";

$tanggal_akhir = "";

$sql = "

SELECT

    r.id_reservasi,
    r.kode_booking,
    r.tanggal,
    r.jam_mulai,
    r.jam_selesai,
    r.total,
    r.status,

    u.nama,

    l.nama_lapangan

FROM reservasi r

INNER JOIN users u
ON r.id_user = u.id_user

INNER JOIN lapangan l
ON r.id_lapangan = l.id_lapangan

";

if(isset($_GET['tanggal_awal'])){

    $tanggal_awal = $_GET['tanggal_awal'];

}

if(isset($_GET['tanggal_akhir'])){

    $tanggal_akhir = $_GET['tanggal_akhir'];

}

if(

    !empty($tanggal_awal)

    &&

    !empty($tanggal_akhir)

){



$sql.="

WHERE

r.tanggal

BETWEEN

'$tanggal_awal'

AND

'$tanggal_akhir'

";

}



$query=mysqli_query($conn,$sql);

$totalReservasi=mysqli_num_rows($query);

$totalPendapatan=0;

while($row=mysqli_fetch_assoc($query)){

if(

$row['status']=="Lunas"

||

$row['status']=="Selesai"

){

$totalPendapatan+=$row['total'];

}

}

$query=mysqli_query($conn,$sql);

include "../../layout/header.php";
include "../../layout/sidebar.php";
include "../../layout/navbar.php";

?>

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h3 class="fw-bold">

            Laporan Reservasi

        </h3>

        <small class="text-muted">

            Laporan seluruh reservasi SM Sport Center

        </small>

    </div>

    <div>

        <a

        href="cetak.php?tanggal_awal=<?= $tanggal_awal; ?>&tanggal_akhir=<?= $tanggal_akhir; ?>"

        target="_blank"

        class="btn btn-success">

        <i class="fa-solid fa-print"></i>

        Cetak Laporan

        </a>

    </div>

</div>

</div>

<div class="card shadow-sm border-0 mb-4">

    <div class="card-body">

        <form method="GET">

            <div class="row g-3 align-items-end">

                <div class="col-md-4">

                    <label class="form-label fw-semibold">

                        Tanggal Awal

                    </label>

                    <input
                        type="date"
                        name="tanggal_awal"
                        class="form-control"
                        value="<?= $tanggal_awal; ?>">

                </div>

                <div class="col-md-4">

                    <label class="form-label fw-semibold">

                        Tanggal Akhir

                    </label>

                    <input
                        type="date"
                        name="tanggal_akhir"
                        class="form-control"
                        value="<?= $tanggal_akhir; ?>">

                </div>

                <div class="col-md-4">

                    <button
                        type="submit"
                        class="btn btn-primary">

                        <i class="fa-solid fa-filter"></i>

                        Tampilkan

                    </button>

                    <a
                        href="index.php"
                        class="btn btn-secondary">

                        Reset

                    </a>

                </div>

            </div>

        </form>

    </div>

</div>

<div class="row g-4 mb-4">

    <div class="col-md-6">

        <div class="card shadow-sm border-0 h-100">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <small class="text-muted">

                            Total Reservasi

                        </small>

                        <h2 class="fw-bold mt-2">

                            <?= $totalReservasi; ?>

                        </h2>

                    </div>

                    <i class="fa-solid fa-calendar-check fa-3x text-primary"></i>

                </div>

            </div>

        </div>

    </div>

    <div class="col-md-6">

        <div class="card shadow-sm border-0 h-100">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <small class="text-muted">

                            Total Pendapatan

                        </small>

                        <h2 class="fw-bold mt-2 text-success">

                            Rp <?= number_format($totalPendapatan,0,",","."); ?>

                        </h2>

                    </div>

                    <i class="fa-solid fa-money-bill-wave fa-3x text-success"></i>

                </div>

            </div>

        </div>

    </div>

</div>

<div class="card shadow-sm border-0">

    <div class="card-header bg-white">

        <h5 class="mb-0">

            Data Laporan Reservasi

        </h5>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-primary">

                    <tr>

                        <th width="60">No</th>

                        <th>Kode Booking</th>

                        <th>Customer</th>

                        <th>Lapangan</th>

                        <th>Tanggal</th>

                        <th>Jam</th>

                        <th>Status</th>

                        <th>Total</th>

                    </tr>

                </thead>

                <tbody>
                    <?php

$no = 1;

if(mysqli_num_rows($query) > 0){

while($row = mysqli_fetch_assoc($query)){

?>

<tr>

    <td><?= $no++; ?></td>

    <td>

        <strong>

            <?= $row['kode_booking']; ?>

        </strong>

    </td>

    <td>

        <?= $row['nama']; ?>

    </td>

    <td>

        <?= $row['nama_lapangan']; ?>

    </td>

    <td>

        <?= date('d-m-Y', strtotime($row['tanggal'])); ?>

    </td>

    <td>

        <?= substr($row['jam_mulai'],0,5); ?>

        -

        <?= substr($row['jam_selesai'],0,5); ?>

    </td>

    <td>

<?php

if($row['status']=="Pending"){

?>

<span class="badge bg-warning text-dark">

Pending

</span>

<?php

}elseif($row['status']=="Lunas"){

?>

<span class="badge bg-success">

Lunas

</span>

<?php

}elseif($row['status']=="Selesai"){

?>

<span class="badge bg-primary">

Selesai

</span>

<?php

}else{

?>

<span class="badge bg-danger">

Batal

</span>

<?php

}

?>

</td>

<td>

Rp <?= number_format($row['total'],0,",","."); ?>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="8" class="text-center py-4">

<div class="text-muted">

<i class="fa-solid fa-folder-open fa-2x mb-2"></i>

<br>

Belum ada data reservasi.

</div>

</td>

</tr>

<?php

}

?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</div>