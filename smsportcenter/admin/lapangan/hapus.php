<?php

require_once "../../config/auth.php";
require_once "../../config/koneksi.php";

/*
|--------------------------------------------------------------------------
| Validasi ID
|--------------------------------------------------------------------------
*/

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {

    $_SESSION['alert'] = [
        "icon"  => "error",
        "title" => "Gagal",
        "text"  => "Data lapangan tidak ditemukan."
    ];

    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

/*
|--------------------------------------------------------------------------
| Ambil Data Lapangan
|--------------------------------------------------------------------------
*/

$sql = "
SELECT
    gambar
FROM lapangan
WHERE id_lapangan = ?
LIMIT 1
";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {

    $_SESSION['alert'] = [
        "icon"  => "error",
        "title" => "Gagal",
        "text"  => "Data lapangan tidak ditemukan."
    ];

    header("Location: index.php");
    exit;
}

$data = mysqli_fetch_assoc($result);

/*
|--------------------------------------------------------------------------
| Hapus File Gambar
|--------------------------------------------------------------------------
*/

if (
    !empty($data['gambar']) &&
    $data['gambar'] != "default.jpg"
) {

    $path = "../../assets/img/lapangan/" . $data['gambar'];

    if (file_exists($path)) {

        unlink($path);

    }

}

/*
|--------------------------------------------------------------------------
| Hapus Data Database
|--------------------------------------------------------------------------
*/

$sqlDelete = "
DELETE FROM lapangan
WHERE id_lapangan = ?
";

$stmtDelete = mysqli_prepare($conn, $sqlDelete);

mysqli_stmt_bind_param($stmtDelete, "i", $id);

/*
|--------------------------------------------------------------------------
| Eksekusi
|--------------------------------------------------------------------------
*/

if (mysqli_stmt_execute($stmtDelete)) {

    $_SESSION['alert'] = [

        "icon"  => "success",
        "title" => "Berhasil",
        "text"  => "Data lapangan berhasil dihapus."

    ];

} else {

    $_SESSION['alert'] = [

        "icon"  => "error",
        "title" => "Gagal",
        "text"  => "Data lapangan gagal dihapus."

    ];

}

/*
|--------------------------------------------------------------------------
| Redirect
|--------------------------------------------------------------------------
*/

header("Location: index.php");
exit;