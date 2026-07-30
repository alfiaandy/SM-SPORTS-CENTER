<?php

session_start();

require_once "../../config/koneksi.php";

header("Content-Type: application/json");

// ==========================================
// VALIDASI LOGIN
// ==========================================

if (!isset($_SESSION['login'])) {

    echo json_encode([
        "status"  => "error",
        "message" => "Silakan login terlebih dahulu."
    ]);

    exit;
}




// ==========================================
// VALIDASI INPUT
// ==========================================

$idLapangan = $_POST['id_lapangan'] ?? '';
$tanggal    = $_POST['tanggal'] ?? '';
$jamMulai   = $_POST['jam_mulai'] ?? '';
$jamSelesai = $_POST['jam_selesai'] ?? '';

date_default_timezone_set('Asia/Jakarta');

/*
|--------------------------------------------------------------------------
| VALIDASI JAM SUDAH LEWAT
|--------------------------------------------------------------------------
*/

if ($tanggal == date('Y-m-d')) {

    if (
        strtotime($tanggal . ' ' . $jamMulai)
        <= time()
    ) {

        echo json_encode([
            'error' => 'Jam yang dipilih sudah terlewat.'
        ]);

        exit;
    }
}

if (
    empty($idLapangan) ||
    empty($tanggal) ||
    empty($jamMulai) ||
    empty($jamSelesai)
) {

    echo json_encode([
        "status"  => "error",
        "message" => "Data reservasi belum lengkap."
    ]);

    exit;
}

// ==========================================
// VALIDASI JAM
// ==========================================

if ($jamSelesai <= $jamMulai) {

    echo json_encode([
        "status"  => "error",
        "message" => "Jam selesai harus lebih besar dari jam mulai."
    ]);

    exit;
}

// ==========================================
// CEK DOUBLE BOOKING
// ==========================================

$sql = mysqli_query(
    $conn,
    "SELECT id_reservasi
     FROM reservasi
     WHERE id_lapangan = '$idLapangan'
       AND tanggal = '$tanggal'
       AND status IN ('Pending','Dikonfirmasi')
       AND (
            ('$jamMulai' < jam_selesai)
            AND
            ('$jamSelesai' > jam_mulai)
       )"
);

// ==========================================
// HASIL
// ==========================================

if (mysqli_num_rows($sql) > 0) {

    echo json_encode([
        "status"  => "unavailable",
        "message" => "Jadwal sudah digunakan. Silakan pilih jam lain."
    ]);

} else {

    echo json_encode([
        "status"  => "available",
        "message" => "Jadwal tersedia. Silakan lanjutkan booking."
    ]);

}