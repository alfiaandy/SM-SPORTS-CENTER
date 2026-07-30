<?php

require_once "../../config/auth.php";
require_once "../../config/koneksi.php";

/*
|--------------------------------------------------------------------------
| Ambil ID
|--------------------------------------------------------------------------
*/

if(!isset($_GET['id'])){

    header("Location:index.php");

    exit;

}

$id=(int)$_GET['id'];

/*
|--------------------------------------------------------------------------
| Ambil Data
|--------------------------------------------------------------------------
*/

$sql="

SELECT

id_lapangan,
nama_lapangan,
jenis,
harga,
gambar,
status

FROM lapangan

WHERE id_lapangan=?

LIMIT 1

";

$stmt=mysqli_prepare($conn,$sql);

mysqli_stmt_bind_param($stmt,"i",$id);

mysqli_stmt_execute($stmt);

$result=mysqli_stmt_get_result($stmt);

if(mysqli_num_rows($result)==0){

header("Location:index.php");

exit;

}

$data=mysqli_fetch_assoc($result);

/*
|--------------------------------------------------------------------------
| Proses Update
|--------------------------------------------------------------------------
*/

if(isset($_POST['update'])){

    $nama   = trim($_POST['nama_lapangan']);
    $jenis  = trim($_POST['jenis']);
    $harga  = (int) $_POST['harga'];
    $status = trim($_POST['status']);

    /*
    |--------------------------------------------------------------------------
    | Gambar Lama
    |--------------------------------------------------------------------------
    */

    $gambar = $data['gambar'];

    /*
    |--------------------------------------------------------------------------
    | Upload Gambar Baru (Opsional)
    |--------------------------------------------------------------------------
    */

    if(isset($_FILES['gambar']) && $_FILES['gambar']['error']==0){

        $file = $_FILES['gambar'];

        $ext = strtolower(pathinfo($file['name'],PATHINFO_EXTENSION));

        $allowed = ["jpg","jpeg","png","webp"];

        if(in_array($ext,$allowed)){

            if($file['size'] <= 2097152){

                $namaBaru = uniqid("lapangan_").".".$ext;

                move_uploaded_file(

                    $file['tmp_name'],

                    "../../assets/img/lapangan/".$namaBaru

                );

                /*
                |--------------------------------------------------------------------------
                | Hapus Foto Lama
                |--------------------------------------------------------------------------
                */

                if(

                    !empty($gambar)

                    &&

                    $gambar!="default.jpg"

                    &&

                    file_exists("../../assets/img/lapangan/".$gambar)

                ){

                    unlink("../../assets/img/lapangan/".$gambar);

                }

                $gambar = $namaBaru;

            }

        }

    }

    /*
    |--------------------------------------------------------------------------
    | Update Database
    |--------------------------------------------------------------------------
    */

    $sqlUpdate="

    UPDATE lapangan

    SET

        nama_lapangan=?,
        jenis=?,
        harga=?,
        gambar=?,
        status=?

    WHERE id_lapangan=?

    ";

    $stmtUpdate=mysqli_prepare($conn,$sqlUpdate);

    mysqli_stmt_bind_param(

        $stmtUpdate,

        "ssissi",

        $nama,
        $jenis,
        $harga,
        $gambar,
        $status,
        $id

    );

    if(mysqli_stmt_execute($stmtUpdate)){

        $_SESSION['alert'] = [
    "icon"  => "success",
    "title" => "Berhasil",
    "text"  => "Data lapangan berhasil diperbarui."
];

        header("Location:index.php");

        exit;

    }else{

        $pesan=[

            "icon"=>"error",

            "title"=>"Gagal",

            "text"=>"Data gagal diperbarui."

        ];

    }

}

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

<h3 class="fw-bold">

Edit Lapangan

</h3>

<small class="text-muted">

Perbarui informasi lapangan.

</small>

</div>

</div>

<div class="card shadow-sm border-0">

<div class="card-body">

<form
method="POST"
enctype="multipart/form-data">

<div class="row">

    <!-- Nama Lapangan -->
    <div class="col-md-6">

        <div class="mb-3">

            <label class="form-label fw-semibold">

                Nama Lapangan

            </label>

            <input
                type="text"
                name="nama_lapangan"
                class="form-control"
                value="<?= htmlspecialchars($data['nama_lapangan']); ?>"
                required>

        </div>

    </div>

    <!-- Jenis -->
    <div class="col-md-6">

        <div class="mb-3">

            <label class="form-label fw-semibold">

                Jenis Lapangan

            </label>

            <select
                name="jenis"
                class="form-select"
                required>

                <option value="Futsal"
                    <?= $data['jenis']=="Futsal" ? "selected" : ""; ?>>

                    Futsal

                </option>

                <option value="Badminton"
                    <?= $data['jenis']=="Badminton" ? "selected" : ""; ?>>

                    Badminton

                </option>

            </select>

        </div>

    </div>

</div>

<div class="row">

    <!-- Harga -->
    <div class="col-md-6">

        <div class="mb-3">

            <label class="form-label fw-semibold">

                Harga / Jam

            </label>

            <input
                type="number"
                name="harga"
                class="form-control"
                value="<?= $data['harga']; ?>"
                required>

        </div>

    </div>

    <!-- Status -->
    <div class="col-md-6">

        <div class="mb-3">

            <label class="form-label fw-semibold">

                Status

            </label>

            <select
                name="status"
                class="form-select">

                <option value="Aktif"
                    <?= $data['status']=="Aktif" ? "selected" : ""; ?>>

                    Aktif

                </option>

                <option value="Nonaktif"
                    <?= $data['status']=="Nonaktif" ? "selected" : ""; ?>>

                    Nonaktif

                </option>

            </select>

        </div>

    </div>

</div>


<div class="mb-3">

    <label class="form-label fw-semibold">

        Foto Saat Ini

    </label>

    <br>

<?php

$foto="../../assets/img/lapangan/".$data['gambar'];

if(
    empty($data['gambar']) ||
    !file_exists($foto)
){

    $foto="../../assets/img/lapangan/default.jpg";

}

?>

<img

id="preview"

src="<?= $foto; ?>"

class="img-thumbnail shadow-sm"

style="
width:260px;
height:170px;
object-fit:cover;
">

</div>

<div class="mb-3">

<label class="form-label fw-semibold">

Ganti Foto (Opsional)

</label>

<input

type="file"

name="gambar"

id="gambar"

class="form-control"

accept=".jpg,.jpeg,.png,.webp">

<small class="text-muted">

Kosongkan apabila tidak ingin mengganti gambar.

</small>

</div>

<hr>

<button

type="submit"

name="update"

class="btn btn-primary">

<i class="fa-solid fa-floppy-disk"></i>

Update

</button>

<a

href="index.php"

class="btn btn-secondary">

<i class="fa-solid fa-arrow-left"></i>

Kembali

</a>

</form>

</div>

</div>

</div>
<script>

document
.getElementById("gambar")
.addEventListener("change",function(e){

const file=e.target.files[0];

if(file){

document
.getElementById("preview")
.src=URL.createObjectURL(file);

}

});

</script>
<?php include "../../layout/footer.php"; ?>