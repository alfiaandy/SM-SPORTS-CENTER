<?php

require_once "../../config/auth.php";
require_once "../../config/koneksi.php";

$keyword = isset($_GET['keyword'])
    ? trim($_GET['keyword'])
    : "";

/*
|--------------------------------------------------------------------------
| Query Data Reservasi
|--------------------------------------------------------------------------
*/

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

if ($keyword != "") {

    $keyword = mysqli_real_escape_string($conn, $keyword);

    $sql .= "
    WHERE r.kode_booking LIKE '%$keyword%'
    ";
}

$sql .= "
ORDER BY r.created_at DESC
";

$query = mysqli_query($conn, $sql);

include "../../layout/header.php";
include "../../layout/sidebar.php";
include "../../layout/navbar.php";

?>

<div class="container-fluid">

    <!-- Judul -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="fw-bold mb-1">
                Data Reservasi
            </h3>

            <small class="text-muted">
                Kelola seluruh data reservasi pelanggan.
            </small>

        </div>

    </div>

    <!-- Form Pencarian -->

    <div class="row mb-3">

        <div class="col-md-6">

            <form method="GET">

                <div class="input-group">

                    <span class="input-group-text">

                        <i class="fa-solid fa-magnifying-glass"></i>

                    </span>

                    <input
                        type="text"
                        name="keyword"
                        class="form-control"
                        placeholder="Cari berdasarkan Kode Booking..."
                        value="<?= htmlspecialchars($keyword); ?>">

                    <button
                        type="submit"
                        class="btn btn-primary">

                        Cari

                    </button>

                    <?php if ($keyword != "") { ?>

                        <a href="index.php"
                           class="btn btn-secondary">

                            Reset

                        </a>

                    <?php } ?>

                </div>

            </form>

        </div>

    </div>

    <!-- Card -->

    <div class="card shadow border-0">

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

                            <th>Total</th>

                            <th>Status</th>

                            <th width="180" class="text-center">

                                Aksi

                            </th>

                        </tr>

                    </thead>

                    <tbody>

<?php

$no = 1;

if (mysqli_num_rows($query) > 0) {

    while ($row = mysqli_fetch_assoc($query)) {

?>

<tr>

    <!-- Nomor -->

    <td>

        <?= $no++; ?>

    </td>

    <!-- Kode Booking -->

    <td>

        <strong>

            <?= htmlspecialchars($row['kode_booking']); ?>

        </strong>

    </td>

    <!-- Customer -->

    <td>

        <?= htmlspecialchars($row['nama']); ?>

    </td>

    <!-- Lapangan -->

    <td>

        <?= htmlspecialchars($row['nama_lapangan']); ?>

    </td>

    <!-- Tanggal -->

    <td>

        <?= date('d-m-Y', strtotime($row['tanggal'])); ?>

    </td>

    <!-- Jam -->

    <td>

        <?= substr($row['jam_mulai'],0,5); ?>

        -

        <?= substr($row['jam_selesai'],0,5); ?>

    </td>

    <!-- Total -->

    <td>

        Rp <?= number_format($row['total'],0,",","."); ?>

    </td>

    <!-- Status -->

    <td>

<?php

switch($row['status']){

case "Pending":

?>

<span class="badge bg-warning text-dark">

Pending

</span>

<?php

break;

case "Lunas":

?>

<span class="badge bg-success">

Lunas

</span>

<?php

break;

case "Selesai":

?>

<span class="badge bg-primary">

Selesai

</span>

<?php

break;

default:

?>

<span class="badge bg-danger">

Batal

</span>

<?php

}

?>

    </td>

    <!-- Tombol -->

    <td class="text-center">

        <!-- Detail -->

        <a
        href="detail.php?id=<?= $row['id_reservasi']; ?>"
        class="btn btn-info btn-sm">

            <i class="fa-solid fa-eye"></i>

        </a>

        <!-- Edit -->

        <a
        href="update_status.php?id=<?= $row['id_reservasi']; ?>"
        class="btn btn-warning btn-sm">

            <i class="fa-solid fa-pen"></i>

        </a>

        <!-- Delete -->

        <?php

        if(

            $row['status']=="Pending"

            ||

            $row['status']=="Batal"

        ){

        ?>

        <button

            class="btn btn-danger btn-sm btnHapus"

            data-id="<?= $row['id_reservasi']; ?>"

            data-kode="<?= htmlspecialchars($row['kode_booking']); ?>">

            <i class="fa-solid fa-trash"></i>

        </button>

        <?php } ?>

    </td>

</tr>
<?php

    }

} else {

?>

<tr>

    <td colspan="9" class="text-center">

        Data reservasi tidak ditemukan.

    </td>

</tr>

<?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<script>

document.addEventListener("DOMContentLoaded",function(){

    const tombolHapus =
        document.querySelectorAll(".btnHapus");

    tombolHapus.forEach(function(btn){

        btn.addEventListener("click",function(){

            const id =
                this.dataset.id;

            const kode =
                this.dataset.kode;

            Swal.fire({

                title:"Konfirmasi",

                html:
                "Yakin ingin menghapus reservasi?<br><br><b>"+kode+"</b>",

                icon:"warning",

                showCancelButton:true,

                confirmButtonColor:"#dc3545",

                cancelButtonColor:"#6c757d",

                confirmButtonText:"Ya, Hapus",

                cancelButtonText:"Batal"

            }).then(function(result){

                if(result.isConfirmed){

                    window.location.href =
                    "hapus.php?id="+id;

                }

            });

        });

    });

});

</script>

<?php include "../../layout/footer.php"; ?>