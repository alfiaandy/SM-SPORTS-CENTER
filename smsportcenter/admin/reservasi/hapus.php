<?php

session_start();

require_once "../../config/auth.php";
require_once "../../config/koneksi.php";

/*
|--------------------------------------------------------------------------
| VALIDASI ID
|--------------------------------------------------------------------------
*/

$id = isset($_GET['id'])
    ? (int) $_GET['id']
    : 0;

if($id<=0){

    $_SESSION['error']="Data tidak ditemukan.";

    header("Location:index.php");

    exit;

}

/*
|--------------------------------------------------------------------------
| AMBIL STATUS
|--------------------------------------------------------------------------
*/

$sql="

SELECT

status,
kode_booking

FROM reservasi

WHERE id_reservasi=?

LIMIT 1

";

$stmt=mysqli_prepare($conn,$sql);

mysqli_stmt_bind_param(
$stmt,
"i",
$id
);

mysqli_stmt_execute($stmt);

$result=mysqli_stmt_get_result($stmt);

if(mysqli_num_rows($result)==0){

    $_SESSION['error']="Reservasi tidak ditemukan.";

    header("Location:index.php");

    exit;

}

$data=mysqli_fetch_assoc($result);

/*
|--------------------------------------------------------------------------
| VALIDASI STATUS
|--------------------------------------------------------------------------
*/

if(

$data['status']=="Lunas"

||

$data['status']=="Selesai"

){

$_SESSION['error']=
"Reservasi ".$data['kode_booking']." tidak dapat dihapus.";

header("Location:index.php");

exit;

}

/*
|--------------------------------------------------------------------------
| DELETE
|--------------------------------------------------------------------------
*/

$sqlDelete="

DELETE

FROM reservasi

WHERE id_reservasi=?

";

$stmtDelete=mysqli_prepare(
$conn,
$sqlDelete
);

mysqli_stmt_bind_param(
$stmtDelete,
"i",
$id
);

mysqli_stmt_execute(
$stmtDelete
);

/*
|--------------------------------------------------------------------------
| HASIL
|--------------------------------------------------------------------------
*/

if(mysqli_stmt_affected_rows($stmtDelete)>0){

$_SESSION['success']=
"Reservasi berhasil dihapus.";

}else{

$_SESSION['error']=
"Reservasi gagal dihapus.";

}

header("Location:index.php");

exit;

?>