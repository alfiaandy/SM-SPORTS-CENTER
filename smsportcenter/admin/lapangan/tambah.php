<?php

require_once "../../config/auth.php";
require_once "../../config/koneksi.php";

$pesan = [];

if(isset($_POST['simpan'])){

    $nama   = trim($_POST['nama_lapangan']);
    $jenis  = trim($_POST['jenis']);
    $harga  = (int)$_POST['harga'];
    $status = trim($_POST['status']);

    $gambar = "default.jpg";

        if(

        empty($nama) ||

        empty($jenis) ||

        empty($harga) ||

        empty($status)

    ){

        $pesan=[

            "icon"=>"error",

            "title"=>"Gagal",

            "text"=>"Semua data wajib diisi."

        ];

    }else{
                if(

            isset($_FILES['gambar']) &&

            $_FILES['gambar']['error']==0

        ){

            $allowed=[

                "jpg",

                "jpeg",

                "png",

                "webp"

            ];

            $ext=strtolower(

                pathinfo(

                    $_FILES['gambar']['name'],

                    PATHINFO_EXTENSION

                )

            );

            if(!in_array($ext,$allowed)){

                $pesan=[

                    "icon"=>"error",

                    "title"=>"Gagal",

                    "text"=>"Format gambar tidak didukung."

                ];

            }

            elseif($_FILES['gambar']['size']>2097152){

                $pesan=[

                    "icon"=>"error",

                    "title"=>"Gagal",

                    "text"=>"Ukuran gambar maksimal 2 MB."

                ];

            }

            else{

                $gambar="lapangan_".time().".".$ext;

                move_uploaded_file(

                    $_FILES['gambar']['tmp_name'],

                    "../../assets/img/lapangan/".$gambar

                );

            }

        }

        /*
|--------------------------------------------------------------------------
| Simpan ke Database
|--------------------------------------------------------------------------
*/

if(empty($pesan)){

    $sql = "

        INSERT INTO lapangan
        (
            nama_lapangan,
            jenis,
            harga,
            gambar,
            status
        )

        VALUES
        (
            ?, ?, ?, ?, ?
        )

    ";

    $stmt = mysqli_prepare($conn,$sql);

    mysqli_stmt_bind_param(

        $stmt,

        "ssiss",

        $nama,
        $jenis,
        $harga,
        $gambar,
        $status

    );

    if(mysqli_stmt_execute($stmt)){

        $_SESSION['alert']=[

            "icon"=>"success",

            "title"=>"Berhasil",

            "text"=>"Data lapangan berhasil ditambahkan."

        ];

        header("Location:index.php");

        exit;

    }else{

        $pesan=[

            "icon"=>"error",

            "title"=>"Database Error",

            "text"=>mysqli_error($conn)

        ];

    }

}

    }

}


include "../../layout/header.php";
include "../../layout/sidebar.php";
include "../../layout/navbar.php";

?>
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="fw-bold">

                Tambah Lapangan

            </h3>

            <small class="text-muted">

                Tambahkan data lapangan baru.

            </small>

        </div>

    </div>

    <div class="card shadow-sm border-0">

        <div class="card-body">

            <form
                method="POST"
                enctype="multipart/form-data">

                <div class="row">

    <div class="col-lg-6">

        <div class="mb-3">

            <label class="form-label fw-semibold">

                Nama Lapangan

            </label>

            <input
                type="text"
                name="nama_lapangan"
                class="form-control"
                placeholder="Contoh : Lapangan Futsal A"
                required>

        </div>

    </div>

    <div class="col-lg-6">

        <div class="mb-3">

            <label class="form-label fw-semibold">

                Jenis Lapangan

            </label>

            <select
                name="jenis"
                class="form-select"
                required>

                <option value="">

                    -- Pilih Jenis --

                </option>

                <option value="Futsal">

                    Futsal

                </option>

                <option value="Badminton">

                    Badminton

                </option>

            </select>

        </div>

    </div>

</div>

<div class="row">

    <div class="col-lg-6">

        <div class="mb-3">

            <label class="form-label fw-semibold">

                Harga / Jam

            </label>

            <input
                type="number"
                name="harga"
                class="form-control"
                placeholder="120000"
                required>

        </div>

    </div>

    <div class="col-lg-6">

        <div class="mb-3">

            <label class="form-label fw-semibold">

                Status

            </label>

            <select
                name="status"
                class="form-select">

                <option value="Aktif">

                    Aktif

                </option>

                <option value="Nonaktif">

                    Nonaktif

                </option>

            </select>

        </div>

    </div>

</div>

<div class="mb-3">

    <label class="form-label fw-semibold">

        Foto Lapangan

    </label>

    <input
        type="file"
        name="gambar"
        id="gambar"
        class="form-control"
        accept=".jpg,.jpeg,.png,.webp">

    <small class="text-muted">

        Maksimal ukuran 2 MB.

    </small>

</div>

<div class="mb-4">

    <label class="form-label fw-semibold">

        Preview Foto

    </label>

    <br>

    <img

        id="preview"

        src="../../assets/img/lapangan/default.jpg"

        class="img-thumbnail shadow-sm"

        style="
            width:260px;
            height:170px;
            object-fit:cover;
            border-radius:10px;
        ">

</div>

<hr>

<button
    type="submit"
    name="simpan"
    class="btn btn-primary">

    <i class="fa-solid fa-floppy-disk"></i>

    Simpan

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

<?php if(!empty($pesan)){ ?>

<script>

Swal.fire({

    icon:"<?= $pesan['icon']; ?>",

    title:"<?= $pesan['title']; ?>",

    text:"<?= $pesan['text']; ?>",

    confirmButtonColor:"#0d6efd"

});

</script>

<?php } ?>

<?php include "../../layout/footer.php"; ?>