<?php

require_once "../../config/auth.php";
require_once "../../config/koneksi.php";

$tanggal_awal=$_GET['tanggal_awal'] ?? "";

$tanggal_akhir=$_GET['tanggal_akhir'] ?? "";

$sql="

SELECT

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

ON r.id_user=u.id_user

INNER JOIN lapangan l

ON r.id_lapangan=l.id_lapangan

";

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

$sql.="

ORDER BY

r.tanggal ASC

";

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

?>

<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">

<title>

Cetak Laporan

</title>

<link

href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"

rel="stylesheet">

<style>

body{

margin:40px;

font-size:14px;

}

table{

font-size:13px;

}

</style>

</head>

<body>
    <div class="text-center mb-4">

<h2>

SM SPORT CENTER

</h2>

<h4>

LAPORAN RESERVASI

</h4>

<hr>

</div>

<p>

<b>Periode :</b>

<?php

if(

!empty($tanggal_awal)

&&

!empty($tanggal_akhir)

){

echo date(

'd-m-Y',

strtotime($tanggal_awal)

);

echo " s/d ";

echo date(

'd-m-Y',

strtotime($tanggal_akhir)

);

}else{

echo "Semua Data";

}

?>

</p>

<table class="table table-bordered">

<thead>

<tr>

<th>No</th>

<th>Kode</th>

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

$no=1;

while($row=mysqli_fetch_assoc($query)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $row['kode_booking']; ?></td>

<td><?= $row['nama']; ?></td>

<td><?= $row['nama_lapangan']; ?></td>

<td><?= date('d-m-Y',strtotime($row['tanggal'])); ?></td>

<td>

<?= substr($row['jam_mulai'],0,5); ?>

-

<?= substr($row['jam_selesai'],0,5); ?>

</td>

<td><?= $row['status']; ?></td>

<td>

Rp <?= number_format($row['total'],0,",","."); ?>

</td>

</tr>

<?php

}

?>

</tbody>

</table>

<hr>

<h5>

Total Reservasi :

<?= $totalReservasi; ?>

</h5>

<h5>

Total Pendapatan :

Rp <?= number_format($totalPendapatan,0,",","."); ?>

</h5>

</body>

<script>

window.print();

</script>