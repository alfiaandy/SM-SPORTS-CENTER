<?php

require_once "../../config/auth.php";
require_once "../../config/koneksi.php";

/*
|--------------------------------------------------------------------------
| Ambil Data Lapangan
|--------------------------------------------------------------------------
*/

$sql = "
SELECT
    id_lapangan,
    nama_lapangan,
    jenis,
    harga,
    gambar,
    status
FROM lapangan
ORDER BY id_lapangan ASC
";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

/*
|--------------------------------------------------------------------------
| Layout
|--------------------------------------------------------------------------
*/

include "../../layout/header.php";
include "../../layout/sidebar.php";
include "../../layout/navbar.php";

?>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="fw-bold mb-1">

                Data Lapangan

            </h3>

            <small class="text-muted">

                Kelola seluruh data lapangan olahraga.

            </small>

        </div>

        <a
            href="tambah.php"
            class="btn btn-primary">

            <i class="fa-solid fa-plus"></i>

            Tambah Lapangan

        </a>

    </div>

   <?php if(isset($_SESSION['alert'])): ?>

<script>

document.addEventListener("DOMContentLoaded", function(){

    Swal.fire({

        icon: "<?= $_SESSION['alert']['icon']; ?>",

        title: "<?= $_SESSION['alert']['title']; ?>",

        text: "<?= $_SESSION['alert']['text']; ?>",

        confirmButtonColor:"#0d6efd"

    });

});

</script>

<?php unset($_SESSION['alert']); ?>

<?php endif; ?>

<div class="card shadow-sm border-0">

    <div class="card-body">

        <div class="table-responsive">

        <table
    id="tableLapangan"
    class="table table-hover align-middle">

    <thead class="table-primary">

        <tr>

            <th width="60">No</th>

            <th width="90">Foto</th>

            <th>Nama Lapangan</th>

            <th width="150">Jenis</th>

            <th width="170">Harga / Jam</th>

            <th width="120">Status</th>

            <th width="120" class="text-center">
                Aksi
            </th>

        </tr>

    </thead>

    <tbody>

<?php

$no = 1;

if(mysqli_num_rows($result) > 0){

    while($row = mysqli_fetch_assoc($result)){

        /*
        |--------------------------------------------------------------------------
        | Gambar
        |--------------------------------------------------------------------------
        */

        $foto = "../../assets/img/lapangan/" . $row['gambar'];

        if(
            empty($row['gambar']) ||
            !file_exists($foto)
        ){

            $foto = "../../assets/img/lapangan/default.jpg";

        }

?>

<tr>

    <td>

        <?= $no++; ?>

    </td>

    <td>

        <img
            src="<?= $foto; ?>"
            width="70"
            height="55"
            style="
                object-fit:cover;
                border-radius:8px;
                border:1px solid #dee2e6;
            ">

    </td>

    <td>

        <strong>

            <?= htmlspecialchars($row['nama_lapangan']); ?>

        </strong>

    </td>

    <td>

        <?= htmlspecialchars($row['jenis']); ?>

    </td>

    <td>

        Rp <?= number_format($row['harga'],0,",","."); ?>

    </td>

    <td>

        <?php if($row['status']=="Aktif"){ ?>

            <span class="badge bg-success">

                Aktif

            </span>

        <?php }else{ ?>

            <span class="badge bg-danger">

                Nonaktif

            </span>

        <?php } ?>

    </td>

    <td class="text-center">

    <div class="btn-group" role="group">

        <!-- Edit -->

        <a
            href="edit.php?id=<?= $row['id_lapangan']; ?>"
            class="btn btn-warning btn-sm"
            title="Edit">

            <i class="fa-solid fa-pen"></i>

        </a>

        <!-- Hapus -->

        <a
            href="hapus.php?id=<?= $row['id_lapangan']; ?>"
            class="btn btn-danger btn-sm btnHapus"
            title="Hapus">

            <i class="fa-solid fa-trash"></i>

        </a>

    </div>

</td>

</tr>

<?php

    }

}else{

?>

<tr>

    <td colspan="7" class="text-center py-5">

        <i class="fa-solid fa-folder-open fa-3x text-secondary mb-3"></i>

        <br>

        Belum ada data lapangan.

    </td>

</tr>

<?php

}

?>

    </tbody>

</table>
        </div>

    </div>

</div>

</div>


<script>
    
    $(document).ready(function(){

        $('#tableLapangan').DataTable({

        responsive:true,
        
        pageLength:10,
        
        order:[[0,'asc']],

        language:{
            url:"https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json"
        }
        
    });
    
});

</script>

<script>

$(document).on("click",".btnHapus",function(e){

    e.preventDefault();

    let url=$(this).attr("href");

    Swal.fire({

        title:"Hapus Data?",

        text:"Data lapangan akan dihapus permanen.",

        icon:"warning",

        showCancelButton:true,

        confirmButtonColor:"#dc3545",

        cancelButtonColor:"#6c757d",

        confirmButtonText:"Ya, Hapus",

        cancelButtonText:"Batal"

    }).then((result)=>{

        if(result.isConfirmed){

            window.location.href=url;

        }

    });

});

</script>



    <?php include "../../layout/footer.php"; ?>