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
| VALIDASI REQUEST
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] != "POST") {

    header("Location: index.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| AMBIL DATA FORM
|--------------------------------------------------------------------------
*/

$id_reservasi = isset($_POST['id_reservasi'])
    ? (int) $_POST['id_reservasi']
    : 0;

$statusBaru = trim($_POST['status_baru'] ?? '');

if ($id_reservasi <= 0 || empty($statusBaru)) {

    $_SESSION['error'] = "Data tidak lengkap.";

    header("Location: index.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| AMBIL STATUS LAMA
|--------------------------------------------------------------------------
*/

$sql = "
SELECT
    status
FROM reservasi
WHERE id_reservasi = ?
LIMIT 1
";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id_reservasi
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {

    $_SESSION['error'] = "Reservasi tidak ditemukan.";

    header("Location: index.php");
    exit;
}

$data = mysqli_fetch_assoc($result);

$statusLama = $data['status'];

/*
|--------------------------------------------------------------------------
| VALIDASI PERUBAHAN STATUS
|--------------------------------------------------------------------------
*/

$boleh = false;

if (
    $statusLama == "Pending"
    &&
    in_array($statusBaru, ["Lunas", "Batal"])
) {

    $boleh = true;

}

if (
    $statusLama == "Lunas"
    &&
    $statusBaru == "Selesai"
) {

    $boleh = true;

}

if (!$boleh) {

    $_SESSION['error'] =
        "Perubahan status tidak diperbolehkan.";

    header("Location: update_status.php?id=".$id_reservasi);

    exit;
}

/*
|--------------------------------------------------------------------------
| UPDATE STATUS
|--------------------------------------------------------------------------
*/

$sqlUpdate = "
UPDATE reservasi
SET status = ?
WHERE id_reservasi = ?
";

$stmtUpdate = mysqli_prepare(
    $conn,
    $sqlUpdate
);

mysqli_stmt_bind_param(

    $stmtUpdate,

    "si",

    $statusBaru,

    $id_reservasi

);

mysqli_stmt_execute($stmtUpdate);

/*
|--------------------------------------------------------------------------
| HASIL UPDATE
|--------------------------------------------------------------------------
*/

if (mysqli_stmt_affected_rows($stmtUpdate) > 0) {

    $_SESSION['success'] =
        "Status reservasi berhasil diperbarui.";

} else {

    $_SESSION['error'] =
        "Tidak ada perubahan status.";

}

header("Location: index.php");

exit;