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
| VALIDASI REQUEST
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header("Location: index.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| AMBIL DATA USER LOGIN
|--------------------------------------------------------------------------
*/

$id_user = (int) $_SESSION['id_user'];

/*
|--------------------------------------------------------------------------
| AMBIL DATA FORM
|--------------------------------------------------------------------------
*/

$id_lapangan = isset($_POST['id_lapangan'])
    ? (int) $_POST['id_lapangan']
    : 0;

$tanggal = trim($_POST['tanggal'] ?? '');

$jam_mulai = trim($_POST['jam_mulai'] ?? '');

$jam_selesai = trim($_POST['jam_selesai'] ?? '');

/*
|--------------------------------------------------------------------------
| VALIDASI INPUT
|--------------------------------------------------------------------------
*/

if (
    $id_lapangan <= 0 ||
    empty($tanggal) ||
    empty($jam_mulai) ||
    empty($jam_selesai)
) {

    $_SESSION['error'] = "Semua data reservasi wajib diisi.";

    header("Location: reservasi.php?id=".$id_lapangan);

    exit;
}

/*
|--------------------------------------------------------------------------
| VALIDASI FORMAT TANGGAL
|--------------------------------------------------------------------------
*/

if (!strtotime($tanggal)) {

    $_SESSION['error'] = "Tanggal tidak valid.";

    header("Location: reservasi.php?id=".$id_lapangan);

    exit;
}

/*
|--------------------------------------------------------------------------
| VALIDASI JAM
|--------------------------------------------------------------------------
*/

$timestamp_mulai = strtotime($tanggal . " " . $jam_mulai);

$timestamp_selesai = strtotime($tanggal . " " . $jam_selesai);

if ($timestamp_mulai === false || $timestamp_selesai === false) {

    $_SESSION['error'] = "Format jam tidak valid.";

    header("Location: reservasi.php?id=".$id_lapangan);

    exit;
}

/*
|--------------------------------------------------------------------------
| VALIDASI DURASI
|--------------------------------------------------------------------------
*/

if ($timestamp_selesai <= $timestamp_mulai) {

    $_SESSION['error'] = "Jam selesai harus lebih besar dari jam mulai.";

    header("Location: reservasi.php?id=".$id_lapangan);

    exit;
}

/*
|--------------------------------------------------------------------------
| VALIDASI JAM REALTIME
|--------------------------------------------------------------------------
*/

date_default_timezone_set('Asia/Jakarta');

$hariIni = date('Y-m-d');

if ($tanggal == $hariIni) {

    $waktuSekarang = strtotime(date('Y-m-d H:i'));

    $waktuReservasi = strtotime(
        $tanggal . ' ' . $jam_mulai
    );

    if ($waktuReservasi <= $waktuSekarang) {

        $_SESSION['error'] =
        "Tidak dapat melakukan reservasi pada jam yang sudah lewat.";

        header(
            "Location: reservasi.php?id=".$id_lapangan
        );

        exit;
    }
}

/*
|--------------------------------------------------------------------------
| HITUNG DURASI BERMAIN
|--------------------------------------------------------------------------
*/

$durasi = ($timestamp_selesai - $timestamp_mulai) / 3600;

if ($durasi <= 0) {

    $_SESSION['error'] = "Durasi bermain tidak valid.";

    header("Location: reservasi.php?id=".$id_lapangan);

    exit;
}

/*
|--------------------------------------------------------------------------
| AMBIL DATA LAPANGAN
|--------------------------------------------------------------------------
*/

$sqlLapangan = "
SELECT
    id_lapangan,
    nama_lapangan,
    jenis,
    harga,
    status
FROM lapangan
WHERE id_lapangan = ?
LIMIT 1
";

$stmtLapangan = mysqli_prepare($conn, $sqlLapangan);

mysqli_stmt_bind_param(
    $stmtLapangan,
    "i",
    $id_lapangan
);

mysqli_stmt_execute($stmtLapangan);

$resultLapangan = mysqli_stmt_get_result($stmtLapangan);

if (mysqli_num_rows($resultLapangan) == 0) {

    $_SESSION['error'] = "Data lapangan tidak ditemukan.";

    header("Location: index.php");
    exit;
}

$lapangan = mysqli_fetch_assoc($resultLapangan);

/*
|--------------------------------------------------------------------------
| VALIDASI STATUS LAPANGAN
|--------------------------------------------------------------------------
*/

if ($lapangan['status'] != "Aktif") {

    $_SESSION['error'] = "Lapangan sedang tidak tersedia.";

    header("Location: index.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| DATA LAPANGAN
|--------------------------------------------------------------------------
*/

$nama_lapangan = $lapangan['nama_lapangan'];

$jenis = $lapangan['jenis'];

$harga_per_jam = (int) $lapangan['harga'];

/*
|--------------------------------------------------------------------------
| HITUNG TOTAL PEMBAYARAN
|--------------------------------------------------------------------------
*/

$total_bayar = $durasi * $harga_per_jam;



// Tidak dapat melakukan reservasi pada jam yang sudah lewat

date_default_timezone_set('Asia/Jakarta');

$hariIni = date('Y-m-d');
$jamSekarang = date('H:i');

if (
    $tanggal == $hariIni &&
    $jam_mulai <= $jamSekarang
) {

    $_SESSION['error'] =
    "Tidak dapat melakukan reservasi pada jam yang sudah lewat.";

    header("Location: reservasi.php?id=".$id_lapangan);

    exit;
}   

/*
|--------------------------------------------------------------------------
| VALIDASI TOTAL
|--------------------------------------------------------------------------
*/

if ($total_bayar <= 0) {

    $_SESSION['error'] = "Total pembayaran tidak valid.";

    header("Location: reservasi.php?id=".$id_lapangan);

    exit;
}

/*
|--------------------------------------------------------------------------
| CEK DOUBLE BOOKING
|--------------------------------------------------------------------------
|
| Logika:
| Booking dianggap bentrok apabila:
|
| jam_mulai < jam_selesai_lama
| DAN
| jam_selesai > jam_mulai_lama
|
| Contoh:
|
| Booking Lama : 08:00 - 10:00
| Booking Baru : 09:00 - 11:00  -> Bentrok
| Booking Baru : 10:00 - 12:00  -> Tidak Bentrok
|
*/

$sqlCek = "
SELECT
    id_reservasi
FROM reservasi
WHERE
    id_lapangan = ?
    AND tanggal = ?
    AND status IN ('Pending','Lunas')
    AND (
        jam_mulai < ?
        AND jam_selesai > ?
    )
LIMIT 1
";

$stmtCek = mysqli_prepare($conn, $sqlCek);

mysqli_stmt_bind_param(
    $stmtCek,
    "isss",
    $id_lapangan,
    $tanggal,
    $jam_selesai,
    $jam_mulai
);

mysqli_stmt_execute($stmtCek);

$resultCek = mysqli_stmt_get_result($stmtCek);

if (mysqli_num_rows($resultCek) > 0) {

    $_SESSION['error'] = "Jadwal yang dipilih sudah dibooking oleh pengguna lain.";

    header("Location: reservasi.php?id=".$id_lapangan);

    exit;
}

/*
|--------------------------------------------------------------------------
| GENERATE KODE BOOKING
|--------------------------------------------------------------------------
|
| Format :
| BK202607200001
|
*/

$kode_booking =
    "BK" .
    date("Ymd") .
    str_pad(
        rand(1,9999),
        4,
        "0",
        STR_PAD_LEFT
    );

/*
|--------------------------------------------------------------------------
| DEFAULT DATA
|--------------------------------------------------------------------------
*/

$status = "Pending";

$bukti = NULL;


/*
|--------------------------------------------------------------------------
| SIMPAN RESERVASI
|--------------------------------------------------------------------------
*/

mysqli_begin_transaction($conn);

try {

    $sqlInsert = "
    INSERT INTO reservasi
    (
        id_user,
        id_lapangan,
        tanggal,
        jam_mulai,
        jam_selesai,
        total,
        kode_booking,
        bukti,
        status
    )
    VALUES
    (
        ?,
        ?,
        ?,
        ?,
        ?,
        ?,
        ?,
        ?,
        ?
    )
    ";

    $stmtInsert = mysqli_prepare($conn, $sqlInsert);

    mysqli_stmt_bind_param(

        $stmtInsert,

        "iisssisss",

        $id_user,

        $id_lapangan,

        $tanggal,

        $jam_mulai,

        $jam_selesai,

        $total_bayar,

        $kode_booking,

        $bukti,

        $status

    );

    mysqli_stmt_execute($stmtInsert);

/*
|--------------------------------------------------------------------------
| CEK HASIL INSERT
|--------------------------------------------------------------------------
*/

if (mysqli_stmt_affected_rows($stmtInsert) <= 0) {

    throw new Exception("Reservasi gagal disimpan.");

}

/*
|--------------------------------------------------------------------------
| COMMIT TRANSACTION
|--------------------------------------------------------------------------
*/

mysqli_commit($conn);

$_SESSION['booking_success'] = true;
$_SESSION['kode_booking'] = $kode_booking;

header("Location: reservasi.php?id=".$id_lapangan);
// atau index.php jika kamu lebih suka
exit;

} catch (Exception $e) {

/*
|--------------------------------------------------------------------------
| ROLLBACK
|--------------------------------------------------------------------------
*/

mysqli_rollback($conn);

/*
|--------------------------------------------------------------------------
| SIMPAN ERROR
|--------------------------------------------------------------------------
*/

$_SESSION['error'] = $e->getMessage();

/*
|--------------------------------------------------------------------------
| KEMBALI KE HALAMAN RESERVASI
|--------------------------------------------------------------------------
*/

header("Location: reservasi.php?id=".$id_lapangan);

exit;

}

mysqli_stmt_close($stmtInsert);

mysqli_close($conn);