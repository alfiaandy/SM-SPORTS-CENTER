<?php

session_start();

require_once "../../config/koneksi.php";

header("Content-Type: application/json");

$tanggal=$_POST['tanggal'] ?? '';

$jamMulai=$_POST['jam_mulai'] ?? '';

$jamSelesai=$_POST['jam_selesai'] ?? '';

// Tidak dapat melakukan reservasi pada jam yang sudah lewat

date_default_timezone_set('Asia/Jakarta');

$hariIni = date('Y-m-d');
$jamSekarang = date('H:i');

if ($tanggal == $hariIni) {

    if ($jamMulai <= $jamSekarang) {

        echo json_encode([
            'error' => 'Jam yang dipilih sudah lewat.'
        ]);

        exit;
    }
}

if(

empty($tanggal)

||

empty($jamMulai)

||

empty($jamSelesai)

){

echo json_encode([]);

exit;

}

$query=mysqli_query($conn,"

SELECT

id_lapangan

FROM lapangan

WHERE status='Aktif'

ORDER BY id_lapangan ASC

");

$data=[];

while($lapangan=mysqli_fetch_assoc($query)){

$cek=mysqli_query($conn,"

SELECT id_reservasi

FROM reservasi

WHERE

id_lapangan='".$lapangan['id_lapangan']."'

AND tanggal='$tanggal'

AND status IN

(

'Pending',

'Dikonfirmasi',

'Lunas'

)

AND

(

('$jamMulai'<jam_selesai)

AND

('$jamSelesai'>jam_mulai)

)

LIMIT 1

");

$status="available";

if(mysqli_num_rows($cek)>0){

$status="booked";

}

$data[]=[

"id"=>$lapangan['id_lapangan'],

"status"=>$status

];

}

echo json_encode($data);

?>