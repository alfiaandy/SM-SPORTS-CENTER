<?php
session_start();

require_once "../config/koneksi.php";
require_once "../config/config.php";

/*
|--------------------------------------------------------------------------
| VALIDASI LOGIN
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| DATA USER LOGIN
|--------------------------------------------------------------------------
*/

$id_user = (int) $_SESSION['id_user'];

/*
|--------------------------------------------------------------------------
| VALIDASI ID LAPANGAN
|--------------------------------------------------------------------------
*/

$id_lapangan = isset($_GET['id'])
    ? (int) $_GET['id']
    : 0;

if ($id_lapangan <= 0) {
    header("Location: index.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| AMBIL DATA LAPANGAN
|--------------------------------------------------------------------------
*/

$sql = "
SELECT *
FROM lapangan
WHERE id_lapangan = ?
AND status = 'Aktif'
LIMIT 1
";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id_lapangan
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {

    header("Location: index.php");
    exit;

}

$lapangan = mysqli_fetch_assoc($result);

/*
|--------------------------------------------------------------------------
| DATA LAPANGAN
|--------------------------------------------------------------------------
*/

$nama_lapangan = $lapangan['nama_lapangan'];

$jenis = $lapangan['jenis'];

$harga = (int)$lapangan['harga'];

$status = $lapangan['status'];

$gambar = $lapangan['gambar'];

$deskripsi = $lapangan['deskripsi'];
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>

        Reservasi Lapangan

    </title>

    <!-- Bootstrap -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- FontAwesome -->

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- SweetAlert -->

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- CSS -->

    <link
        rel="stylesheet"
        href="css/reservasi.css">

</head>

<body class="bg-light">

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

        <div class="card shadow border-0">

    <div class="card-header bg-primary text-white">

        <h4 class="mb-0">

            <i class="fa-solid fa-calendar-check"></i>

            Reservasi Lapangan

        </h4>

    </div>

    <div class="card-body">

          <form
    id="formReservasi"
    action="proses_reservasi.php"
    method="POST">

    <!-- Hidden Data -->

    <input
        type="hidden"
        name="id_user"
        value="<?= $id_user; ?>">

    <input
        type="hidden"
        id="id_lapangan"
        name="id_lapangan"
        value="<?= $id_lapangan; ?>">

    <input
        type="hidden"
        id="harga_per_jam"
        value="<?= $harga; ?>">

        <input
    type="hidden"
    id="total_bayar"
    name="total">

    <!-- Informasi Lapangan -->

    <div class="mb-4">

        <label class="form-label fw-semibold">

            Nama Lapangan

        </label>

        <input
            type="text"
            class="form-control"
            value="<?= $nama_lapangan; ?>"
            readonly>

    </div>

    <div class="row">

        <div class="col-md-6 mb-3">

            <label class="form-label fw-semibold">

                Jenis Lapangan

            </label>

            <input
                type="text"
                class="form-control"
                value="<?= $jenis; ?>"
                readonly>

        </div>

        <div class="col-md-6 mb-3">

            <label class="form-label fw-semibold">

                Harga per Jam

            </label>

            <input
                type="text"
                class="form-control"
                value="Rp <?= number_format($harga); ?>"
                readonly>

        </div>

    </div>

        <!-- ==========================
             TANGGAL
        =========================== -->

        <div class="mb-4">

            <label class="form-label fw-semibold">

                <i class="fa-solid fa-calendar-days"></i>

                Tanggal Bermain

            </label>

            <input
                type="date"
                class="form-control"
                id="tanggal"
                name="tanggal"
                min="<?= date('Y-m-d'); ?>"
                required>

        </div>

        <!-- ==========================
             JAM
        =========================== -->

        <div class="row">

            <!-- Jam Mulai -->

            <div class="col-md-6 mb-3">

                <label class="form-label fw-semibold">

                    <i class="fa-regular fa-clock text-success"></i>

                    Jam Mulai

                </label>

                <select
                    class="form-select"
                    id="jam_mulai"
                    name="jam_mulai"
                    required>

                    <option value="">

                        -- Pilih Jam --

                    </option>

                    <?php
                    for($i=8;$i<=21;$i++):

                        $jam=sprintf("%02d:00",$i);
                    ?>

                    <option value="<?= $jam; ?>">

                        <?= $jam; ?>

                    </option>

                    <?php endfor; ?>

                </select>

            </div>

            <!-- Jam Selesai -->

            <div class="col-md-6 mb-3">

                <label class="form-label fw-semibold">

                    <i class="fa-regular fa-clock text-danger"></i>

                    Jam Selesai

                </label>

                <select
                    class="form-select"
                    id="jam_selesai"
                    name="jam_selesai"
                    required>

                    <option value="">

                        -- Pilih Jam --

                    </option>

                    <?php
                    for($i=9;$i<=22;$i++):

                        $jam=sprintf("%02d:00",$i);
                    ?>

                    <option value="<?= $jam; ?>">

                        <?= $jam; ?>

                    </option>

                    <?php endfor; ?>

                </select>

            </div>

        </div>

        <!-- ==========================
             DURASI & TOTAL
        =========================== -->

        <div class="row mt-2">

            <div class="col-md-6 mb-3">

                <label class="form-label fw-semibold">

                    Durasi Bermain

                </label>

                <input
                    type="text"
                    class="form-control"
                    id="durasi"
                    value="-"
                    readonly>

            </div>

            <div class="col-md-6 mb-3">

                <label class="form-label fw-semibold">

                    Total Pembayaran

                </label>

                <div class="total-box">

                    <span id="totalText">

                        Rp 0

                    </span>

                </div>

            </div>

        </div>

        <!-- ==========================
             STATUS
        =========================== -->

        <div
            class="alert alert-secondary"
            id="statusJadwal">

            <i class="fa-solid fa-circle-info"></i>

            Silakan pilih tanggal dan jam bermain,
            kemudian klik

            <strong>Cek Ketersediaan</strong>

        </div>

        <!-- ==========================
             BUTTON
        =========================== -->

        <div class="d-grid gap-3">

            <button
                type="button"
                class="btn btn-warning btn-lg"
                id="cekJadwal">

                <i class="fa-solid fa-magnifying-glass"></i>

                Cek Ketersediaan

            </button>

            <button
                type="submit"
                class="btn btn-primary btn-lg"
                id="btnBooking"
                disabled>

                <i class="fa-solid fa-floppy-disk"></i>

                Booking Sekarang

            </button>

            <a
                href="index.php"
                class="btn btn-outline-secondary">

                <i class="fa-solid fa-arrow-left"></i>

                Kembali

            </a>

        </div>

    </div>

</div>

            </form>

        </div>

    </div>

</div>

<!-- Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Javascript Reservasi -->
<script src="js/reservasi.js"></script>

<?php if(isset($_SESSION['booking_success'])){ ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

document.addEventListener("DOMContentLoaded",function(){

Swal.fire({

    icon:'success',

    title:'Reservasi Berhasil',

    html:`
        Reservasi berhasil dibuat.<br><br>

        <b>Kode Booking</b><br>

        <?= $_SESSION['kode_booking']; ?>

        <br><br>

        Silakan lakukan pembayaran agar reservasi diproses Admin.
    `,

    showCancelButton:true,

    confirmButtonText:'Lihat Riwayat Reservasi',

    cancelButtonText:'Tutup',

    confirmButtonColor:'#0d6efd',

    cancelButtonColor:'#6c757d'

}).then((result)=>{

    if(result.isConfirmed){

        window.location.href='riwayat.php';

    }

});

});

</script>

<?php
unset($_SESSION['booking_success']);
unset($_SESSION['kode_booking']);
?>

<?php } ?>

</body>
</html>