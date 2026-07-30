<?php

require_once "../config/auth.php";
require_once "../config/koneksi.php";

/*
|--------------------------------------------------------------------------
| QUERY DASHBOARD
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| Total Reservasi
|--------------------------------------------------------------------------
*/

$queryReservasi = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM reservasi"
);

$totalReservasi = mysqli_fetch_assoc($queryReservasi)['total'];


/*
|--------------------------------------------------------------------------
| Reservasi Pending
|--------------------------------------------------------------------------
*/

$queryPending = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM reservasi
     WHERE status='Pending'"
);

$totalPending = mysqli_fetch_assoc($queryPending)['total'];


/*
|--------------------------------------------------------------------------
| Reservasi Lunas
|--------------------------------------------------------------------------
*/

$queryLunas = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM reservasi
     WHERE status IN('Lunas','Selesai')"
);

$totalLunas = mysqli_fetch_assoc($queryLunas)['total'];


/*
|--------------------------------------------------------------------------
| Pendapatan
|--------------------------------------------------------------------------
*/

$queryPendapatan = mysqli_query(
    $conn,
    "SELECT
        COALESCE(SUM(total),0) AS total
     FROM reservasi
     WHERE status IN('Lunas','Selesai')"
);

$totalPendapatan = mysqli_fetch_assoc($queryPendapatan)['total'];


/*
|--------------------------------------------------------------------------
| Lapangan Aktif
|--------------------------------------------------------------------------
*/

$queryLapangan = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM lapangan
     WHERE status='Aktif'"
);

$totalLapangan = mysqli_fetch_assoc($queryLapangan)['total'];


/*
|--------------------------------------------------------------------------
| Total Customer
|--------------------------------------------------------------------------
*/

$queryCustomer = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM users
     WHERE role='User'"
);

$totalCustomer = mysqli_fetch_assoc($queryCustomer)['total'];


/*
|--------------------------------------------------------------------------
| Reservasi Terbaru
|--------------------------------------------------------------------------
*/

$queryReservasiTerbaru = mysqli_query(
    $conn,
    "SELECT

        r.id_reservasi,
        r.kode_booking,
        r.tanggal,
        r.status,

        u.nama,

        l.nama_lapangan

    FROM reservasi r

    INNER JOIN users u
        ON r.id_user = u.id_user

    INNER JOIN lapangan l
        ON r.id_lapangan = l.id_lapangan

    ORDER BY r.created_at DESC

    LIMIT 5"
);

include "../layout/header.php";
include "../layout/sidebar.php";
include "../layout/navbar.php";

?>

<div class="container-fluid">

    <!-- Header -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="fw-bold mb-1">

                Dashboard

            </h3>

            <small class="text-muted">

                Ringkasan aktivitas SM Sport Center.

            </small>

        </div>

    </div>

    <div class="row g-4">

    <!-- Total Reservasi -->

<div class="col-xl-3 col-md-6">

    <div class="card shadow border-0 h-100">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <small class="text-muted">

                        Total Reservasi

                    </small>

                    <h2 class="fw-bold mt-2 mb-0">

                        <?= $totalReservasi; ?>

                    </h2>

                </div>

                <div class="text-primary">

                    <i class="fa-solid fa-calendar-check fa-2x"></i>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- Pending -->

<div class="col-xl-3 col-md-6">

    <div class="card shadow border-0 h-100">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <small class="text-muted">

                        Booking Pending

                    </small>

                    <h2 class="fw-bold text-warning mt-2 mb-0">

                        <?= $totalPending; ?>

                    </h2>

                </div>

                <div class="text-warning">

                    <i class="fa-solid fa-clock fa-2x"></i>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- Pendapatan -->

<div class="col-xl-3 col-md-6">

    <div class="card shadow border-0 h-100">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <small class="text-muted">

                        Pendapatan

                    </small>

                    <h4 class="fw-bold text-success mt-2 mb-0">

                        Rp <?= number_format($totalPendapatan,0,",","."); ?>

                    </h4>

                </div>

                <div class="text-success">

                    <i class="fa-solid fa-wallet fa-2x"></i>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- Lapangan -->

<div class="col-xl-3 col-md-6">

    <div class="card shadow border-0 h-100">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <small class="text-muted">

                        Lapangan Aktif

                    </small>

                    <h2 class="fw-bold text-danger mt-2 mb-0">

                        <?= $totalLapangan; ?>

                    </h2>

                </div>

                <div class="text-danger">

                    <i class="fa-solid fa-futbol fa-2x"></i>

                </div>

            </div>

        </div>

    </div>

</div>

</div>

</div>
<?php

include "../layout/footer.php";

?>